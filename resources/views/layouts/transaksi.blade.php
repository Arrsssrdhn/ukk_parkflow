@extends('layouts.app')

@section('content')

<div class="page-title">Transaksi Parkir</div>

<!-- Form Kendaraan Masuk -->
<div class="card-box mb-4">
    <div class="card-header-box">Kendaraan Masuk</div>
    <div class="p-3">
        <form method="POST" action="/transaksi/masuk">
            @csrf
            <div class="row g-3 align-items-end">
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px;">Plat Nomor</label>
                    <input type="text" name="plat" class="form-control" placeholder="B 1234 XYZ" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px;">Jenis Kendaraan</label>
                    <select name="jenis" id="jenisSelect" class="form-select" required onchange="updateTarifInfo()">
                        <option value="">Pilih jenis</option>
                        @foreach($tarif as $t)
                        <option value="{{ $t->jenis }}"
                            data-jam1="{{ $t->tarif_jam_pertama }}"
                            data-perjam="{{ $t->tarif_per_jam }}"
                            data-maks="{{ $t->tarif_maksimal }}">
                            {{ $t->jenis }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size:13px;">Nama Pemilik</label>
                    <input type="text" name="nama_pemilik" class="form-control" placeholder="Opsional">
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-size:13px;">Area Parkir</label>
                    <select name="area_id" class="form-select">
                        <option value="">-- Pilih Area --</option>
                        @foreach($areas as $a)
                        <option value="{{ $a->id }}">
                            {{ $a->nama }} ({{ $a->kapasitas - $a->terisi }} slot tersedia)
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-plus-lg me-1"></i> Catat Masuk
                    </button>
                </div>
            </div>
            <!-- Info tarif -->
            <div id="tarifInfo" class="mt-3" style="display:none;">
                <div class="d-flex gap-3 flex-wrap">
                    <span style="font-size:12px;color:var(--subtext);">
                        <i class="bi bi-info-circle me-1"></i>
                        Jam pertama: <strong id="infoJam1">-</strong>
                    </span>
                    <span style="font-size:12px;color:var(--subtext);">
                        Per jam berikutnya: <strong id="infoPerJam">-</strong>
                    </span>
                    <span style="font-size:12px;color:var(--subtext);">
                        Maksimal/hari: <strong id="infoMaks" style="color:#3b5bdb;">-</strong>
                    </span>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Daftar Transaksi Aktif dengan Live Timer -->
<div class="card-box mb-4">
    <div class="card-header-box d-flex justify-content-between align-items-center">
        <span>Kendaraan Aktif</span>
        <span style="font-size:12px;color:var(--subtext);" id="clockNow"></span>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Plat</th>
                <th>Jenis</th>
                <th>Pemilik</th>
                <th>Area</th>
                <th>Masuk</th>
                <th>Durasi</th>
                <th>Estimasi Biaya</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($data->where('status','aktif') as $d)
            @php $area = $d->area_id ? collect($allAreas)->firstWhere('id', $d->area_id) : null; @endphp
            <tr>
                <td style="color:#3b5bdb;font-weight:500;">TRX{{ str_pad($d->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $d->plat }}</td>
                <td>{{ $d->jenis }}</td>
                <td>{{ $d->nama_pemilik ?? '-' }}</td>
                <td>{{ $area->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($d->masuk_at ?? $d->jam_masuk)->format('H:i') }}</td>
                <td>
                    <span class="live-durasi" data-masuk="{{ \Carbon\Carbon::parse($d->masuk_at ?? $d->jam_masuk)->toIso8601String() }}">
                        --:--
                    </span>
                </td>
                <td>
                    <span class="live-biaya"
                        data-masuk="{{ \Carbon\Carbon::parse($d->masuk_at ?? $d->jam_masuk)->toIso8601String() }}"
                        data-jenis="{{ $d->jenis }}"
                        style="color:#3b5bdb;font-weight:500;">
                        Rp -
                    </span>
                </td>
                <td>
                    <form method="POST" action="/transaksi/keluar/{{ $d->id }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-success" title="Catat Keluar">
                            <i class="bi bi-box-arrow-right"></i>
                        </button>
                    </form>
                    <form method="POST" action="/transaksi/hapus/{{ $d->id }}" style="display:inline;"
                          onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="9" class="text-center text-muted py-3">Tidak ada kendaraan aktif</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Riwayat Transaksi Selesai -->
<div class="card-box">
    <div class="card-header-box">Riwayat Transaksi</div>
    @if(session('success'))
    <div class="alert alert-success mx-3 mt-3 py-2 px-3" style="font-size:13px;border-radius:8px;">
        {{ session('success') }}
    </div>
    @endif
    <table class="table">
        <thead>
            <tr>
                <th>ID</th>
                <th>Plat</th>
                <th>Jenis</th>
                <th>Pemilik</th>
                <th>Area</th>
                <th>Masuk</th>
                <th>Keluar</th>
                <th>Durasi</th>
                <th>Biaya</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($data->where('status','selesai') as $d)
            @php
                $area = $d->area_id ? collect($allAreas)->firstWhere('id', $d->area_id) : null;
                $menitDurasi = $d->durasi ?? 0;
                $jamStr = floor($menitDurasi/60).'j '.($menitDurasi%60).'m';
            @endphp
            <tr>
                <td style="color:#3b5bdb;font-weight:500;">TRX{{ str_pad($d->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $d->plat }}</td>
                <td>{{ $d->jenis }}</td>
                <td>{{ $d->nama_pemilik ?? '-' }}</td>
                <td>{{ $area->nama ?? '-' }}</td>
                <td>{{ \Carbon\Carbon::parse($d->masuk_at ?? $d->jam_masuk)->format('H:i') }}</td>
                <td>{{ $d->jam_keluar ?? '-' }}</td>
                <td>{{ $menitDurasi > 0 ? $jamStr : '-' }}</td>
                <td style="font-weight:500;">{{ $d->biaya ? 'Rp '.number_format($d->biaya) : '-' }}</td>
                <td>
                    <a href="/transaksi/struk/{{ $d->id }}" class="btn btn-sm btn-outline-secondary" title="Struk">
                        <i class="bi bi-printer"></i>
                    </a>
                    <form method="POST" action="/transaksi/hapus/{{ $d->id }}" style="display:inline;"
                          onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="10" class="text-center text-muted py-3">Belum ada riwayat transaksi</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<script>
// Data tarif dari server
const tarifData = @json($tarif->keyBy('jenis'));

function formatRp(n) {
    return 'Rp ' + Math.round(n).toLocaleString('id-ID');
}

function hitungBiaya(jenis, menitTotal) {
    const t = tarifData[jenis];
    if (!t) return menitTotal > 0 ? Math.ceil(menitTotal/60) * 3000 : 0;
    const jamTotal = menitTotal / 60;
    let biaya;
    if (jamTotal <= 1) {
        biaya = t.tarif_jam_pertama;
    } else {
        const jamBerikutnya = Math.ceil(jamTotal - 1);
        biaya = t.tarif_jam_pertama + (jamBerikutnya * t.tarif_per_jam);
    }
    return Math.min(biaya, t.tarif_maksimal);
}

// Live clock
function updateClock() {
    const now = new Date();
    const s = now.toLocaleTimeString('id-ID', {hour:'2-digit',minute:'2-digit',second:'2-digit'});
    const el = document.getElementById('clockNow');
    if (el) el.textContent = s;
}

// Live durasi & biaya
function updateLive() {
    const now = new Date();

    document.querySelectorAll('.live-durasi').forEach(el => {
        const masuk = new Date(el.dataset.masuk);
        const diffMs = now - masuk;
        if (diffMs < 0) { el.textContent = '00:00'; return; }
        const totalMenit = Math.floor(diffMs / 60000);
        const jam  = Math.floor(totalMenit / 60);
        const menit = totalMenit % 60;
        el.textContent = String(jam).padStart(2,'0') + 'j ' + String(menit).padStart(2,'0') + 'm';
    });

    document.querySelectorAll('.live-biaya').forEach(el => {
        const masuk  = new Date(el.dataset.masuk);
        const jenis  = el.dataset.jenis;
        const diffMs = now - masuk;
        if (diffMs < 0) { el.textContent = 'Rp 0'; return; }
        const menit = Math.floor(diffMs / 60000);
        el.textContent = formatRp(hitungBiaya(jenis, menit));
    });
}

// Info tarif di form
function updateTarifInfo() {
    const sel = document.getElementById('jenisSelect');
    const opt = sel.options[sel.selectedIndex];
    const info = document.getElementById('tarifInfo');
    if (!opt.value) { info.style.display = 'none'; return; }
    document.getElementById('infoJam1').textContent   = 'Rp ' + parseInt(opt.dataset.jam1).toLocaleString('id-ID');
    document.getElementById('infoPerJam').textContent = 'Rp ' + parseInt(opt.dataset.perjam).toLocaleString('id-ID');
    document.getElementById('infoMaks').textContent   = 'Rp ' + parseInt(opt.dataset.maks).toLocaleString('id-ID');
    info.style.display = 'block';
}

setInterval(() => { updateClock(); updateLive(); }, 1000);
updateClock(); updateLive();
</script>

@endsection
