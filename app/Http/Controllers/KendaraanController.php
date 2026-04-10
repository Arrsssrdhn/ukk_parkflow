<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class KendaraanController extends Controller
{
    public function index()
    {
        // Ambil data unik kendaraan dari transaksi, ambil record terbaru per plat
        $data = DB::table('transaksi')
            ->select('plat', 'jenis', 'nama_pemilik', 'status',
                     DB::raw('MAX(created_at) as last_seen'),
                     DB::raw('COUNT(*) as total_transaksi'))
            ->groupBy('plat', 'jenis', 'nama_pemilik', 'status')
            ->orderBy('last_seen', 'desc')
            ->get();

        return view('layouts.kendaraan', compact('data'));
    }
}
