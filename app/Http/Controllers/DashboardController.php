<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Hitung dari transaksi aktif, bukan model Kendaraan
        $kendaraan  = Transaksi::where('status', 'aktif')->count();
        $transaksi  = Transaksi::whereDate('created_at', today())->count();
        $pendapatan = Transaksi::whereDate('created_at', today())->sum('biaya');
        $totalSlot  = DB::table('area_parkir')->sum('kapasitas') ?: 200;
        $terisi     = DB::table('area_parkir')->sum('terisi') ?: 0;
        $slot       = max(0, $totalSlot - $terisi);
        $aktivitas  = Transaksi::latest()->take(10)->get();

        return view('layouts.dashboard', compact('kendaraan', 'transaksi', 'pendapatan', 'slot', 'aktivitas'));
    }
}
