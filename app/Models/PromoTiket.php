<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PromoTiket extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'judul',
        'diskon_persen',
        'tipe_promo',
        'wisata_id',
        'berlaku_sampai',
        'aktif',
        'sudah_digunakan',
    ];

    protected function casts(): array
    {
        return [
            'berlaku_sampai' => 'date',
            'aktif' => 'boolean',
            'sudah_digunakan' => 'boolean',
        ];
    }

    public function wisata(): BelongsTo
    {
        return $this->belongsTo(Wisata::class);
    }

    public function statusLabel(): string
    {
        if (! $this->aktif) {
            return 'Nonaktif';
        }
        if ($this->tipe_promo === 'sekali_pakai' && $this->sudah_digunakan) {
            return 'Sudah Digunakan';
        }
        if ($this->tipe_promo === 'batas_hari' && $this->berlaku_sampai && $this->berlaku_sampai->isPast() && ! $this->berlaku_sampai->isToday()) {
            return 'Kadaluarsa';
        }

        return 'Masih Berlaku';
    }

    public function isValidForWisata(int $wisataId): bool
    {
        if ($this->statusLabel() !== 'Masih Berlaku') {
            return false;
        }

        return is_null($this->wisata_id) || (int) $this->wisata_id === $wisataId;
    }
}
