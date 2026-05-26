@extends('layouts.app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">Log Aktivitas Sistem</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Rekaman Aktivitas Pengguna</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Waktu (WIB)</th>
                            <th>User (Aktor)</th>
                            <th>Aksi</th>
                            <th>Keterangan Detail</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                            <td>{{ optional($log->user)->name ?? 'User Terhapus' }} <br><small class="text-muted">({{ optional($log->user)->role }})</small></td>
                            <td><span class="badge badge-secondary">{{ $log->aksi }}</span></td>
                            <td>{{ $log->keterangan }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
