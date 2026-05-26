<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Tarif;
use App\Models\Kendaraan;

class TarifController extends Controller
{
    public function index()
    {
        $tarifs = Tarif::with('kendaraan')->get();
        $kendaraans = Kendaraan::all();
        return view('pages.tarif', compact('tarifs', 'kendaraans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraan,id',
            'harga' => 'required|numeric'
        ]);
        Tarif::create($request->all());
        return redirect()->back()->with('success', 'Berhasil menambahkan tarif');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kendaraan_id' => 'required|exists:kendaraan,id',
            'harga' => 'required|numeric'
        ]);
        Tarif::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Berhasil update tarif');
    }

    public function destroy($id)
    {
        Tarif::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Berhasil menghapus tarif');
    }
}
