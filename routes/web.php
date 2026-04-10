<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\AdminController;

Route::get('/', fn() => redirect('/login'));

// Auth (public)
Route::get('/login', fn() => view('layouts.login'));
Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout']);

// Protected routes
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Kendaraan
    Route::get('/kendaraan', [KendaraanController::class, 'index']);
    Route::post('/kendaraan/tambah', [KendaraanController::class, 'tambah']);
    Route::delete('/kendaraan/hapus/{id}', [KendaraanController::class, 'hapus']);

    // Transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index']);
    Route::post('/transaksi/masuk', [TransaksiController::class, 'masuk']);
    Route::post('/transaksi/keluar/{id}', [TransaksiController::class, 'keluar']);
    Route::get('/transaksi/struk/{id}', [TransaksiController::class, 'struk']);
    Route::delete('/transaksi/hapus/{id}', [TransaksiController::class, 'hapus']);

    // Area Parkir
    Route::get('/area', function () {
        $data = collect(DB::table('area_parkir')->get());
        return view('layouts.area', compact('data'));
    });

    // Tarif
    Route::get('/tarif', function () {
        $data = DB::table('tarif')->get();
        return view('layouts.tarif', compact('data'));
    });

    // Laporan
    Route::get('/laporan', function () {
        $dari   = request('dari', date('Y-m-01'));
        $sampai = request('sampai', date('Y-m-d'));

        $rekap = DB::table('transaksi')
            ->selectRaw('DATE(created_at) as tanggal, COUNT(*) as total,
                SUM(CASE WHEN jenis="Mobil" THEN 1 ELSE 0 END) as mobil,
                SUM(CASE WHEN jenis="Motor" THEN 1 ELSE 0 END) as motor,
                SUM(biaya) as pendapatan')
            ->whereBetween(DB::raw('DATE(created_at)'), [$dari, $sampai])
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('tanggal', 'desc')
            ->get();

        $chart = DB::table('transaksi')
            ->selectRaw('DATE(created_at) as tgl, SUM(biaya) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy(DB::raw('DATE(created_at)'))
            ->orderBy('tgl')
            ->get()->keyBy('tgl');

        $chartLabels = [];
        $chartData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $tgl = now()->subDays($i)->format('Y-m-d');
            $hari = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'][now()->subDays($i)->dayOfWeek];
            $chartLabels[] = $hari;
            $chartData[]   = (int)($chart[$tgl]->total ?? 0);
        }

        return view('layouts.laporan', compact('rekap', 'chartLabels', 'chartData'));
    });

    // Admin
    Route::get('/admin', [AdminController::class, 'index']);
    Route::post('/admin/tambah', [AdminController::class, 'tambah']);
    Route::delete('/admin/hapus/{id}', [AdminController::class, 'hapus']);
});
