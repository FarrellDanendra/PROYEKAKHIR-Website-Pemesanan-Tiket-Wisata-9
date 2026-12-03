<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'pesan',
        'url',
        'tipe',
        'is_read',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function kirim(int $userId, string $judul, string $pesan, ?string $url = null, string $tipe = 'info'): void
    {
        $target = User::find($userId);
        if (! $target || $target->hasRole('petugas')) {
            return;
        }

        self::create([
            'user_id' => $userId,
            'judul' => $judul,
            'pesan' => $pesan,
            'url' => $url,
            'tipe' => $tipe,
            'is_read' => false,
        ]);
    }

    public static function kirimKeNonPetugas(string $judul, string $pesan, ?string $url = null, string $tipe = 'info', ?int $excludeUserId = null): void
    {
        $users = User::whereDoesntHave('roles', fn ($q) => $q->where('name', 'petugas'))
            ->when($excludeUserId, fn ($q) => $q->where('id', '!=', $excludeUserId))
            ->pluck('id');

        $now = now();
        $rows = $users->map(fn ($uid) => [
            'user_id' => $uid,
            'judul' => $judul,
            'pesan' => $pesan,
            'url' => $url,
            'tipe' => $tipe,
            'is_read' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        if (! empty($rows)) {
            self::insert($rows);
        }
    }

    public static function kirimKeAdmin(string $judul, string $pesan, ?string $url = null, string $tipe = 'info'): void
    {
        $admins = User::whereHas('roles', fn ($q) => $q->where('name', 'admin'))
            ->pluck('id');

        $now = now();
        $rows = $admins->map(fn ($uid) => [
            'user_id' => $uid,
            'judul' => $judul,
            'pesan' => $pesan,
            'url' => $url,
            'tipe' => $tipe,
            'is_read' => false,
            'created_at' => $now,
            'updated_at' => $now,
        ])->all();

        if (! empty($rows)) {
            self::insert($rows);
        }
    }
}
