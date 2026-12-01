<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penarikan_danas', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penarikan', 30)->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->string('metode_tujuan', 100);
            $table->string('nomor_rekening', 100);
            $table->string('keterangan', 255)->nullable();
            $table->string('status', 30)->default('berhasil');
            $table->string('idempotency_key', 64)->nullable()->unique();
            $table->timestamp('tanggal_penarikan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penarikan_danas');
    }
};
