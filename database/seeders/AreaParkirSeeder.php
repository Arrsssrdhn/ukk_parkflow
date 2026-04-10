<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AreaParkirSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('area_parkir')->truncate();
        DB::table('area_parkir')->insert([
            ['nama' => 'Zona A - Utara',  'kapasitas' => 50,  'terisi' => 35, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Zona B - Selatan','kapasitas' => 80,  'terisi' => 60, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Zona C - Timur',  'kapasitas' => 70,  'terisi' => 33, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Zona D - Barat',  'kapasitas' => 60,  'terisi' => 58, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Zona E - VIP',    'kapasitas' => 20,  'terisi' => 12, 'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Zona F - Motor',  'kapasitas' => 120, 'terisi' => 88, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
