@extends('layouts.app')

@section('title', 'Tarif')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Manajemen Tarif Parkir</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Atur Tarif Berdasarkan Kendaraan</h6>
        </div>
        <div class="card-body">
            <!-- Form Tambah -->
            <form action="{{ route('tarif.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="row">
                    <div class="col-md-5">
                        <select name="kendaraan_id" class="form-control" required>
                            <option value="">Pilih Kendaraan...</option>
                            @foreach($kendaraans as $k)
                                <option value="{{ $k->id }}">{{ $k->jenis_kendaraan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-5">
                        <input type="number" name="harga" class="form-control" placeholder="Harga/Flat Tarif (contoh: 5000)" required>
                    </div>
                    <div class="col-md-2">
                        <button class="btn btn-primary w-100" type="submit">Simpan Tarif</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Kendaraan</th>
                            <th>Harga Tarif Server</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($tarifs as $i => $t)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $t->kendaraan->jenis_kendaraan ?? 'Tidak diketahui' }}</td>
                            <td>Rp {{ number_format($t->harga, 0, ',', '.') }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{$t->id}}">Edit</button>
                                <form action="{{ route('tarif.destroy', $t->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus tarif ini?');">Hapus</button>
                                </form>

                                <!-- Modal Edit Tarif -->
                                <div class="modal fade" id="editModal{{$t->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <form action="{{ route('tarif.update', $t->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Tarif</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-left">
                                                    <div class="form-group">
                                                        <label>Kendaraan</label>
                                                        <select name="kendaraan_id" class="form-control" required>
                                                            @foreach($kendaraans as $k)
                                                                <option value="{{ $k->id }}" {{ $t->kendaraan_id == $k->id ? 'selected' : '' }}>{{ $k->jenis_kendaraan }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label>Harga/Flat Tarif</label>
                                                        <input type="number" name="harga" class="form-control" value="{{ $t->harga }}" required>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @if($tarifs->isEmpty())
                        <tr><td colspan="4" class="text-center">Belum ada data tarif yang diatur</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
