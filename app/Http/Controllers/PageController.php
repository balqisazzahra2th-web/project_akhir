<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kendaraan;
use App\Models\AreaParkir;
use App\Models\Transaksi;
use App\Models\User;

class PageController extends Controller
{
    public function dashboard()
    {
        $kendaraanCount = Kendaraan::count();
        $areaCount = AreaParkir::count();
        $transaksiCount = Transaksi::count();
        $userCount = User::count();
        return view('pages.dashboard', compact('kendaraanCount', 'areaCount', 'transaksiCount', 'userCount'));
    }

    public function laporan(Request $request)
    {
        $query = Transaksi::with(['kendaraan', 'area']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('jam_masuk', [$request->start_date . ' 00:00:00', $request->end_date . ' 23:59:59']);
        } elseif ($request->filled('filter')) {
            $filter = $request->filter;
            if ($filter == 'hari_ini') {
                $query->whereDate('jam_masuk', today());
            } elseif ($filter == 'minggu_ini') {
                $query->whereBetween('jam_masuk', [now()->startOfWeek(), now()->endOfWeek()]);
            } elseif ($filter == 'bulan_ini') {
                $query->whereMonth('jam_masuk', now()->month)
                      ->whereYear('jam_masuk', now()->year);
            }
        }

        $transaksis = $query->orderBy('jam_masuk', 'desc')->get();
        $grandTotal = $transaksis->sum('total_bayar');

        return view('pages.laporan', compact('transaksis', 'grandTotal'));
    }
}
