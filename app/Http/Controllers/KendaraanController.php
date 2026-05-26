<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;

class KendaraanController extends Controller
{
    public function index()
    {
        $kendaraans = Kendaraan::all();
        return view('pages.kendaraan', compact('kendaraans'));
    }

    public function store(Request $request)
    {
        $request->validate(['jenis_kendaraan' => 'required']);
        Kendaraan::create($request->all());
        return redirect()->back()->with('success', 'Berhasil menambahkan kendaraan');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['jenis_kendaraan' => 'required']);
        Kendaraan::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Berhasil update kendaraan');
    }

    public function destroy($id)
    {
        Kendaraan::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Berhasil menghapus kendaraan');
    }
}
