@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title mb-0">Laporan</div>
    <button class="btn btn-outline-secondary btn-sm" onclick="window.print()">
        <i class="bi bi-upload me-1"></i> Export
    </button>
</div>

<!-- Filter Tanggal -->
<div class="card-box mb-4">
    <div class="p-3">
        <form method="GET" action="/laporan">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label" style="font-size:13px;">Dari Tanggal</label>
                    <input type="date" name="dari" class="form-control" value="{{ request('dari', date('Y-m-01')) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label" style="font-size:13px;">Sampai Tanggal</label>
                    <input type="date" name="sampai" class="form-control" value="{{ request('sampai', date('Y-m-d')) }}">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Tampilkan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Chart -->
<div class="card-box mb-4">
    <div class="card-header-box">Grafik Pendapatan Mingguan</div>
    <div class="p-3">
        <canvas id="chartPendapatan" height="80"></canvas>
    </div>
</div>

<!-- Rekap Transaksi -->
<div class="card-box">
    <div class="card-header-box">Rekap Transaksi</div>
    <table class="table">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Total Transaksi</th>
                <th>Mobil</th>
                <th>Motor</th>
                <th>Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rekap as $r)
            <tr>
                <td>{{ $r->tanggal }}</td>
                <td>{{ $r->total }}</td>
                <td>{{ $r->mobil }}</td>
                <td>{{ $r->motor }}</td>
                <td>Rp {{ number_format($r->pendapatan) }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center text-muted py-3">Belum ada data laporan</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const ctx = document.getElementById('chartPendapatan').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($chartLabels) !!},
        datasets: [{
            label: 'Pendapatan',
            data: {!! json_encode($chartData) !!},
            backgroundColor: '#3b5bdb',
            borderRadius: 6,
            hoverBackgroundColor: '#adb5bd'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                callbacks: {
                    label: ctx => 'Pendapatan: Rp ' + ctx.raw.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            y: { ticks: { callback: v => v/1000000 + 'jt' }, grid: { color: '#f0f2f5' } },
            x: { grid: { display: false } }
        }
    }
});
</script>

@endsection
