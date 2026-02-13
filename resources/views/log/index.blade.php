@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h4>Log Keluar Masuk Karyawan</h4>
        <a href="{{ route('log.create') }}" class="btn btn-warning">Tambah Log</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('log.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="{{ request('tanggal') }}">
                    </div>

                    <div class="col-md-3">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option value="">-- Semua --</option>
                            <option value="Masuk" {{ request('status') == 'Masuk' ? 'selected' : '' }}>Masuk</option>
                            <option value="Keluar" {{ request('status') == 'Keluar' ? 'selected' : '' }}>Keluar</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label>Karyawan</label>
                        <select name="karyawan_id" class="form-control">
                            <option value="">-- Semua --</option>
                            @foreach($karyawan as $k)
                                <option value="{{ $k->id }}" {{ request('karyawan_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_karyawan }} ({{ $k->nik }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-primary w-100">Filter</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>NIK</th>
                <th>Tanggal</th>
                <th>Jam</th>
                <th>Status</th>
                <th>Dicatat Oleh</th>
                <th>Keterangan</th>
                <th width="180">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($log as $l)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $l->karyawan ? $l->karyawan->nama_karyawan : '-' }}</td>
                <td>{{ $l->karyawan ? $l->karyawan->nik : '-' }}</td>
                <td>{{ $l->tanggal }}</td>
                <td>{{ $l->jam }}</td>
                <td>
                    @if($l->status == 'Masuk')
                        <span class="badge badge-success">Masuk</span>
                    @else
                        <span class="badge badge-danger">Keluar</span>
                    @endif
                </td>
                <td>{{ $l->user ? $l->user->name : '-' }}</td>
                <td>{{ $l->keterangan }}</td>
                <td>
                    <a href="{{ route('log.edit', $l->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <a href="{{ route('log.show', $l->id) }}" class="btn btn-info btn-sm">Detail</a>

                    <form action="{{ route('log.destroy', $l->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus log?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="9" class="text-center">Belum ada log</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection