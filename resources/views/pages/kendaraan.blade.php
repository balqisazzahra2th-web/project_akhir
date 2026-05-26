@extends('layouts.app')

@section('title', 'Kendaraan')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Manajemen Kendaraan</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Jenis Kendaraan</h6>
        </div>
        <div class="card-body">
            <!-- Form Tambah -->
            <form action="{{ route('kendaraan.store') }}" method="POST" class="mb-4">
                @csrf
                <div class="input-group">
                    <input type="text" name="jenis_kendaraan" class="form-control" placeholder="Beri nama jenis kendaraan (contoh: Motor, Mobil)" required>
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">Tambah</button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Jenis Kendaraan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($kendaraans as $i => $k)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $k->jenis_kendaraan }}</td>
                            <td>
                                <button class="btn btn-warning btn-sm" data-toggle="modal" data-target="#editModal{{$k->id}}">Edit</button>
                                <form action="{{ route('kendaraan.destroy', $k->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?');">Hapus</button>
                                </form>

                                <!-- Modal Edit Kendaraan -->
                                <div class="modal fade" id="editModal{{$k->id}}" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog" role="document">
                                        <div class="modal-content">
                                            <form action="{{ route('kendaraan.update', $k->id) }}" method="POST">
                                                @csrf
                                                @method('PUT')
                                                <div class="modal-header">
                                                    <h5 class="modal-title">Edit Kendaraan</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body text-left">
                                                    <div class="form-group">
                                                        <label>Jenis Kendaraan</label>
                                                        <input type="text" name="jenis_kendaraan" class="form-control" value="{{ $k->jenis_kendaraan }}" required>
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
                        @if($kendaraans->isEmpty())
                        <tr><td colspan="3" class="text-center">Belum ada data</td></tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
