<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->unsignedBigInteger('area_id')->nullable()->after('nama_pemilik');
            // Ganti jam_masuk & jam_keluar ke datetime agar bisa hitung menit
            $table->datetime('masuk_at')->nullable()->after('area_id');
            $table->datetime('keluar_at')->nullable()->after('masuk_at');
        });
    }

    public function down(): void
    {
        Schema::table('transaksi', function (Blueprint $table) {
            $table->dropColumn(['area_id', 'masuk_at', 'keluar_at']);
        });
    }
};
