@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Detail Log Keluar Masuk</h4>

    <div class="card mt-3">
        <div class="card-body">

            <table class="table">
                <tr>
                    <th width="200">Nama Karyawan</th>
                    <td>{{ $log->karyawan ? $log->karyawan->nama_karyawan : '-' }}</td>
                </tr>
                <tr>
                    <th>NIK</th>
                    <td>{{ $log->karyawan ? $log->karyawan->nik : '-' }}</td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $log->tanggal }}</td>
                </tr>
                <tr>
                    <th>Jam</th>
                    <td>{{ $log->jam }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if($log->status == 'Masuk')
                            <span class="badge badge-success">Masuk</span>
                        @else
                            <span class="badge badge-danger">Keluar</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Dicatat Oleh</th>
                    <td>{{ $log->user ? $log->user->name : '-' }}</td>
                </tr>
                <tr>
                    <th>Keterangan</th>
                    <td>{{ $log->keterangan }}</td>
                </tr>
            </table>

            <a href="{{ route('log.index') }}" class="btn btn-secondary">Kembali</a>
            <a href="{{ route('log.edit', $log->id) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsection