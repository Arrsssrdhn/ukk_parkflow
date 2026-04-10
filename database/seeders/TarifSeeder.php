<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TarifSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('tarif')->truncate();
        DB::table('tarif')->insert([
            ['jenis' => 'Mobil',  'tarif_jam_pertama' => 5000,  'tarif_per_jam' => 3000, 'tarif_maksimal' => 50000,  'created_at' => now(), 'updated_at' => now()],
            ['jenis' => 'Motor',  'tarif_jam_pertama' => 2000,  'tarif_per_jam' => 1000, 'tarif_maksimal' => 15000,  'created_at' => now(), 'updated_at' => now()],
            ['jenis' => 'Truk',   'tarif_jam_pertama' => 10000, 'tarif_per_jam' => 5000, 'tarif_maksimal' => 80000,  'created_at' => now(), 'updated_at' => now()],
            ['jenis' => 'Bus',    'tarif_jam_pertama' => 15000, 'tarif_per_jam' => 7000, 'tarif_maksimal' => 100000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
