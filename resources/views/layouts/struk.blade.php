<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Struk Parkir - {{ $t->plat }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f0f2f5; display: flex; justify-content: center; align-items: center; min-height: 100vh; font-family: 'Segoe UI', sans-serif; }
        .struk {
            background: #fff;
            width: 320px;
            border-radius: 16px;
            padding: 28px 24px;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
        }
        .struk-header { text-align: center; margin-bottom: 20px; }
        .struk-header .logo { font-size: 28px; margin-bottom: 4px; }
        .struk-header h5 { font-weight: 700; font-size: 16px; margin: 0; color: #1a1a2e; }
        .struk-header small { color: #888; font-size: 11px; }
        .divider { border: none; border-top: 1px dashed #dee2e6; margin: 16px 0; }
        .struk-row { display: flex; justify-content: space-between; margin-bottom: 8px; font-size: 13px; }
        .struk-row .label { color: #888; }
        .struk-row .value { font-weight: 500; color: #1a1a2e; }
        .struk-total { background: #f8f9fa; border-radius: 10px; padding: 14px; margin: 16px 0; text-align: center; }
        .struk-total .label { font-size: 12px; color: #888; margin-bottom: 4px; }
        .struk-total .amount { font-size: 24px; font-weight: 700; color: #3b5bdb; }
        .struk-footer { text-align: center; font-size: 11px; color: #aaa; margin-top: 16px; }
        .badge-id { background: #eef2ff; color: #3b5bdb; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .btn-print { background: #3b5bdb; color: #fff; border: none; border-radius: 8px; padding: 10px; width: 100%; font-size: 13px; cursor: pointer; margin-top: 4px; }
        .btn-back { background: #f1f3f5; color: #555; border: none; border-radius: 8px; padding: 10px; width: 100%; font-size: 13px; cursor: pointer; margin-top: 8px; }

        @media print {
            body { background: #fff; }
            .struk { box-shadow: none; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>

<div class="struk">
    <div class="struk-header">
        <div class="logo">🚗</div>
        <h5>ParkFlow</h5>
        <small>Smart Parking System</small>
    </div>

    <div class="text-center mb-3">
        <span class="badge-id">TRX{{ str_pad($t->id, 3, '0', STR_PAD_LEFT) }}</span>
    </div>

    <hr class="divider">

    <div class="struk-row">
        <span class="label">Plat Nomor</span>
        <span class="value">{{ $t->plat }}</span>
    </div>
    <div class="struk-row">
        <span class="label">Jenis</span>
        <span class="value">{{ $t->jenis }}</span>
    </div>
    @if($t->nama_pemilik)
    <div class="struk-row">
        <span class="label">Nama Pemilik</span>
        <span class="value">{{ $t->nama_pemilik }}</span>
    </div>
    @endif

    <hr class="divider">

    <div class="struk-row">
        <span class="label">Jam Masuk</span>
        <span class="value">{{ $t->jam_masuk }}</span>
    </div>
    <div class="struk-row">
        <span class="label">Jam Keluar</span>
        <span class="value">{{ $t->jam_keluar }}</span>
    </div>
    <div class="struk-row">
        <span class="label">Durasi</span>
        <span class="value">
            @php
                $m = $t->durasi ?? 0;
                echo floor($m/60).'j '.($m%60).'m';
            @endphp
        </span>
    </div>
    @if($area)
    <div class="struk-row">
        <span class="label">Area Parkir</span>
        <span class="value">{{ $area->nama }}</span>
    </div>
    @endif
    <div class="struk-row">
        <span class="label">Tanggal</span>
        <span class="value">{{ \Carbon\Carbon::parse($t->created_at)->format('d/m/Y') }}</span>
    </div>

    <div class="struk-total">
        <div class="label">Total Biaya</div>
        <div class="amount">Rp {{ number_format($t->biaya) }}</div>
    </div>

    <div class="struk-footer">
        Terima kasih telah menggunakan ParkFlow<br>
        © 2026 ParkFlow. All rights reserved.
    </div>

    <div class="no-print">
        <button class="btn-print" onclick="window.print()">🖨️ Cetak Struk</button>
        <button class="btn-back" onclick="window.location='/transaksi'">← Kembali</button>
    </div>
</div>

</body>
</html>
