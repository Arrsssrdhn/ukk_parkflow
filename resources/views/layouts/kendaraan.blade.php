@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <div class="page-title mb-0">Data Kendaraan</div>
        <div style="font-size:13px;color:var(--subtext);">Data diambil dari riwayat transaksi parkir</div>
    </div>
    <div style="font-size:13px;color:var(--subtext);">
        Total: <strong style="color:var(--text);">{{ $data->count() }}</strong> kendaraan
    </div>
</div>

<!-- Search -->
<div class="mb-3">
    <input type="text" id="searchInput" class="form-control"
        placeholder="🔍  Cari plat atau pemilik..."
        style="max-width:320px;font-size:13px;"
        onkeyup="filterTable()">
</div>

<div class="card-box">
    <table class="table" id="kendaraanTable">
        <thead>
            <tr>
                <th>Plat Nomor</th>
                <th>Jenis</th>
                <th>Pemilik</th>
                <th>Total Transaksi</th>
                <th>Terakhir Parkir</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
            <tr>
                <td style="font-weight:600;">{{ $d->plat }}</td>
                <td>{{ $d->jenis }}</td>
                <td>{{ $d->nama_pemilik ?? '-' }}</td>
                <td>
                    <span style="background:var(--menu-hover);color:var(--menu-active-text);padding:2px 10px;border-radius:20px;font-size:12px;">
                        {{ $d->total_transaksi }}x
                    </span>
                </td>
                <td style="font-size:13px;color:var(--subtext);">
                    {{ \Carbon\Carbon::parse($d->last_seen)->format('d/m/Y H:i') }}
                </td>
                <td>
                    @if($d->status == 'aktif')
                        <span class="badge-parkir">Terparkir</span>
                    @else
                        <span class="badge-keluar">Keluar</span>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-4">
                    Belum ada data kendaraan.<br>
                    <small>Data akan muncul setelah ada transaksi parkir.</small>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
function filterTable() {
    const input = document.getElementById('searchInput').value.toLowerCase();
    const rows  = document.querySelectorAll('#kendaraanTable tbody tr');
    rows.forEach(row => {
        row.style.display = row.innerText.toLowerCase().includes(input) ? '' : 'none';
    });
}
</script>

@endsection
