<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('area_parkir', function (Blueprint $table) {
            if (!Schema::hasColumn('area_parkir', 'nama')) {
                $table->string('nama')->after('id');
            }
            if (!Schema::hasColumn('area_parkir', 'kapasitas')) {
                $table->integer('kapasitas')->default(50)->after('nama');
            }
            if (!Schema::hasColumn('area_parkir', 'terisi')) {
                $table->integer('terisi')->default(0)->after('kapasitas');
            }
        });
    }

    public function down(): void
    {
        Schema::table('area_parkir', function (Blueprint $table) {
            $table->dropColumn(['terisi']);
        });
    }
};
