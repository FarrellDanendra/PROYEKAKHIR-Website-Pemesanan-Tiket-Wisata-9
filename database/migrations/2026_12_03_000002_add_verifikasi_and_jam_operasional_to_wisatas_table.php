<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->string('jam_operasional', 100)->nullable()->after('lokasi');
            $table->string('status_verifikasi', 30)->default('disetujui')->after('status_buka');
            $table->text('catatan_revisi')->nullable()->after('status_verifikasi');
            $table->foreignId('diverifikasi_oleh')->nullable()->after('catatan_revisi')->constrained('users')->nullOnDelete();
            $table->timestamp('diverifikasi_at')->nullable()->after('diverifikasi_oleh');
        });
    }

    public function down(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diverifikasi_oleh');
            $table->dropColumn([
                'jam_operasional',
                'status_verifikasi',
                'catatan_revisi',
                'diverifikasi_at',
            ]);
        });
    }
};
