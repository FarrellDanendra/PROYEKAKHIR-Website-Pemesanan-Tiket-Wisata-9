<?php

namespace Tests\Feature;

use App\Models\KategoriWisata;
use App\Models\Notifikasi;
use App\Models\Pemesanan;
use App\Models\PromoTiket;
use App\Models\Subscriber;
use App\Models\Testimoni;
use App\Models\User;
use App\Models\Wisata;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RevisiFiturTest extends TestCase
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

    private function createWisata(User $pengelola, array $overrides = []): Wisata
    {
        $kategori = KategoriWisata::firstOrCreate(
            ['slug' => 'wisata-alam'],
            ['nama' => 'Wisata Alam', 'deskripsi' => 'Alam terbuka']
        );

        return Wisata::create(array_merge([
            'kategori_wisata_id' => $kategori->id,
            'user_id' => $pengelola->id,
            'nama' => 'Pantai Indah ' . Str::random(4),
            'slug' => 'pantai-indah-' . Str::lower(Str::random(5)),
            'deskripsi' => 'Deskripsi wisata indah.',
            'harga_tiket' => 50000,
            'metode_pembayaran' => null,
            'lokasi' => 'Gunungkidul, Yogyakarta',
            'status_buka' => true,
            'tanggal_buka' => Carbon::today()->toDateString(),
        ], $overrides));
    }

    public function test_phone_name_and_gmail_validation_on_checkout(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola);

        $response = $this->actingAs($wisatawan)->post(route('pemesanan.checkout.process'), [
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 2,
            'nama_pemesan' => '1111Administrator',
            'email_pemesan' => 'pengelola@yahoo.com',
            'no_telepon' => '1111111111111',
            'alamat' => 'Jl. Sudirman No. 1',
        ]);

        $response->assertSessionHasErrors(['nama_pemesan', 'email_pemesan', 'no_telepon']);
    }

    public function test_gmail_validation_rejects_missing_com_on_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi Santoso',
            'email' => 'pengelola2@gmail',
            'no_telepon' => '081234567890',
            'alamat' => 'Yogyakarta',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
    }

    public function test_bca_payment_succeeds_without_truncation_error(): void
    {
        Storage::fake('public');

        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, ['harga_tiket' => 100000]);

        $bcaValue = 'Transfer Bank (BCA) (Rek: 123-456-7890 a/n Pengelola)';
        $checkout = $this->actingAs($wisatawan)->post(route('pemesanan.checkout.process'), [
            'checkout_token' => (string) Str::uuid(),
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 2,
            'nama_pemesan' => "M. Ma'ruf Al-Faruq",
            'email_pemesan' => 'wisatawan.valid@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Kaliurang Km 5',
            'action' => 'bayar',
            'metode_pembayaran' => $bcaValue,
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti-bca.jpg'),
        ]);

        $checkout->assertRedirect(route('wisatawan.dashboard'));
        $pemesanan = Pemesanan::firstOrFail();
        $this->assertSame('proses', $pemesanan->status);
        $this->assertSame($bcaValue, $pemesanan->metode_pembayaran);
        $this->assertNotNull($pemesanan->bukti_pembayaran);
        Storage::disk('public')->assertExists($pemesanan->bukti_pembayaran);

        // Pengelola menyetujui pembayaran -> status menjadi paid & invoice PDF + QR dapat diunduh
        $approve = $this->actingAs($pengelola)->patch(route('pemesanan.payment.decision', $pemesanan), [
            'decision' => 'setujui',
        ]);
        $approve->assertRedirect();
        $pemesanan->refresh();
        $this->assertSame('paid', $pemesanan->status);
        $this->assertNotNull($pemesanan->paid_at);

        $invoiceResp = $this->actingAs($wisatawan)->get(route('pemesanan.invoice', $pemesanan));
        $invoiceResp->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $invoiceResp->headers->get('content-type'));
    }

    public function test_wisata_dates_must_be_today_or_later(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $kategori = KategoriWisata::create(['nama' => 'Bahari', 'slug' => 'bahari', 'deskripsi' => 'Pantai']);

        $response = $this->actingAs($pengelola)->post(route('wisata.store'), [
            'nama' => 'Pantai Parangtritis',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 15000,
            'lokasi' => 'Bantul',
            'deskripsi' => 'Pantai selatan',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::yesterday()->toDateString(),
            'tanggal_tutup_mulai' => Carbon::yesterday()->toDateString(),
            'tanggal_tutup_selesai' => Carbon::yesterday()->toDateString(),
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ]);

        $response->assertSessionHasErrors(['tanggal_buka', 'tanggal_tutup_mulai', 'tanggal_tutup_selesai']);
    }

    public function test_admin_and_pengelola_laporan_rekap_without_penarikan_dana(): void
    {
        $admin = $this->createUserWithRole('admin');
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, ['harga_tiket' => 100000]);

        $pemesananPaid = new Pemesanan([
            'kode_tiket' => 'TKT-REKAP01',
            'wisata_id' => $wisata->id,
            'nama_pemesan' => 'Siti Aminah',
            'email_pemesan' => 'siti@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Sleman',
            'metode_pembayaran' => 'Transfer Bank (BCA) (Rek: 123-456-7890 a/n Pengelola)',
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 2,
            'total_harga' => 200000,
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $pemesananPaid->user_id = $wisatawan->id;
        $pemesananPaid->save();

        $pemesananRefund = new Pemesanan([
            'kode_tiket' => 'TKT-REKAP02',
            'wisata_id' => $wisata->id,
            'nama_pemesan' => 'Budi Santoso',
            'email_pemesan' => 'budi@gmail.com',
            'no_telepon' => '081234567899',
            'alamat' => 'Bantul',
            'metode_pembayaran' => 'Transfer Bank (BCA) (Rek: 123-456-7890 a/n Pengelola)',
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
            'total_harga' => 100000,
            'status' => 'refund_berhasil',
            'paid_at' => now(),
            'refund_processed_at' => now(),
        ]);
        $pemesananRefund->user_id = $wisatawan->id;
        $pemesananRefund->save();

        $laporanPengelola = $this->actingAs($pengelola)->get(route('laporan.index'));
        $laporanPengelola->assertOk();
        $laporanPengelola->assertViewHas('totalTiket', 2);
        $laporanPengelola->assertViewHas('totalPendapatan', 200000.0);
        $laporanPengelola->assertViewHas('totalRefundCount', 1);
        $laporanPengelola->assertViewHas('totalRefundNominal', 100000.0);
        $laporanPengelola->assertDontSee('Penarikan Dana');
        $laporanPengelola->assertDontSee('Tarik Dana');

        $laporanAdmin = $this->actingAs($admin)->get(route('laporan.index'));
        $laporanAdmin->assertOk();
        $laporanAdmin->assertViewHas('totalTiket', 2);
        $laporanAdmin->assertViewHas('totalPendapatan', 200000.0);
        $laporanAdmin->assertViewHas('totalRefundCount', 1);
        $laporanAdmin->assertViewHas('totalRefundNominal', 100000.0);
        $laporanAdmin->assertDontSee('Penarikan Dana');
        $laporanAdmin->assertSee($wisata->nama);
    }

    public function test_role_restrictions_for_admin_pengelola_and_wisatawan(): void
    {
        $admin = $this->createUserWithRole('admin');
        $pengelola = $this->createUserWithRole('pengelola');
        $pengelolaLain = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola);

        // Admin tidak bisa kelola wisata, tidak bisa pesan tiket, tidak bisa kelola pemesanan
        $this->actingAs($admin)->get(route('wisata.manage'))->assertForbidden();
        $this->actingAs($admin)->get(route('wisata.create'))->assertForbidden();
        $this->actingAs($admin)->get(route('pemesanan.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('pemesanan.checkout', ['wisata_id' => $wisata->id, 'tanggal_kunjungan' => Carbon::tomorrow()->toDateString()]))->assertForbidden();

        // Admin bisa kelola kategori & promo
        $this->actingAs($admin)->get(route('kategori.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.promo.index'))->assertOk();

        // Pengelola tidak bisa kelola kategori, promo, atau pesan tiket
        $this->actingAs($pengelola)->get(route('kategori.index'))->assertForbidden();
        $this->actingAs($pengelola)->get(route('admin.promo.index'))->assertForbidden();
        $this->actingAs($pengelola)->get(route('pemesanan.checkout', ['wisata_id' => $wisata->id, 'tanggal_kunjungan' => Carbon::tomorrow()->toDateString()]))->assertForbidden();

        // Pengelola hanya bisa kelola wisata miliknya sendiri
        $this->actingAs($pengelola)->get(route('wisata.manage'))->assertOk();
        $this->actingAs($pengelolaLain)->get(route('wisata.edit', $wisata))->assertForbidden();

        // Wisatawan diarahkan ke dashboard saat membuka /pemesanan dan dashboard menampilkan pesanan
        $this->actingAs($wisatawan)->get(route('wisatawan.dashboard'))->assertOk()->assertSee('Pesanan & Tiket Saya');
        $this->actingAs($wisatawan)->get(route('pemesanan.index'))->assertRedirect(route('wisatawan.dashboard'));
    }

    public function test_notification_ajax_actions_and_subscribe_redirect_to_newsletter(): void
    {
        $wisatawan = $this->createUserWithRole('wisatawan');
        $notif = Notifikasi::create([
            'user_id' => $wisatawan->id,
            'judul' => 'Info',
            'pesan' => 'Pesan uji',
            'url' => '/wisatawan/dashboard',
            'tipe' => 'info',
            'is_read' => false,
        ]);

        $this->actingAs($wisatawan)
            ->postJson(route('notifikasi.read-all'))
            ->assertOk()
            ->assertJson(['success' => true, 'message' => 'Semua notifikasi telah ditandai dibaca.']);

        $this->actingAs($wisatawan)
            ->deleteJson(route('notifikasi.destroy', $notif))
            ->assertOk()
            ->assertJson(['success' => true]);

        $subResp = $this->actingAs($wisatawan)->post(route('subscribe'), [
            'email' => 'invalid@yahoo.com',
        ]);
        $subResp->assertRedirect(route('wisata.index') . '#newsletter');
        $subResp->assertSessionHasErrors(['email']);
    }

    public function test_public_homepage_hides_closed_wisata_and_removed_sections(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $openWisata = $this->createWisata($pengelola, ['nama' => 'Wisata Terbuka Keren', 'status_buka' => true]);
        $closedWisata = $this->createWisata($pengelola, ['nama' => 'Wisata Sedang Tutup', 'status_buka' => false]);

        $resp = $this->get(route('wisata.index'));
        $resp->assertOk();
        $resp->assertSee('mlaku.io');
        $resp->assertSee($openWisata->nama);
        $resp->assertDontSee($closedWisata->nama);
        $resp->assertDontSee('Online Booking');
        $resp->assertDontSee('Our Clients Say');
    }

    public function test_ui_elements_on_dashboards_sidebar_and_403_page(): void
    {
        $admin = $this->createUserWithRole('admin');
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');

        // Buat 4 wisata buka untuk menguji tombol Lihat Lainnya
        for ($i = 1; $i <= 4; $i++) {
            $this->createWisata($pengelola, ['nama' => "Destinasi Uji {$i}", 'status_buka' => true]);
        }

        // Tamu melihat Login, Register, Langganan tanpa slogan topbar lama
        $guestHome = $this->get(route('wisata.index'));
        $guestHome->assertOk();
        $guestHome->assertSee('Login');
        $guestHome->assertSee('Register');
        $guestHome->assertSee('Langganan');
        $guestHome->assertDontSee('Platform Pemesanan Tiket Destinasi Wisata Resmi di Indonesia');

        $homeResp = $this->actingAs($wisatawan)->get(route('wisata.index'));
        $homeResp->assertOk();
        $homeResp->assertSee('Lihat Lainnya');
        $homeResp->assertSee('Langganan');
        $homeResp->assertSee($wisatawan->name);
        $homeResp->assertDontSee('Pesanan Saya');
        $homeResp->assertDontSee('Panel Kelola');

        // Dashboard Admin: tanpa banner selamat datang, tanpa Reload Data, tanpa Kelola Sistem, tanpa Total Pendapatan Tiket, ada dropdown profil
        $adminDash = $this->actingAs($admin)->get(route('admin.dashboard'));
        $adminDash->assertOk();
        $adminDash->assertDontSee('Selamat datang di Panel Administrator');
        $adminDash->assertDontSee('Reload Data');
        $adminDash->assertDontSee('Kelola Sistem & Otoritas Penuh');
        $adminDash->assertDontSee('Total Pendapatan Tiket');
        $adminDash->assertDontSee('Katalog Wisata');
        $adminDash->assertSee('mlaku.io');

        // Dashboard Pengelola: sidebar memiliki Kelola Wisata, tanpa Penarikan Dana
        $pengelolaDash = $this->actingAs($pengelola)->get(route('pengelola.dashboard'));
        $pengelolaDash->assertOk();
        $pengelolaDash->assertSee('Kelola Wisata');
        $pengelolaDash->assertDontSee('Penarikan Dana');
        $pengelolaDash->assertDontSee('Tarik Dana');
        $pengelolaDash->assertDontSee('Promo Tiket');

        // Halaman 403 menampilkan pesan Role Tidak Sesuai
        $forbiddenResp = $this->actingAs($admin)->get(route('wisata.manage'));
        $forbiddenResp->assertForbidden();
        $forbiddenResp->assertSee('Role Tidak Sesuai');
    }

    public function test_checkout_token_and_duplicate_back_navigation_prevented(): void
    {
        Storage::fake('public');

        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, ['harga_tiket' => 50000]);
        $token = (string) Str::uuid();
        $bcaValue = 'Transfer Bank (BCA) (Rek: 123-456-7890 a/n Pengelola)';

        $checkoutGet = $this->actingAs($wisatawan)->get(route('pemesanan.checkout', [
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
        ]));
        $checkoutGet->assertOk();
        $this->assertStringContainsString('no-store', (string) $checkoutGet->headers->get('Cache-Control'));

        // Submit pertama -> tercatat 1 pesanan
        $this->actingAs($wisatawan)->post(route('pemesanan.checkout.process'), [
            'checkout_token' => $token,
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
            'nama_pemesan' => 'Budi Santoso',
            'email_pemesan' => 'budi@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Malioboro',
            'action' => 'bayar',
            'metode_pembayaran' => $bcaValue,
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti1.jpg'),
        ])->assertRedirect(route('wisatawan.dashboard'));

        $this->assertSame(1, Pemesanan::count());

        // Simulasi tekan Back lalu submit ulang formulir yang sama -> ditolak tanpa menambah pesanan
        $secondAttempt = $this->actingAs($wisatawan)->post(route('pemesanan.checkout.process'), [
            'checkout_token' => $token,
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
            'nama_pemesan' => 'Budi Santoso',
            'email_pemesan' => 'budi@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Malioboro',
            'action' => 'bayar',
            'metode_pembayaran' => $bcaValue,
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti2.jpg'),
        ]);
        $secondAttempt->assertSessionHasErrors(['checkout_token']);
        $this->assertSame(1, Pemesanan::count());

        // Token baru pun ditolak selama pesanan aktif pending/proses untuk destinasi & tanggal sama belum selesai
        $thirdAttempt = $this->actingAs($wisatawan)->post(route('pemesanan.checkout.process'), [
            'checkout_token' => (string) Str::uuid(),
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
            'nama_pemesan' => 'Budi Santoso',
            'email_pemesan' => 'budi@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Jl. Malioboro',
            'action' => 'bayar_nanti',
        ]);
        $thirdAttempt->assertSessionHasErrors(['checkout_token']);
        $this->assertSame(1, Pemesanan::count());
    }

    public function test_bayar_nanti_proses_and_pengelola_reject_flow(): void
    {
        Storage::fake('public');

        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, ['harga_tiket' => 75000]);
        $bcaValue = 'Transfer Bank (BCA) (Rek: 123-456-7890 a/n Pengelola)';

        // 1. Bayar Nanti -> pending dengan batas 5 menit
        $this->actingAs($wisatawan)->post(route('pemesanan.checkout.process'), [
            'checkout_token' => (string) Str::uuid(),
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
            'nama_pemesan' => 'Siti Aminah',
            'email_pemesan' => 'siti@gmail.com',
            'no_telepon' => '081234567891',
            'alamat' => 'Yogyakarta',
            'action' => 'bayar_nanti',
        ])->assertRedirect(route('wisatawan.dashboard'));

        $pemesanan = Pemesanan::firstOrFail();
        $this->assertSame('pending', $pemesanan->status);
        $this->assertNotNull($pemesanan->batas_bayar);

        // 2. Wisatawan membayar dari dashboard -> proses
        $this->actingAs($wisatawan)->post(route('pemesanan.pay.process', $pemesanan), [
            'action' => 'bayar',
            'metode_pembayaran' => $bcaValue,
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti-pending.jpg'),
        ])->assertRedirect(route('wisatawan.dashboard'));

        $pemesanan->refresh();
        $this->assertSame('proses', $pemesanan->status);
        $firstProofPath = $pemesanan->bukti_pembayaran;
        Storage::disk('public')->assertExists($firstProofPath);

        // Dashboard wisatawan saat status proses hanya menampilkan Detail (tanpa tombol Bayar)
        $dashResp = $this->actingAs($wisatawan)->get(route('wisatawan.dashboard'));
        $dashResp->assertOk();
        $dashResp->assertSee('Proses');
        $dashResp->assertDontSee(route('pemesanan.pay', $pemesanan));

        // Data pemesanan pengelola menampilkan tombol Setuju dan Tolak
        $pengelolaIndex = $this->actingAs($pengelola)->get(route('pemesanan.index'));
        $pengelolaIndex->assertOk();
        $pengelolaIndex->assertSee('Setuju');
        $pengelolaIndex->assertSee('Tolak');

        // 3. Pengelola Tolak -> bukti lama terhapus, status kembali ke pending + 5 menit
        $this->actingAs($pengelola)->patch(route('pemesanan.payment.decision', $pemesanan), [
            'decision' => 'tolak',
        ])->assertRedirect();

        $pemesanan->refresh();
        $this->assertSame('pending', $pemesanan->status);
        $this->assertNull($pemesanan->bukti_pembayaran);
        $this->assertNotNull($pemesanan->batas_bayar);
        Storage::disk('public')->assertMissing($firstProofPath);
    }

    public function test_wisata_show_hides_booking_and_testimonial_forms_for_admin_and_pengelola(): void
    {
        $admin = $this->createUserWithRole('admin');
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, ['status_buka' => true]);

        // Wisatawan melihat form pemesanan & testimoni
        $wisatawanView = $this->actingAs($wisatawan)->get(route('wisata.show', $wisata));
        $wisatawanView->assertOk();
        $wisatawanView->assertSee('Pemesanan Tiket Online');
        $wisatawanView->assertSee('Bagikan Pengalaman Anda');

        // Pengelola tidak melihat form pemesanan & testimoni dan dilarang kirim testimoni
        $pengelolaView = $this->actingAs($pengelola)->get(route('wisata.show', $wisata));
        $pengelolaView->assertOk();
        $pengelolaView->assertDontSee('Pemesanan Tiket Online');
        $pengelolaView->assertDontSee('Bagikan Pengalaman Anda');

        $this->actingAs($pengelola)->post(route('wisata.testimoni.store', $wisata), [
            'rating' => 5,
            'pesan' => 'Testimoni ilegal pengelola',
        ])->assertForbidden();

        // Admin tidak melihat form pemesanan & testimoni
        $adminView = $this->actingAs($admin)->get(route('wisata.show', $wisata));
        $adminView->assertOk();
        $adminView->assertDontSee('Pemesanan Tiket Online');
        $adminView->assertDontSee('Bagikan Pengalaman Anda');
    }

    public function test_promo_coupon_not_sent_to_pengelola(): void
    {
        $admin = $this->createUserWithRole('admin');
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');

        $promo = PromoTiket::create([
            'kode' => 'HEMAT20',
            'judul' => 'Diskon 20%',
            'diskon_persen' => 20,
            'tipe_promo' => 'permanen',
            'aktif' => true,
            'sudah_digunakan' => false,
        ]);

        $subPengelola = Subscriber::create([
            'user_id' => $pengelola->id,
            'email' => $pengelola->email,
        ]);

        $subWisatawan = Subscriber::create([
            'user_id' => $wisatawan->id,
            'email' => $wisatawan->email,
        ]);

        // Mengirim kupon ke pengelola ditolak & tidak membuat notifikasi pengelola
        $this->actingAs($admin)->post(route('admin.promo.send'), [
            'promo_id' => $promo->id,
            'subscriber_id' => $subPengelola->id,
        ])->assertRedirect();

        $this->assertSame(0, Notifikasi::where('user_id', $pengelola->id)->count());

        // Mengirim kupon ke wisatawan berhasil membuat notifikasi hanya untuk wisatawan
        $this->actingAs($admin)->post(route('admin.promo.send'), [
            'promo_id' => $promo->id,
            'subscriber_id' => $subWisatawan->id,
        ])->assertRedirect();

        $this->assertSame(1, Notifikasi::where('user_id', $wisatawan->id)->where('tipe', 'promo')->count());
        $this->assertSame(0, Notifikasi::where('user_id', $pengelola->id)->count());
    }

    public function test_refund_approval_requires_bukti_refund_upload(): void
    {
        Storage::fake('public');

        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, ['harga_tiket' => 50000]);

        $pemesanan = new Pemesanan([
            'kode_tiket' => 'TKT-REF001',
            'wisata_id' => $wisata->id,
            'nama_pemesan' => 'Siti Aminah',
            'email_pemesan' => 'siti@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Sleman',
            'metode_pembayaran' => 'Transfer Bank (BCA)',
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
            'total_harga' => 50000,
            'status' => 'refund',
            'alasan_refund' => 'Berhalangan hadir',
            'paid_at' => now(),
            'refund_requested_at' => now(),
        ]);
        $pemesanan->user_id = $wisatawan->id;
        $pemesanan->save();

        // Setujui tanpa bukti_refund harus ditolak validasi
        $missingProof = $this->actingAs($pengelola)->patch(route('pemesanan.refund.decision', $pemesanan), [
            'decision' => 'setujui',
        ]);
        $missingProof->assertSessionHasErrors(['bukti_refund']);
        $pemesanan->refresh();
        $this->assertSame('refund', $pemesanan->status);

        // Setujui dengan bukti_refund berhasil dan tersimpan
        $withProof = $this->actingAs($pengelola)->patch(route('pemesanan.refund.decision', $pemesanan), [
            'decision' => 'setujui',
            'bukti_refund' => UploadedFile::fake()->image('bukti-refund.jpg'),
        ]);
        $withProof->assertRedirect(route('pemesanan.show', $pemesanan));

        $pemesanan->refresh();
        $this->assertSame('refund_berhasil', $pemesanan->status);
        $this->assertNotNull($pemesanan->bukti_refund);
        Storage::disk('public')->assertExists($pemesanan->bukti_refund);
    }

    public function test_footer_hides_hubungi_kami_and_has_smooth_scroll_links(): void
    {
        $resp = $this->get(route('wisata.index'));
        $resp->assertOk();
        $resp->assertDontSee('Hubungi Kami');
        $resp->assertDontSee('halo@mlaku.io');
        $resp->assertSee('data-smooth-scroll="destinasi"', false);
    }

    public function test_wisatawan_can_delete_own_review_but_not_others(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan1 = $this->createUserWithRole('wisatawan');
        $wisatawan2 = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola);

        $testi1 = Testimoni::create([
            'user_id' => $wisatawan1->id,
            'wisata_id' => $wisata->id,
            'rating' => 5,
            'pesan' => 'Ulasan milik wisatawan 1',
            'media' => [],
        ]);

        $testi2 = Testimoni::create([
            'user_id' => $wisatawan2->id,
            'wisata_id' => $wisata->id,
            'rating' => 4,
            'pesan' => 'Ulasan milik wisatawan 2',
            'media' => [],
        ]);

        // Wisatawan 1 tidak bisa menghapus ulasan wisatawan 2
        $this->actingAs($wisatawan1)
            ->delete(route('testimoni.destroy', $testi2))
            ->assertForbidden();
        $this->assertDatabaseHas('testimonis', ['id' => $testi2->id]);

        // Wisatawan 1 bisa menghapus ulasannya sendiri
        $this->actingAs($wisatawan1)
            ->delete(route('testimoni.destroy', $testi1))
            ->assertRedirect();
        $this->assertDatabaseMissing('testimonis', ['id' => $testi1->id]);
    }

    public function test_dynamic_payment_page_initial_state_and_upload_validation(): void
    {
        Storage::fake('public');

        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, [
            'harga_tiket' => 50000,
            'metode_pembayaran' => [
                ['nama' => 'Transfer Bank (BCA)', 'nomor' => '1234567890 a/n Pengelola'],
                ['nama' => 'QRIS', 'nomor' => 'Scan QRIS Resmi Wisata'],
            ],
        ]);

        $pemesanan = new Pemesanan([
            'kode_tiket' => 'TKT-DYN001',
            'wisata_id' => $wisata->id,
            'nama_pemesan' => 'Budi Santoso',
            'email_pemesan' => 'budi@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Sleman',
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 2,
            'total_harga' => 100000,
            'status' => 'pending',
            'batas_bayar' => Carbon::now()->addMinutes(5),
        ]);
        $pemesanan->user_id = $wisatawan->id;
        $pemesanan->save();

        $page = $this->actingAs($wisatawan)->get(route('pemesanan.pay', $pemesanan));
        $page->assertOk();
        $page->assertSee('Transfer Bank (BCA)');
        $page->assertSee('QRIS');
        $page->assertSee('id="detail-pembayaran-box"', false);
        $page->assertSee('id="upload-bukti-section"', false);
        $page->assertSee('id="btn-bayar-sekarang"', false);
        $page->assertSee('disabled', false);

        // Pastikan nomor rekening tidak muncul sebagai teks langsung di kotak pilihan metode
        $html = $page->getContent();
        $this->assertMatchesRegularExpression('/id="upload-bukti-section"\s+class="hidden/', $html);
        $this->assertMatchesRegularExpression('/id="detail-pembayaran-box"\s+class="hidden/', $html);

        // Submit tanpa bukti pembayaran ditolak
        $missingProof = $this->actingAs($wisatawan)->post(route('pemesanan.pay.process', $pemesanan), [
            'action' => 'bayar',
            'metode_pembayaran' => 'Transfer Bank (BCA) (1234567890 a/n Pengelola)',
        ]);
        $missingProof->assertSessionHasErrors(['bukti_pembayaran']);

        // Submit dengan metode valid & bukti pembayaran berhasil
        $validPay = $this->actingAs($wisatawan)->post(route('pemesanan.pay.process', $pemesanan), [
            'action' => 'bayar',
            'metode_pembayaran' => 'Transfer Bank (BCA) (1234567890 a/n Pengelola)',
            'bukti_pembayaran' => UploadedFile::fake()->image('bukti-transfer.jpg'),
        ]);
        $validPay->assertRedirect(route('wisatawan.dashboard'));
        $pemesanan->refresh();
        $this->assertSame('proses', $pemesanan->status);
    }

    public function test_wisata_create_and_edit_validation_for_harga_jam_and_tanggal_tutup(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $kategori = KategoriWisata::firstOrCreate(
            ['slug' => 'wisata-alam'],
            ['nama' => 'Wisata Alam', 'deskripsi' => 'Alam terbuka']
        );

        // 1. Tolak harga_tiket <= 0, jam_operasional tidak lengkap, dan tanggal tutup tidak berpasangan
        $invalidCreate = $this->actingAs($pengelola)->post(route('wisata.store'), [
            'nama' => 'Bukit Bintang',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 0,
            'lokasi' => 'Gunungkidul',
            'jam_operasional' => '08:00',
            'deskripsi' => 'Pemandangan malam indah.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'tanggal_tutup_mulai' => Carbon::tomorrow()->toDateString(),
            'tanggal_tutup_selesai' => '',
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ]);

        $invalidCreate->assertSessionHasErrors([
            'harga_tiket',
            'jam_operasional',
            'tanggal_tutup_selesai',
        ]);
        $this->assertSame('Bukit Bintang', session()->getOldInput('nama'));

        // 2. Berhasil simpan saat harga > 0, jam format lengkap, dan tanggal tutup kosong (opsional)
        $validCreate = $this->actingAs($pengelola)->post(route('wisata.store'), [
            'nama' => 'Bukit Bintang',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 15000,
            'lokasi' => 'Gunungkidul',
            'jam_operasional' => '08:00 - 17:00 WIB',
            'deskripsi' => 'Pemandangan malam indah.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'tanggal_tutup_mulai' => '',
            'tanggal_tutup_selesai' => '',
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ]);

        $validCreate->assertRedirect(route('wisata.manage'));
        $wisata = Wisata::where('nama', 'Bukit Bintang')->firstOrFail();

        // 3. Edit wisata: tolak jika tanggal_tutup_selesai < tanggal_tutup_mulai atau harga negatif/huruf
        $invalidUpdate = $this->actingAs($pengelola)->put(route('wisata.update', $wisata), [
            'nama' => 'Bukit Bintang Update',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => -5000,
            'lokasi' => 'Gunungkidul',
            'jam_operasional' => 'bebas',
            'deskripsi' => 'Pemandangan malam indah.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'tanggal_tutup_mulai' => Carbon::today()->addDays(5)->toDateString(),
            'tanggal_tutup_selesai' => Carbon::today()->addDays(2)->toDateString(),
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ]);

        $invalidUpdate->assertSessionHasErrors([
            'harga_tiket',
            'jam_operasional',
            'tanggal_tutup_selesai',
        ]);

        // 4. Edit wisata berhasil dengan tanggal tutup berpasangan yang valid
        $validUpdate = $this->actingAs($pengelola)->put(route('wisata.update', $wisata), [
            'nama' => 'Bukit Bintang Update',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 20000,
            'lokasi' => 'Gunungkidul',
            'jam_operasional' => '09:00 - 21:00 WIB',
            'deskripsi' => 'Pemandangan malam indah.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'tanggal_tutup_mulai' => Carbon::today()->addDays(2)->toDateString(),
            'tanggal_tutup_selesai' => Carbon::today()->addDays(4)->toDateString(),
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ]);

        $validUpdate->assertRedirect(route('wisata.manage'));
        $wisata->refresh();
        $this->assertSame('Bukit Bintang Update', $wisata->nama);
        $this->assertSame('09:00 - 21:00 WIB', $wisata->jam_operasional);
    }

    public function test_wisata_jam_buka_and_jam_tutup_time_pickers_combine_and_split(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $kategori = KategoriWisata::firstOrCreate(
            ['slug' => 'wisata-alam'],
            ['nama' => 'Wisata Alam', 'deskripsi' => 'Alam terbuka']
        );

        // Halaman create menampilkan input type="time" untuk Jam Buka dan Jam Tutup
        $createPage = $this->actingAs($pengelola)->get(route('wisata.create'));
        $createPage->assertOk();
        $createPage->assertSee('type="time" name="jam_buka"', false);
        $createPage->assertSee('type="time" name="jam_tutup"', false);

        // Jam Tutup <= Jam Buka harus ditolak
        $invalidTime = $this->actingAs($pengelola)->post(route('wisata.store'), [
            'nama' => 'Taman Kota',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 10000,
            'lokasi' => 'Yogyakarta',
            'jam_buka' => '17:00',
            'jam_tutup' => '08:00',
            'deskripsi' => 'Taman kota asri.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ]);
        $invalidTime->assertSessionHasErrors(['jam_tutup']);

        // Jam Buka 08:00 & Jam Tutup 17:00 otomatis digabung menjadi "08:00 - 17:00 WIB"
        $validTime = $this->actingAs($pengelola)->post(route('wisata.store'), [
            'nama' => 'Taman Kota',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 10000,
            'lokasi' => 'Yogyakarta',
            'jam_buka' => '08:00',
            'jam_tutup' => '17:00',
            'deskripsi' => 'Taman kota asri.',
            'status_buka' => '1',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ]);
        $validTime->assertRedirect(route('wisata.manage'));

        $wisata = Wisata::where('nama', 'Taman Kota')->firstOrFail();
        $this->assertSame('08:00 - 17:00 WIB', $wisata->jam_operasional);

        // Halaman edit memecah kembali "08:00 - 17:00 WIB" ke input Jam Buka dan Jam Tutup
        $editPage = $this->actingAs($pengelola)->get(route('wisata.edit', $wisata));
        $editPage->assertOk();
        $editPage->assertSee('value="08:00"', false);
        $editPage->assertSee('value="17:00"', false);
    }

    public function test_jadwal_operasional_syncs_between_pengelola_catalog_detail_and_checkout(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $kategori = KategoriWisata::firstOrCreate(
            ['slug' => 'wisata-alam'],
            ['nama' => 'Wisata Alam', 'deskripsi' => 'Alam terbuka']
        );

        // 1. Buat wisata dengan status_buka = false (unchecked)
        $this->actingAs($pengelola)->post(route('wisata.store'), [
            'nama' => 'Wisata Tutup Umum',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 25000,
            'lokasi' => 'Sleman',
            'jam_buka' => '08:00',
            'jam_tutup' => '17:00',
            'deskripsi' => 'Sedang tutup umum.',
            'tanggal_buka' => Carbon::today()->toDateString(),
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ])->assertRedirect(route('wisata.manage'));

        $wisata = Wisata::where('nama', 'Wisata Tutup Umum')->firstOrFail();
        $this->assertFalse($wisata->status_buka);

        $detailClosed = $this->actingAs($wisatawan)->get(route('wisata.show', $wisata));
        $detailClosed->assertOk();
        $detailClosed->assertSee('Status: Tutup');
        $detailClosed->assertSee('Destinasi Sedang Tutup');

        $this->actingAs($wisatawan)->get(route('pemesanan.checkout', [
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
        ]))->assertRedirect(route('wisata.show', $wisata));

        // 2. Edit wisata menjadi buka, namun tanggal_buka = 5 hari ke depan & tutup sementara hari ke-7 s/d ke-8
        $bukaDate = Carbon::today()->addDays(5)->toDateString();
        $tutupMulai = Carbon::today()->addDays(7)->toDateString();
        $tutupSelesai = Carbon::today()->addDays(8)->toDateString();

        $this->actingAs($pengelola)->put(route('wisata.update', $wisata), [
            'nama' => 'Wisata Tutup Umum',
            'kategori_wisata_id' => $kategori->id,
            'harga_tiket' => 25000,
            'lokasi' => 'Sleman',
            'jam_buka' => '08:00',
            'jam_tutup' => '17:00',
            'deskripsi' => 'Buka lima hari lagi.',
            'status_buka' => '1',
            'tanggal_buka' => $bukaDate,
            'tanggal_tutup_mulai' => $tutupMulai,
            'tanggal_tutup_selesai' => $tutupSelesai,
            'metode_nama' => ['Transfer Bank (BCA)'],
            'metode_nomor' => ['1234567890 a/n Pengelola'],
        ])->assertRedirect(route('wisata.manage'));

        $wisata->refresh();
        $this->assertTrue($wisata->status_buka);
        $this->assertSame($bukaDate, $wisata->tanggal_buka->toDateString());

        $expectedLabel = 'Mulai Buka pada ' . Carbon::parse($bukaDate)->format('d M Y');

        // Katalog & Detail menampilkan pemberitahuan Mulai Buka pada [Tanggal Buka] dan mengunci min kalender
        $catalog = $this->get(route('wisata.index'));
        $catalog->assertOk();
        $catalog->assertSee($expectedLabel);

        $detailFuture = $this->actingAs($wisatawan)->get(route('wisata.show', $wisata));
        $detailFuture->assertOk();
        $detailFuture->assertSee($expectedLabel);
        $detailFuture->assertSee('min="' . $bukaDate . '"', false);

        // Tanggal sebelum tanggal_buka ditolak saat checkout
        $this->actingAs($wisatawan)->get(route('pemesanan.checkout', [
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
        ]))->assertRedirect(route('wisata.show', $wisata));

        // Tanggal dalam rentang tutup sementara juga ditolak
        $this->actingAs($wisatawan)->get(route('pemesanan.checkout', [
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => $tutupMulai,
            'jumlah_tiket' => 1,
        ]))->assertRedirect(route('wisata.show', $wisata));

        // Tanggal pada tanggal_buka (di luar tutup sementara) diizinkan
        $this->actingAs($wisatawan)->get(route('pemesanan.checkout', [
            'wisata_id' => $wisata->id,
            'tanggal_kunjungan' => $bukaDate,
            'jumlah_tiket' => 1,
        ]))->assertOk();
    }

    public function test_status_badge_logic_on_manage_and_public_catalog(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $todayJakarta = Carbon::today('Asia/Jakarta');

        // 1. status_buka = false -> TUTUP
        $wTutup = $this->createWisata($pengelola, [
            'nama' => 'Badge Tutup',
            'status_buka' => false,
            'tanggal_buka' => $todayJakarta->toDateString(),
        ]);

        // 2. status_buka = true, tanggal_buka di masa depan -> AKAN BUKA
        $wAkanBuka = $this->createWisata($pengelola, [
            'nama' => 'Badge Akan Buka',
            'status_buka' => true,
            'tanggal_buka' => $todayJakarta->copy()->addDays(3)->toDateString(),
        ]);

        // 3. status_buka = true, tanggal_buka <= hari ini, dalam rentang tutup sementara -> TUTUP SEMENTARA
        $wTutupSementara = $this->createWisata($pengelola, [
            'nama' => 'Badge Tutup Sementara',
            'status_buka' => true,
            'tanggal_buka' => $todayJakarta->copy()->subDays(2)->toDateString(),
            'tanggal_tutup_mulai' => $todayJakarta->toDateString(),
            'tanggal_tutup_selesai' => $todayJakarta->copy()->addDays(2)->toDateString(),
        ]);

        // 4. status_buka = true, tanggal_buka <= hari ini, tidak tutup sementara -> BUKA
        $wBuka = $this->createWisata($pengelola, [
            'nama' => 'Badge Buka',
            'status_buka' => true,
            'tanggal_buka' => $todayJakarta->toDateString(),
        ]);

        $this->assertSame('TUTUP', $wTutup->statusOperasionalBadge()['label']);
        $this->assertSame('AKAN BUKA', $wAkanBuka->statusOperasionalBadge()['label']);
        $this->assertSame('TUTUP SEMENTARA', $wTutupSementara->statusOperasionalBadge()['label']);
        $this->assertSame('BUKA', $wBuka->statusOperasionalBadge()['label']);

        $manage = $this->actingAs($pengelola)->get(route('wisata.manage'));
        $manage->assertOk();
        $manage->assertSee('TUTUP');
        $manage->assertSee('AKAN BUKA');
        $manage->assertSee('TUTUP SEMENTARA');
        $manage->assertSee('BUKA');

        $catalog = $this->get(route('wisata.index'));
        $catalog->assertOk();
        $catalog->assertSee('AKAN BUKA');
        $catalog->assertSee('TUTUP SEMENTARA');
        $catalog->assertSee('BUKA');
    }

    public function test_qr_code_eticket_hidden_for_pengelola_but_visible_for_wisatawan(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');
        $wisata = $this->createWisata($pengelola, ['harga_tiket' => 50000]);

        $pemesanan = new Pemesanan([
            'kode_tiket' => 'TKT-QR0001',
            'wisata_id' => $wisata->id,
            'nama_pemesan' => 'Budi Santoso',
            'email_pemesan' => 'budi@gmail.com',
            'no_telepon' => '081234567890',
            'alamat' => 'Sleman',
            'metode_pembayaran' => 'Transfer Bank (BCA)',
            'bukti_pembayaran' => 'bukti-pembayaran/contoh.jpg',
            'tanggal_kunjungan' => Carbon::tomorrow()->toDateString(),
            'jumlah_tiket' => 1,
            'total_harga' => 50000,
            'status' => 'paid',
            'paid_at' => now(),
        ]);
        $pemesanan->user_id = $wisatawan->id;
        $pemesanan->save();

        // Wisatawan pemilik tiket melihat QR Code E-Tiket
        $wisatawanView = $this->actingAs($wisatawan)->get(route('pemesanan.show', $pemesanan));
        $wisatawanView->assertOk();
        $wisatawanView->assertSee('QR Code E-Tiket (Tunjukkan ke Petugas)');
        $wisatawanView->assertSee('id="ticket-qrcode"', false);

        // Pengelola melihat Foto Bukti Pembayaran, tetapi TIDAK melihat QR Code E-Tiket
        $pengelolaView = $this->actingAs($pengelola)->get(route('pemesanan.show', $pemesanan));
        $pengelolaView->assertOk();
        $pengelolaView->assertSee('Foto Bukti Pembayaran');
        $pengelolaView->assertDontSee('QR Code E-Tiket (Tunjukkan ke Petugas)');
        $pengelolaView->assertDontSee('id="ticket-qrcode"', false);
    }

    public function test_testimoni_lightbox_kelola_gambar_mobile_sidebar_and_harga_filter(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');
        $wisatawan = $this->createUserWithRole('wisatawan');

        $wMurah = $this->createWisata($pengelola, [
            'nama' => 'Wisata Murah',
            'harga_tiket' => 15000,
            'gambar' => 'https://example.com/foto-url.jpg',
        ]);
        $wSedang = $this->createWisata($pengelola, [
            'nama' => 'Wisata Sedang',
            'harga_tiket' => 35000,
            'gambar' => 'wisata/foto-lokal.jpg',
        ]);
        $wMahal = $this->createWisata($pengelola, [
            'nama' => 'Wisata Mahal',
            'harga_tiket' => 80000,
            'gambar' => 'storage/wisata/foto-prefixed.jpg',
        ]);

        // 1. Testimoni dengan beberapa media menampilkan lightbox & navigasi kanan-kiri
        Testimoni::create([
            'user_id' => $wisatawan->id,
            'wisata_id' => $wMurah->id,
            'rating' => 5,
            'pesan' => 'Bagus sekali!',
            'media' => [
                ['type' => 'image', 'path' => 'testimoni/foto1.jpg'],
                ['type' => 'video', 'path' => 'testimoni/video1.mp4'],
            ],
        ]);
        $detail = $this->get(route('wisata.show', $wMurah));
        $detail->assertOk();
        $detail->assertSee('openLightbox', false);
        $detail->assertSee('prevMedia()', false);
        $detail->assertSee('nextMedia()', false);

        // 2. Tabel kelola wisata menampilkan gambar URL eksternal maupun storage lokal dengan benar
        $manage = $this->actingAs($pengelola)->get(route('wisata.manage'));
        $manage->assertOk();
        $manage->assertSee('https://example.com/foto-url.jpg', false);
        $manage->assertSee('storage/wisata/foto-lokal.jpg', false);
        $manage->assertDontSee('storage/https://example.com', false);
        // 3. Sidebar mobile menggunakan transisi slide yang halus
        $manage->assertSee('-translate-x-full md:translate-x-0', false);

        // 4. Filter kisaran harga & urutan harga terendah / tertinggi
        $rangeResp = $this->get(route('wisata.index', [
            'harga_min' => 20000,
            'harga_max' => 50000,
        ]));
        $rangeResp->assertOk();
        $rangeResp->assertSee('Wisata Sedang');
        $rangeResp->assertDontSee('Wisata Murah');
        $rangeResp->assertDontSee('Wisata Mahal');

        $ascResp = $this->get(route('wisata.index', ['sort' => 'harga_asc']));
        $ascResp->assertOk();
        $ascResp->assertSeeInOrder(['Wisata Murah', 'Wisata Sedang', 'Wisata Mahal']);

        $descResp = $this->get(route('wisata.index', ['sort' => 'harga_desc']));
        $descResp->assertOk();
        $descResp->assertSeeInOrder(['Wisata Mahal', 'Wisata Sedang', 'Wisata Murah']);
    }

    public function test_search_wisata_by_daerah(): void
    {
        $pengelola = $this->createUserWithRole('pengelola');

        $wJatim = $this->createWisata($pengelola, [
            'nama' => 'Gunung Bromo',
            'lokasi' => 'Malang, Jawa Timur',
            'status_buka' => true,
        ]);
        $wJateng = $this->createWisata($pengelola, [
            'nama' => 'Candi Borobudur',
            'lokasi' => 'Magelang, Jawa Tengah',
            'status_buka' => true,
        ]);

        // Halaman utama menampilkan pilihan daerah populer (Jawa Timur, Jawa Tengah, dll.)
        $home = $this->get(route('wisata.index'));
        $home->assertOk();
        $home->assertSee('Semua Daerah');
        $home->assertSee('Jawa Timur');
        $home->assertSee('Jawa Tengah');

        // Klik/filter berdasarkan daerah 'Jawa Timur' menampilkan wisata di Jawa Timur saja
        $jatimResp = $this->get(route('wisata.index', ['daerah' => 'Jawa Timur']));
        $jatimResp->assertOk();
        $jatimResp->assertSee($wJatim->nama);
        $jatimResp->assertDontSee($wJateng->nama);

        // Klik/filter berdasarkan daerah 'Jawa Tengah' menampilkan wisata di Jawa Tengah saja
        $jatengResp = $this->get(route('wisata.index', ['daerah' => 'Jawa Tengah']));
        $jatengResp->assertOk();
        $jatengResp->assertSee($wJateng->nama);
        $jatengResp->assertDontSee($wJatim->nama);
    }
}
