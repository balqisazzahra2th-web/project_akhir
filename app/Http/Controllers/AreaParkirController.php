<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AreaParkir;

class AreaParkirController extends Controller
{
    public function index()
    {
        $areas = AreaParkir::all();
        return view('pages.area_parkir', compact('areas'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama_area' => 'required']);
        AreaParkir::create($request->all());
        return redirect()->back()->with('success', 'Berhasil menambahkan area parkir');
    }

    public function update(Request $request, $id)
    {
        $request->validate(['nama_area' => 'required']);
        AreaParkir::findOrFail($id)->update($request->all());
        return redirect()->back()->with('success', 'Berhasil update area parkir');
    }

    public function destroy($id)
    {
        AreaParkir::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Berhasil menghapus area parkir');
    }
}
