@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Log Keluar Masuk</h4>

    <div class="card mt-3">
        <div class="card-body">

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('log.update', $log->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Karyawan</label>
                    <select name="karyawan_id" class="form-control" required>
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($karyawan as $k)
                            <option value="{{ $k->id }}"
                                {{ $log->karyawan_id == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_karyawan }} ({{ $k->nik }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required
                        value="{{ old('tanggal', $log->tanggal) }}">
                </div>

                <div class="form-group">
                    <label>Jam</label>
                    <input type="time" name="jam" class="form-control" required
                        value="{{ old('jam', $log->jam) }}">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Masuk" {{ $log->status == 'Masuk' ? 'selected' : '' }}>Masuk</option>
                        <option value="Keluar" {{ $log->status == 'Keluar' ? 'selected' : '' }}>Keluar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Keterangan (Opsional)</label>
                    <input type="text" name="keterangan" class="form-control"
                        value="{{ old('keterangan', $log->keterangan) }}">
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('log.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection