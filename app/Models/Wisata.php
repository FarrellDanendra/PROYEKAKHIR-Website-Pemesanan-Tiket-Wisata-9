<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Wisata extends Model
{
    use HasFactory, SoftDeletes;

    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DITOLAK = 'ditolak';

    protected $table = 'wisatas';

    protected $fillable = [
        'kategori_wisata_id',
        'user_id',
        'nama',
        'slug',
        'deskripsi',
        'harga_tiket',
        'metode_pembayaran',
        'lokasi',
        'jam_operasional',
        'gambar',
        'status_buka',
        'tanggal_buka',
        'tanggal_tutup_mulai',
        'tanggal_tutup_selesai',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'harga_tiket' => 'decimal:2',
            'metode_pembayaran' => 'array',
            'status_buka' => 'boolean',
            'tanggal_buka' => 'date',
            'tanggal_tutup_mulai' => 'date',
            'tanggal_tutup_selesai' => 'date',
            'diverifikasi_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'deleted_at' => 'datetime',
        ];
    }

    /**
     * Daftar metode pembayaran default apabila destinasi belum mengatur metode khusus.
     */
    public static function defaultMetodePembayaran(): array
    {
        return [
            ['nama' => 'Transfer Bank (BCA)', 'nomor' => 'Rek: 123-456-7890 a/n Pengelola'],
            ['nama' => 'QRIS', 'nomor' => 'Scan QRIS di Lokasi / Aplikasi'],
            ['nama' => 'E-Wallet (DANA / OVO)', 'nomor' => '081234567890'],
        ];
    }

    /**
     * Mengambil metode pembayaran yang tersedia untuk destinasi ini.
     */
    public function daftarMetodePembayaran(): array
    {
        if (is_array($this->metode_pembayaran) && count($this->metode_pembayaran) > 0) {
            $filtered = array_values(array_filter(
                $this->metode_pembayaran,
                fn ($m) => ! empty($m['nama']) && ! empty($m['nomor'])
            ));

            if (count($filtered) > 0) {
                return $filtered;
            }
        }

        return self::defaultMetodePembayaran();
    }

    /**
     * Scope query untuk hanya mengambil wisata yang berstatus buka.
     */
    public function scopeBuka(Builder $query): void
    {
        $query->where('status_buka', true);
    }

    /**
     * Scope query untuk hanya mengambil wisata yang sudah disetujui admin.
     */
    public function scopeDisetujui(Builder $query): void
    {
        $query->where('status_verifikasi', self::STATUS_DISETUJUI);
    }

    public function isMenungguPersetujuan(): bool
    {
        return $this->status_verifikasi === self::STATUS_MENUNGGU;
    }

    public function isDisetujui(): bool
    {
        return $this->status_verifikasi === self::STATUS_DISETUJUI;
    }

    public function isDitolak(): bool
    {
        return $this->status_verifikasi === self::STATUS_DITOLAK;
    }

    public function statusVerifikasiLabel(): string
    {
        return match ($this->status_verifikasi) {
            self::STATUS_MENUNGGU => 'Menunggu Persetujuan Admin',
            self::STATUS_DISETUJUI => 'Disetujui (Tayang)',
            self::STATUS_DITOLAK => 'Ditolak (Perlu Revisi)',
            default => ucfirst((string) $this->status_verifikasi),
        };
    }

    /**
     * Cek apakah destinasi tutup pada tanggal tertentu.
     */
    public function isTutupPadaTanggal(string|Carbon $tanggal): bool
    {
        if (! $this->status_buka) {
            return true;
        }

        $target = Carbon::parse($tanggal)->toDateString();

        if ($this->tanggal_buka && $target < $this->tanggal_buka->toDateString()) {
            return true;
        }

        if (! $this->tanggal_tutup_mulai) {
            return false;
        }

        $mulai = $this->tanggal_tutup_mulai->toDateString();
        $selesai = $this->tanggal_tutup_selesai ? $this->tanggal_tutup_selesai->toDateString() : $mulai;

        return $target >= $mulai && $target <= $selesai;
    }

    /**
     * Cek apakah destinasi berstatus buka tetapi tanggal buka operasionalnya masih di masa depan (WIB).
     */
    public function isBelumBuka(): bool
    {
        return (bool) $this->status_buka
            && $this->tanggal_buka !== null
            && $this->tanggal_buka->toDateString() > Carbon::today('Asia/Jakarta')->toDateString();
    }

    /**
     * Cek apakah destinasi sedang dalam rentang tutup sementara pada tanggal tertentu (default hari ini WIB).
     */
    public function isTutupSementara(string|Carbon|null $tanggal = null): bool
    {
        if (! $this->tanggal_tutup_mulai) {
            return false;
        }

        $target = $tanggal
            ? Carbon::parse($tanggal, 'Asia/Jakarta')->toDateString()
            : Carbon::today('Asia/Jakarta')->toDateString();

        $mulai = $this->tanggal_tutup_mulai->toDateString();
        $selesai = $this->tanggal_tutup_selesai ? $this->tanggal_tutup_selesai->toDateString() : $mulai;

        return $target >= $mulai && $target <= $selesai;
    }

    /**
     * Menentukan label dan kelas warna lencana status operasional berdasarkan hari ini (Asia/Jakarta).
     *
     * @return array{key: string, label: string, class: string}
     */
    public function statusOperasionalBadge(): array
    {
        if (! $this->status_buka) {
            return [
                'key' => 'tutup',
                'label' => 'TUTUP',
                'class' => 'bg-rose-100 text-rose-700 border border-rose-200',
            ];
        }

        if ($this->isBelumBuka()) {
            return [
                'key' => 'akan_buka',
                'label' => 'AKAN BUKA',
                'class' => 'bg-amber-100 text-amber-800 border border-amber-200',
            ];
        }

        if ($this->isTutupSementara()) {
            return [
                'key' => 'tutup_sementara',
                'label' => 'TUTUP SEMENTARA',
                'class' => 'bg-rose-100 text-rose-700 border border-rose-200',
            ];
        }

        return [
            'key' => 'buka',
            'label' => 'BUKA',
            'class' => 'bg-emerald-100 text-emerald-700 border border-emerald-200',
        ];
    }

    /**
     * Tanggal paling awal tiket dapat dipesan (hari ini WIB atau tanggal_buka jika di masa depan).
     */
    public function minTanggalPemesanan(): string
    {
        $today = Carbon::today('Asia/Jakarta');
        if ($this->tanggal_buka && $this->tanggal_buka->toDateString() > $today->toDateString()) {
            return $this->tanggal_buka->toDateString();
        }

        return $today->toDateString();
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(KategoriWisata::class, 'kategori_wisata_id');
    }

    public function pengelola(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function verifikator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diverifikasi_oleh');
    }

    public function fasilitas(): BelongsToMany
    {
        return $this->belongsToMany(Fasilitas::class, 'fasilitas_wisata', 'wisata_id', 'fasilitas_id')
            ->withTimestamps();
    }

    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class, 'wisata_id');
    }

    public function testimonis(): HasMany
    {
        return $this->hasMany(Testimoni::class, 'wisata_id')->latest();
    }
}