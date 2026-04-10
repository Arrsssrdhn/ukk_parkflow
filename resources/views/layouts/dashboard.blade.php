@extends('layouts.app')

@section('content')

<div class="page-title">Dashboard</div>
<div class="page-subtitle">Ringkasan aktivitas parkir hari ini</div>

<!-- Stat Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="label">Kendaraan Terparkir</div>
                <div class="value">{{ $kendaraan }}</div>
                <div class="change up">+12% dari kemarin</div>
            </div>
            <div class="icon-wrap"><i class="bi bi-car-front"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="label">Transaksi Hari Ini</div>
                <div class="value">{{ $transaksi }}</div>
                <div class="change up">+5% dari kemarin</div>
            </div>
            <div class="icon-wrap"><i class="bi bi-arrow-left-right"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="label">Pendapatan Hari ini</div>
                <div class="value" style="font-size:20px;">Rp {{ number_format($pendapatan) }}</div>
                <div class="change up">+15%</div>
            </div>
            <div class="icon-wrap"><i class="bi bi-currency-dollar"></i></div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card d-flex justify-content-between align-items-start">
            <div>
                <div class="label">Slot Tersedia</div>
                <div class="value">{{ $slot }}</div>
                <div class="change" style="color:#888;">dari 200 slot</div>
            </div>
            <div class="icon-wrap"><i class="bi bi-geo-alt"></i></div>
        </div>
    </div>
</div>

<!-- Aktivitas Terbaru -->
<div class="card-box">
    <div class="card-header-box">Aktivitas Terbaru</div>
    <table class="table">
        <thead>
            <tr>
                <th>Plat Nomor</th>
                <th>Jenis</th>
                <th>Jam Masuk</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aktivitas as $a)
            <tr>
                <td>{{ $a->plat }}</td>
                <td>{{ $a->jenis }}</td>
                <td>{{ $a->jam_masuk }}</td>
                <td>
                    @if($a->status == 'aktif')
                        <span class="badge-parkir">Parkir</span>
                    @else
                        <span class="badge-keluar">Keluar</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr><td colspan="4" class="text-center text-muted py-3">Belum ada aktivitas</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection
