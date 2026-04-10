<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksi';
    protected $fillable = [
        'plat', 'jenis', 'nama_pemilik', 'area_id',
        'jam_masuk', 'jam_keluar',
        'masuk_at', 'keluar_at',
        'durasi', 'biaya', 'status'
    ];

    protected $casts = [
        'masuk_at'  => 'datetime',
        'keluar_at' => 'datetime',
    ];
}
