@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div class="page-title mb-0">Area Parkir</div>
    <div style="font-size:13px;color:var(--subtext);">
        Total slot: <strong style="color:var(--text);">{{ $data->sum('kapasitas') }}</strong> |
        Tersedia: <strong style="color:#2f9e44;">{{ $data->sum(fn($d) => $d->kapasitas - $d->terisi) }}</strong>
    </div>
</div>

<div class="row g-3">
    @forelse($data as $d)
    @php
        $persen   = $d->kapasitas > 0 ? round(($d->terisi / $d->kapasitas) * 100) : 0;
        $tersedia = $d->kapasitas - $d->terisi;
        $danger   = $persen >= 90;
        $warn     = $persen >= 70 && $persen < 90;
        $color    = $danger ? '#e03131' : ($warn ? '#f59f00' : '#3b5bdb');
        $barClass = $danger ? 'bg-danger' : ($warn ? 'bg-warning' : '');
    @endphp
    <div class="col-md-4">
        <div class="stat-card">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <div class="d-flex align-items-center gap-2">
                    <span style="color:{{ $color }};font-size:18px;"><i class="bi bi-geo-alt-fill"></i></span>
                    <div>
                        <div style="font-weight:600;font-size:14px;color:var(--text);">{{ $d->nama }}</div>
                        <div style="font-size:12px;color:var(--subtext);">{{ $d->terisi }} / {{ $d->kapasitas }} terisi</div>
                    </div>
                </div>
                <div style="font-size:20px;font-weight:700;color:{{ $color }};">{{ $persen }}%</div>
            </div>
            <div class="progress mb-2" style="height:8px;border-radius:4px;background:rgba(0,0,0,0.08);">
                <div class="progress-bar {{ $barClass }}" role="progressbar"
                    style="width:{{ $persen }}%;{{ !$barClass ? 'background:#3b5bdb;' : '' }}border-radius:4px;transition:width 0.5s;">
                </div>
            </div>
            <div class="d-flex justify-content-between" style="font-size:12px;">
                <span style="color:{{ $color }};">
                    @if($danger) ⚠️ Hampir penuh
                    @elseif($warn) Cukup ramai
                    @else Tersedia
                    @endif
                </span>
                <span style="color:{{ $tersedia > 0 ? '#2f9e44' : '#e03131' }};font-weight:600;">
                    {{ $tersedia }} slot tersedia
                </span>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center text-muted py-4">Belum ada data area parkir</div>
    @endforelse
</div>

@endsection
