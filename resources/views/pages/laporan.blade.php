@extends('layouts.app')

@section('title', 'Laporan')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Laporan Transaksi Parkir</h1>

    <div class="card shadow mb-4 d-print-none">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Filter Laporan</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET" class="form-inline">
                <div class="form-group mb-2 mr-3">
                    <label for="filter" class="mr-2">Periode:</label>
                    <select name="filter" id="filter" class="form-control">
                        <option value="">Semua Waktu</option>
                        <option value="hari_ini" {{ request('filter') == 'hari_ini' ? 'selected' : '' }}>Hari Ini</option>
                        <option value="minggu_ini" {{ request('filter') == 'minggu_ini' ? 'selected' : '' }}>Minggu Ini</option>
                        <option value="bulan_ini" {{ request('filter') == 'bulan_ini' ? 'selected' : '' }}>Bulan Ini</option>
                    </select>
                </div>
                <div class="form-group mb-2 mr-3">
                    <span class="mr-2">Atau Tanggal:</span>
                    <input type="date" name="start_date" class="form-control mr-2" value="{{ request('start_date') }}">
                    <span class="mr-2">sampai</span>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <button type="submit" class="btn btn-primary mb-2"><i class="fas fa-search"></i> Filter</button>
                <a href="{{ route('laporan.index') }}" class="btn btn-secondary mb-2 ml-2"><i class="fas fa-sync"></i> Reset</a>
            </form>
        </div>
    </div>

    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
            <h6 class="m-0 font-weight-bold text-primary">Data Rekam Jejak Seluruh Transaksi</h6>
            <button class="btn btn-sm btn-primary" onclick="window.print()"><i class="fas fa-print"></i> Cetak Laporan</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Plat Nomor</th>
                            <th>Kendaraan</th>
                            <th>Area Parkir</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Total Pembayaran</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $i => $t)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td class="font-weight-bold">{{ $t->plat_nomor }}</td>
                            <td>{{ $t->kendaraan->jenis_kendaraan ?? '-' }}</td>
                            <td>{{ $t->area->nama_area ?? '-' }}</td>
                            <td>{{ $t->jam_masuk }}</td>
                            <td>
                                @if($t->jam_keluar)
                                    <span class="text-success">{{ $t->jam_keluar }}</span>
                                @else
                                    <span class="badge badge-warning">Masih Parkir</span>
                                @endif
                            </td>
                            <td>
                                @if($t->total_bayar)
                                    <span class="font-weight-bold text-gray-800">Rp {{ number_format($t->total_bayar, 0, ',', '.') }}</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        @endforeach
                        @if($transaksis->isEmpty())
                        <tr><td colspan="7" class="text-center">Belum ada transaksi sama sekali</td></tr>
                        @endif
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="6" class="text-right">Grand Total:</th>
                            <th>Rp {{ number_format($grandTotal ?? 0, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    
    <style>
        @media print {
            .navbar, .sidebar, footer, .btn, form {
                display: none !important;
            }
            .card {
                border: none !important;
                box-shadow: none !important;
            }
        }
    </style>
@endsection
