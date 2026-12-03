<?php

namespace Tests\Feature;

use App\Models\KategoriWisata;
use App\Models\PengajuanPengelola;
use App\Models\User;
use App\Models\Wisata;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class PengajuanVerifikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['admin', 'pengelola', 'petugas', 'wisatawan'] as $roleName) {
            Role::firstOrCreate(['name' => $roleName]);
        }
    }

    private function createUserWithRole(string $role, array $overrides = []): User
    {
        $user = User::factory()->create(array_merge([
            'email' => $role . '_' . Str::random(5) . '@gmail.com',
            'role' => $role,
            'email_verified_at' => now(),
            'is_blocked' => false,
        ], $overrides));
        $user->assignRole($role);

        return $user;
    }

    public function test_wisatawan_can_access_pengajuan_menu_from_dashboard_and_profile(): void
    {
        $wisatawan = $this->createUserWithRole('wisatawan');

        $this->actingAs($wisatawan)
            ->get(route('wisatawan.dashboard'))
            ->assertOk()
            ->assertSee('Ajukan Jadi Pengelola Wisata');

        $this->actingAs($wisatawan)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Ajukan Jadi Pengelola Wisata');

        $this->actingAs($wisatawan)
            ->get(route('pengajuan-pengelola.create'))
            ->assertOk()
            ->assertSee('Formulir Pengajuan Pengelola Wisata');
    }

    public function test_wisatawan_submission_validates_files_prevents_duplicates_and_handles_rejection_resubmission(): void
    {
        Storage::fake('public');

        $admin = $this->createUserWithRole('admin');
        $wisatawan = $this->createUserWithRole('wisatawan');

        // Reject oversized (>2MB) and invalid extension
        $badResponse = $this->actingAs($wisatawan)->post(route('pengajuan-pengelola.store'), [
            'nama_lengkap' => 'Budi Santoso',
            'nama_usaha' => 'Pokdarwis Pantai Indah',
            'email_kontak' => 'budi.usaha@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Pantai Selatan No. 10, Gunungkidul',
            'dokumen_ktp' => UploadedFile::fake()->create('ktp.txt', 100, 'text/plain'),
            'dokumen_izin' => UploadedFile::fake()->create('izin.pdf', 3000, 'application/pdf'),
        ]);

        $badResponse->assertSessionHasErrors(['dokumen_ktp', 'dokumen_izin']);

        // Valid submission (JPG & PDF <= 2MB)
        $response = $this->actingAs($wisatawan)->post(route('pengajuan-pengelola.store'), [
            'nama_lengkap' => 'Budi Santoso',
            'nama_usaha' => 'Pokdarwis Pantai Indah',
            'email_kontak' => 'budi.usaha@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Pantai Selatan No. 10, Gunungkidul',
            'dokumen_ktp' => UploadedFile::fake()->image('ktp.jpg'),
            'dokumen_izin' => UploadedFile::fake()->create('surat-izin.pdf', 512, 'application/pdf'),
        ]);

        $response->assertRedirect(route('pengajuan-pengelola.create'));

        $pengajuan = PengajuanPengelola::where('user_id', $wisatawan->id)->first();
        $this->assertNotNull($pengajuan);
        $this->assertSame(PengajuanPengelola::STATUS_MENUNGGU, $pengajuan->status);
        Storage::disk('public')->assertExists($pengajuan->dokumen_ktp);
        Storage::disk('public')->assertExists($pengajuan->dokumen_izin);

        // Status card shown, form hidden to prevent duplicate submission
        $this->actingAs($wisatawan)
            ->get(route('pengajuan-pengelola.create'))
            ->assertOk()
            ->assertSee('Menunggu Verifikasi')
            ->assertDontSee('Kirim Pengajuan Pengelola');

        // Direct duplicate POST blocked
        $dupResponse = $this->actingAs($wisatawan)->post(route('pengajuan-pengelola.store'), [
            'nama_lengkap' => 'Budi Santoso',
            'nama_usaha' => 'Usaha Duplikat',
            'email_kontak' => 'budi.usaha@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Pantai Selatan No. 10',
            'dokumen_ktp' => UploadedFile::fake()->image('ktp2.png'),
            'dokumen_izin' => UploadedFile::fake()->image('izin2.png'),
        ]);
        $dupResponse->assertRedirect(route('pengajuan-pengelola.create'));
        $this->assertSame(1, PengajuanPengelola::where('user_id', $wisatawan->id)->count());

        // Admin rejects with reason
        $this->actingAs($admin)
            ->patch(route('admin.verifikasi-pengelola.reject', $pengajuan), [
                'catatan_admin' => 'Foto KTP buram dan surat izin belum bertanda tangan.',
            ])
            ->assertRedirect();

        $pengajuan->refresh();
        $this->assertSame(PengajuanPengelola::STATUS_DITOLAK, $pengajuan->status);

        // Wisatawan sees rejection card + reason and can resubmit
        $this->actingAs($wisatawan)
            ->get(route('pengajuan-pengelola.create'))
            ->assertOk()
            ->assertSee('Ditolak')
            ->assertSee('Foto KTP buram dan surat izin belum bertanda tangan.')
            ->assertSee('Kirim Pengajuan Ulang');

        // Resubmit after rejection
        $this->actingAs($wisatawan)->post(route('pengajuan-pengelola.store'), [
            'nama_lengkap' => 'Budi Santoso',
            'nama_usaha' => 'Pokdarwis Pantai Indah',
            'email_kontak' => 'budi.usaha@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Pantai Selatan No. 10, Gunungkidul',
            'dokumen_ktp' => UploadedFile::fake()->image('ktp-jelas.png'),
            'dokumen_izin' => UploadedFile::fake()->create('izin-resmi.pdf', 400, 'application/pdf'),
        ])->assertRedirect(route('pengajuan-pengelola.create'));

        $latest = PengajuanPengelola::where('user_id', $wisatawan->id)->latest('id')->first();
        $this->assertSame(PengajuanPengelola::STATUS_MENUNGGU, $latest->status);

        // Admin approves -> role automatically switches from wisatawan to pengelola
        $this->actingAs($admin)
            ->get(route('admin.verifikasi-pengelola.index'))
            ->assertOk()
            ->assertSee('Pokdarwis Pantai Indah');

        $this->actingAs($admin)
            ->patch(route('admin.verifikasi-pengelola.approve', $latest))
            ->assertRedirect();

        $latest->refresh();
        $wisatawan->refresh();
        $this->assertSame(PengajuanPengelola::STATUS_DISETUJUI, $latest->status);
        $this->assertSame('pengelola', $wisatawan->role);
        $this->assertTrue($wisatawan->hasRole('pengelola'));
        $this->assertFalse($wisatawan->hasRole('wisatawan'));
    }

    public function test_pengelola_can_create_and_edit_wisata_directly_published_without_admin_verification(): void
    {
        Storage::fake('public');

        $admin = $this->createUserWithRole('admin');
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $kategori = KategoriWisata::create(['nama' => 'Wisata Alam', 'slug' => 'wisata-alam', 'deskripsi' => 'Alam']);

        // Menu Verifikasi Wisata Baru sudah dihapus dari route dan dashboard admin
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('admin.verifikasi-wisata.index'));
        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Verifikasi Pengelola')
            ->assertDontSee('Verifikasi Wisata Baru');

        // Pengelola menambah wisata baru -> langsung aktif dan tampil di katalog publik
        $storeResp = $this->actingAs($pengelola)->post(route('wisata.store'), [
            'nama' => 'Curug Indah Lestari',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 25000,
            'lokasi' => 'Jl. Raya Pegunungan No. 5, Sleman',
            'jam_operasional' => '08:00 - 17:00 WIB',
            'deskripsi' => 'Air terjun alami yang asri dan sejuk.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'gambar' => UploadedFile::fake()->image('curug.jpg'),
            'metode_nama' => ['QRIS'],
            'metode_nomor' => ['Scan QRIS Resmi'],
        ]);

        $storeResp->assertRedirect(route('wisata.manage'));

        $wisata = Wisata::where('nama', 'Curug Indah Lestari')->first();
        $this->assertNotNull($wisata);
        $this->assertSame(Wisata::STATUS_DISETUJUI, $wisata->status_verifikasi);
        $this->assertSame('08:00 - 17:00 WIB', $wisata->jam_operasional);

        // Langsung tampil di halaman katalog pengunjung & detail wisata
        $this->get(route('wisata.index'))
            ->assertOk()
            ->assertSee('Curug Indah Lestari');

        $this->actingAs($wisatawan)
            ->get(route('wisata.show', $wisata))
            ->assertOk()
            ->assertSee('Curug Indah Lestari')
            ->assertSee('08:00 - 17:00 WIB');

        // Langsung dapat dipesan oleh wisatawan
        $this->actingAs($wisatawan)
            ->get(route('pemesanan.checkout', [
                'wisata_id' => $wisata->id,
                'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
                'jumlah_tiket' => 1,
            ]))
            ->assertOk();

        // Daftar wisata pengelola tampil sederhana tanpa status persetujuan admin
        $this->actingAs($pengelola)
            ->get(route('wisata.manage'))
            ->assertOk()
            ->assertSee('Curug Indah Lestari')
            ->assertDontSee('Menunggu Persetujuan Admin');

        // Pengelola mengedit wisata -> tetap langsung aktif/tayang
        $this->actingAs($pengelola)->put(route('wisata.update', $wisata), [
            'nama' => 'Curug Indah Lestari',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 30000,
            'lokasi' => 'Jl. Raya Pegunungan No. 5, Sleman',
            'jam_operasional' => '07:30 - 17:00 WIB',
            'deskripsi' => 'Air terjun alami yang asri, akses mudah dilalui mobil dan motor.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'metode_nama' => ['QRIS'],
            'metode_nomor' => ['Scan QRIS Resmi'],
        ])->assertRedirect(route('wisata.manage'));

        $wisata->refresh();
        $this->assertSame(Wisata::STATUS_DISETUJUI, $wisata->status_verifikasi);
        $this->assertSame('07:30 - 17:00 WIB', $wisata->jam_operasional);

        $this->get(route('wisata.index'))
            ->assertOk()
            ->assertSee('Curug Indah Lestari');
    }
}
