@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
<h1 class="h3 mb-4 text-gray-800">Manajemen Transaksi Parkir</h1>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<!-- FORM KENDARAAN MASUK -->
<div class="card shadow mb-4">

<div class="card-header py-3">
<h6 class="m-0 font-weight-bold text-primary">
Input Kendaraan Masuk
</h6>
</div>

<div class="card-body">

<form action="{{ route('transaksi.store') }}" method="POST">
@csrf

<!-- Plat Nomor -->
<div class="form-group">
<label>Plat Nomor</label>

<input type="text"
name="plat_nomor"
class="form-control"
placeholder="Contoh: BM 1234 XY"
required>

</div>

<!-- Jenis Kendaraan -->
<div class="form-group">

<label>Jenis Kendaraan</label>

<select name="tarif_id"
class="form-control"
required>

<option value="">
@if(count($tarifs) == 0)
-- BACA: DATA MASIH KOSONG, LOGIN ADMIN UNTUK TAMBAH DATA TARIF --
@else
-- Pilih Jenis Kendaraan --
@endif
</option>

@foreach($tarifs as $t)

<option value="{{ $t->id }}" data-jenis="{{ strtolower($t->kendaraan->jenis_kendaraan ?? '') }}">

{{ $t->kendaraan->jenis_kendaraan ?? '-' }}
(Rp {{ number_format($t->harga, 0, ',', '.') }})

</option>

@endforeach

</select>

</div>

<!-- Area Parkir -->
<div class="form-group">

<label>Area Parkir</label>

<select name="area_id"
class="form-control"
required>

<option value="">
@if(count($areas) == 0)
-- BACA: DATA AREA KOSONG, LOGIN ADMIN UNTUK TAMBAH AREA --
@else
-- Pilih Area Parkir --
@endif
</option>

@foreach($areas as $a)

<option value="{{ $a->id }}" data-nama="{{ strtolower($a->nama_area) }}">
{{ $a->nama_area }}
</option>

@endforeach

</select>

</div>

<button type="submit"
class="btn btn-primary">

Simpan Jam Masuk

</button>

</form>

</div>
</div>

<!-- TABEL KENDARAAN PARKIR -->
<div class="card shadow mb-4">

<div class="card-header py-3">

<h6 class="m-0 font-weight-bold text-primary">

Kendaraan Parkir

</h6>

</div>

<div class="card-body">

<div class="table-responsive">

<table class="table table-bordered">

<thead>

<tr>

<th>Plat Nomor</th>
<th>Kendaraan</th>
<th>Area</th>
<th>Jam Masuk</th>
<th>Jam Keluar</th>
<th>Total Bayar</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

@forelse($transaksis as $t)

<tr>

<td>{{ $t->plat_nomor }}</td>

<td>{{ $t->kendaraan->jenis_kendaraan ?? '-' }}</td>

<td>{{ $t->area->nama_area ?? '-' }}</td>

<td>{{ $t->jam_masuk }}</td>

<td>{{ $t->jam_keluar ?? '-' }}</td>

<td>

{{ $t->total_bayar 
? 'Rp '.number_format($t->total_bayar,0,',','.') 
: '-' }}

</td>

<td>

@if(!$t->jam_keluar)

<form action="{{ route('transaksi.keluar', $t->id) }}"
method="POST">

@csrf

<button type="submit"
class="btn btn-danger btn-sm">

Proses Keluar

</button>

</form>

@endif

</td>

</tr>

@empty

<tr>
<td colspan="5"
class="text-center">

Belum ada kendaraan parkir

</td>
</tr>

@endforelse

</tbody>

</table>

</div>

</div>

</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var tarifSelect = document.querySelector('select[name="tarif_id"]');
    var areaSelect = document.querySelector('select[name="area_id"]');

    if (tarifSelect && areaSelect) {
        tarifSelect.addEventListener('change', function() {
            var selectedOption = this.options[this.selectedIndex];
            var jenis = selectedOption.getAttribute('data-jenis');
            
            if (jenis) {
                // Heuristic matching based on vehicle type
                for (var i = 0; i < areaSelect.options.length; i++) {
                    var areaName = areaSelect.options[i].getAttribute('data-nama') || '';
                    if (!areaName) continue;

                    var isMotor = jenis.includes('motor') || jenis.includes('roda dua') || jenis.includes('roda 2');
                    var isMobil = jenis.includes('mobil') || jenis.includes('roda empat') || jenis.includes('roda 4');

                    if (isMotor && (areaName.includes('motor') || areaName.includes('roda dua') || areaName.includes('roda 2'))) {
                        areaSelect.selectedIndex = i;
                        break;
                    } else if (isMobil && (areaName.includes('mobil') || areaName.includes('roda empat') || areaName.includes('roda 4'))) {
                        areaSelect.selectedIndex = i;
                        break;
                    } else if (areaName.includes(jenis) || jenis.includes(areaName)) {
                        areaSelect.selectedIndex = i;
                        break;
                    }
                }
            }
        });
    }
});
</script>

@endsection