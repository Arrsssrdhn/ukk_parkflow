<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Kendaraan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function index()
    {
        $data  = Transaksi::latest()->get();
        // Fix: gunakan whereRaw untuk perbandingan kolom
        $areas = DB::table('area_parkir')->whereRaw('terisi < kapasitas')->get();
        $allAreas = DB::table('area_parkir')->get();
        $tarif = DB::table('tarif')->get();
        return view('layouts.transaksi', compact('data', 'areas', 'allAreas', 'tarif'));
    }

    public function masuk(Request $request)
    {
        $request->validate([
            'plat'  => 'required|string|max:20',
            'jenis' => 'required|in:Mobil,Motor,Truk,Bus',
        ]);

        $now = Carbon::now();

        Transaksi::create([
            'plat'         => strtoupper(trim($request->plat)),
            'jenis'        => $request->jenis,
            'nama_pemilik' => $request->nama_pemilik ?: null,
            'area_id'      => $request->area_id ?: null,
            'jam_masuk'    => $now->format('H:i'),
            'masuk_at'     => $now,
            'status'       => 'aktif',
        ]);

        if ($request->area_id) {
            DB::table('area_parkir')->where('id', $request->area_id)->increment('terisi');
        }

        // Auto simpan/update data kendaraan
        Kendaraan::updateOrCreate(
            ['plat' => strtoupper(trim($request->plat))],
            [
                'jenis'   => $request->jenis,
                'pemilik' => $request->nama_pemilik ?: null,
                'status'  => 'parkir',
            ]
        );

        return redirect('/transaksi');
    }

    public function keluar($id)
    {
        $t      = Transaksi::findOrFail($id);
        $masuk  = Carbon::parse($t->masuk_at ?? $t->jam_masuk);
        $keluar = Carbon::now();

        $menitTotal = max(1, $masuk->diffInMinutes($keluar));
        $jamTotal   = $menitTotal / 60;

        $tarif = DB::table('tarif')->where('jenis', $t->jenis)->first();

        if ($tarif) {
            if ($jamTotal <= 1) {
                $biaya = $tarif->tarif_jam_pertama;
            } else {
                $jamBerikutnya = ceil($jamTotal - 1);
                $biaya = $tarif->tarif_jam_pertama + ($jamBerikutnya * $tarif->tarif_per_jam);
            }
            $biaya = min($biaya, $tarif->tarif_maksimal);
        } else {
            $biaya = ceil($jamTotal) * 3000;
        }

        $t->update([
            'jam_keluar' => $keluar->format('H:i'),
            'keluar_at'  => $keluar,
            'durasi'     => $menitTotal,
            'biaya'      => (int) $biaya,
            'status'     => 'selesai',
        ]);

        if ($t->area_id) {
            DB::table('area_parkir')->where('id', $t->area_id)
                ->where('terisi', '>', 0)
                ->decrement('terisi');
        }

        // Update status kendaraan jadi keluar
        Kendaraan::where('plat', $t->plat)->update(['status' => 'keluar']);

        return redirect('/transaksi/struk/' . $id);
    }

    public function struk($id)
    {
        $t    = Transaksi::findOrFail($id);
        $area = $t->area_id ? DB::table('area_parkir')->where('id', $t->area_id)->first() : null;
        return view('layouts.struk', compact('t', 'area'));
    }

    public function hapus($id)
    {
        $t = Transaksi::findOrFail($id);
        if ($t->area_id && $t->status === 'aktif') {
            DB::table('area_parkir')->where('id', $t->area_id)
                ->where('terisi', '>', 0)
                ->decrement('terisi');
        }
        $t->delete();
        return redirect('/transaksi')->with('success', 'Transaksi berhasil dihapus.');
    }
}
