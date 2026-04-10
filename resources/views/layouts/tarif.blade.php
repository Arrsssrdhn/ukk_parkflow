@extends('layouts.app')

@section('content')

<div class="page-title">Tarif Parkir</div>
<div class="page-subtitle">Tarif dihitung berdasarkan durasi parkir secara realtime</div>

<!-- Tarif Cards -->
<div class="row g-3 mb-4">
    @php
        $icons = ['Mobil'=>'bi-car-front','Motor'=>'bi-bicycle','Truk'=>'bi-truck','Bus'=>'bi-bus-front'];
        $colors = ['Mobil'=>'#3b5bdb','Motor'=>'#2f9e44','Truk'=>'#e67700','Bus'=>'#7c3aed'];
    @endphp
    @foreach($data as $d)
    @php $ic = $icons[$d->jenis] ?? 'bi-car-front'; $cl = $colors[$d->jenis] ?? '#3b5bdb'; @endphp
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex align-items-center gap-2 mb-3">
                <div class="icon-wrap" style="background:{{ $cl }}22;color:{{ $cl }};">
                    <i class="bi {{ $ic }}"></i>
                </div>
                <span style="font-weight:700;font-size:15px;color:var(--text);">{{ $d->jenis }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                <span style="color:var(--subtext);">Jam Pertama</span>
                <span style="font-weight:500;color:var(--text);">Rp {{ number_format($d->tarif_jam_pertama) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2" style="font-size:13px;">
                <span style="color:var(--subtext);">Per Jam Berikutnya</span>
                <span style="font-weight:500;color:var(--text);">Rp {{ number_format($d->tarif_per_jam) }}</span>
            </div>
            <div style="border-top:1px solid var(--border);padding-top:10px;margin-top:4px;" class="d-flex justify-content-between">
                <span style="font-size:12px;color:var(--subtext);">Maksimal / Hari</span>
                <span style="font-weight:700;color:{{ $cl }};font-size:14px;">Rp {{ number_format($d->tarif_maksimal) }}</span>
            </div>
        </div>
    </div>
    @endforeach
</div>

<!-- Simulasi Biaya -->
<div class="card-box mb-4">
    <div class="card-header-box">Simulasi Biaya Parkir</div>
    <div class="p-3">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label" style="font-size:13px;">Jenis Kendaraan</label>
                <select id="simJenis" class="form-select" onchange="simulasi()">
                    <option value="">Pilih jenis</option>
                    @foreach($data as $d)
                    <option value="{{ $d->jenis }}"
                        data-jam1="{{ $d->tarif_jam_pertama }}"
                        data-perjam="{{ $d->tarif_per_jam }}"
                        data-maks="{{ $d->tarif_maksimal }}">{{ $d->jenis }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label" style="font-size:13px;">Durasi (jam)</label>
                <input type="number" id="simJam" class="form-control" value="1" min="1" max="24" oninput="simulasi()">
            </div>
            <div class="col-md-6">
                <div style="background:var(--menu-hover);border-radius:10px;padding:14px 20px;display:flex;align-items:center;justify-content:space-between;">
                    <span style="font-size:13px;color:var(--subtext);">Estimasi Biaya</span>
                    <span id="simHasil" style="font-size:22px;font-weight:700;color:#3b5bdb;">-</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Detail Tarif Table -->
<div class="card-box">
    <div class="card-header-box">Detail Tarif</div>
    <table class="table">
        <thead>
            <tr>
                <th>Jenis Kendaraan</th>
                <th>Jam Pertama</th>
                <th>Per Jam Berikutnya</th>
                <th>Tarif Maksimal / Hari</th>
                <th>Contoh 3 Jam</th>
                <th>Contoh 8 Jam</th>
            </tr>
        </thead>
        <tbody>
            @forelse($data as $d)
            @php
                $contoh3 = min($d->tarif_jam_pertama + (2 * $d->tarif_per_jam), $d->tarif_maksimal);
                $contoh8 = min($d->tarif_jam_pertama + (7 * $d->tarif_per_jam), $d->tarif_maksimal);
            @endphp
            <tr>
                <td style="font-weight:600;">{{ $d->jenis }}</td>
                <td>Rp {{ number_format($d->tarif_jam_pertama) }}</td>
                <td>Rp {{ number_format($d->tarif_per_jam) }}</td>
                <td style="color:#3b5bdb;font-weight:600;">Rp {{ number_format($d->tarif_maksimal) }}</td>
                <td>Rp {{ number_format($contoh3) }}</td>
                <td>Rp {{ number_format($contoh8) }}</td>
            </tr>
            @empty
            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada data tarif</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
function simulasi() {
    const sel  = document.getElementById('simJenis');
    const jam  = parseInt(document.getElementById('simJam').value) || 1;
    const opt  = sel.options[sel.selectedIndex];
    const hasil = document.getElementById('simHasil');
    if (!opt.value) { hasil.textContent = '-'; return; }

    const jam1   = parseInt(opt.dataset.jam1);
    const perJam = parseInt(opt.dataset.perjam);
    const maks   = parseInt(opt.dataset.maks);

    let biaya;
    if (jam <= 1) {
        biaya = jam1;
    } else {
        biaya = jam1 + ((jam - 1) * perJam);
    }
    biaya = Math.min(biaya, maks);
    hasil.textContent = 'Rp ' + biaya.toLocaleString('id-ID');
}
</script>

@endsection
