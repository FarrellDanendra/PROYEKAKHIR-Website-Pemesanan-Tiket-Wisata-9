<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->text('gambar')->nullable()->change();
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            $table->text('bukti_refund')->nullable()->change();
        });

        Schema::table('pengajuan_pengelolas', function (Blueprint $table) {
            $table->text('dokumen_ktp')->change();
            $table->text('dokumen_izin')->change();
        });
    }

    public function down(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->string('gambar')->nullable()->change();
        });

        Schema::table('pemesanans', function (Blueprint $table) {
            $table->string('bukti_refund')->nullable()->change();
        });

        Schema::table('pengajuan_pengelolas', function (Blueprint $table) {
            $table->string('dokumen_ktp')->change();
            $table->string('dokumen_izin')->change();
        });
    }
};
