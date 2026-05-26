<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\Tarif;
use Carbon\Carbon;

class TransaksiController extends Controller
{

    public function index()
    {
        // Ambil transaksi dengan relasinya
        $transaksis = Transaksi::with(['kendaraan', 'area'])->get();

        // Ambil tarif beserta relasi kendaraan (UNTUK DROPDOWN)
        $tarifs = Tarif::with('kendaraan')->get();

        // Ambil area parkir
        $areas = AreaParkir::all();

        return view('pages.transaksi', compact(
            'transaksis',
            'tarifs',
            'areas'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'plat_nomor' => 'required',
            'tarif_id' => 'required', // Tetap menggunakan nama input form
            'area_id' => 'required',
        ]);

        // Cari data tarif untuk mendapatkan id kendaraan
        $tarif = Tarif::findOrFail($request->tarif_id);

        Transaksi::create([
            'plat_nomor' => $request->plat_nomor,
            'kendaraan_id' => $tarif->kendaraan_id, // Simpan sebagai kendaraan_id menyesuaikan database
            'area_id' => $request->area_id,
            'jam_masuk' => Carbon::now(),
        ]);

        return redirect()->back()
            ->with('success', 'Transaksi masuk berhasil dicatat.');
    }

    public function keluar($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        $jam_keluar = Carbon::now();

        $transaksi->jam_keluar = $jam_keluar;

        // Ambil tarif berdasarkan jenis kendaraan yang ada di transaksi
        $tarif = Tarif::where('kendaraan_id', $transaksi->kendaraan_id)->first();

        if ($tarif) {

            $transaksi->total_bayar =
                $tarif->harga; // Gunakan parameter dari field harga

        } else {

            $transaksi->total_bayar = 0;

        }

        $transaksi->save();

        return redirect()->back()
            ->with('success',
            'Transaksi keluar berhasil.');
    }

}