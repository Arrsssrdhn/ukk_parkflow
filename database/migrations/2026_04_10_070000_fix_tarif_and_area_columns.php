<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Fix tarif table - tambah kolom yang belum ada
        Schema::table('tarif', function (Blueprint $table) {
            if (!Schema::hasColumn('tarif', 'jenis')) {
                $table->string('jenis')->after('id');
            }
            if (!Schema::hasColumn('tarif', 'tarif_jam_pertama')) {
                $table->integer('tarif_jam_pertama')->default(2000)->after('jenis');
            }
            if (!Schema::hasColumn('tarif', 'tarif_per_jam')) {
                $table->integer('tarif_per_jam')->default(1000)->after('tarif_jam_pertama');
            }
            if (!Schema::hasColumn('tarif', 'tarif_maksimal')) {
                $table->integer('tarif_maksimal')->default(15000)->after('tarif_per_jam');
            }
        });

        // Fix area_parkir - pastikan semua kolom ada
        Schema::table('area_parkir', function (Blueprint $table) {
            if (!Schema::hasColumn('area_parkir', 'nama')) {
                $table->string('nama')->after('id');
            }
            if (!Schema::hasColumn('area_parkir', 'kapasitas')) {
                $table->integer('kapasitas')->default(50)->after('nama');
            }
        });
    }

    public function down(): void {}
};
