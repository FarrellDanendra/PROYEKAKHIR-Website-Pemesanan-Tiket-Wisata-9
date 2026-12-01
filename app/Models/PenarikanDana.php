<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenarikanDana extends Model
{
    use HasFactory;

    protected $table = 'penarikan_danas';

    protected $fillable = [
        'kode_penarikan',
        'user_id',
        'nominal',
        'metode_tujuan',
        'nomor_rekening',
        'keterangan',
        'status',
        'idempotency_key',
        'tanggal_penarikan',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'tanggal_penarikan' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
