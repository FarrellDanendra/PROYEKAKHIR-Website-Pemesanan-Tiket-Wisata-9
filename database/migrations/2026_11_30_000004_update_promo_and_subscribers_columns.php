<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('promo_tikets', function (Blueprint $table) {
            $table->string('tipe_promo', 30)->default('permanen')->after('diskon_persen'); // sekali_pakai, batas_hari, permanen
            $table->boolean('sudah_digunakan')->default(false)->after('aktif');
        });

        Schema::table('subscribers', function (Blueprint $table) {
            $table->unsignedTinyInteger('submissions_today')->default(1)->after('user_id');
            $table->date('last_submitted_date')->nullable()->after('submissions_today');
        });
    }

    public function down(): void
    {
        Schema::table('promo_tikets', function (Blueprint $table) {
            $table->dropColumn(['tipe_promo', 'sudah_digunakan']);
        });

        Schema::table('subscribers', function (Blueprint $table) {
            $table->dropColumn(['submissions_today', 'last_submitted_date']);
        });
    }
};
