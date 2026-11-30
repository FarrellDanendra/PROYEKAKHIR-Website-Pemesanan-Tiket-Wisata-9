<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            if (Schema::hasColumn('wisatas', 'kode_wisata')) {
                $table->dropUnique(['kode_wisata']);
                $table->dropColumn('kode_wisata');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wisatas', function (Blueprint $table) {
            $table->string('kode_wisata', 50)->nullable()->unique()->after('id');
        });
    }
};