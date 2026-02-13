@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Karyawan</h4>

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

            <form action="{{ route('karyawan.update', $karyawan->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Karyawan</label>
                    <input type="text" name="nama_karyawan" class="form-control" required
                        value="{{ old('nama_karyawan', $karyawan->nama_karyawan) }}">
                </div>

                <div class="form-group">
                    <label>NIK</label>
                    <input type="text" name="nik" class="form-control" required
                        value="{{ old('nik', $karyawan->nik) }}">
                </div>

                <div class="form-group">
                    <label>Jabatan</label>
                    <input type="text" name="jabatan" class="form-control" required
                        value="{{ old('jabatan', $karyawan->jabatan) }}">
                </div>

                <div class="form-group">
                    <label>Departemen</label>
                    <select name="departemen_id" class="form-control" required>
                        @foreach($departemen as $d)
                            <option value="{{ $d->id }}"
                                {{ $karyawan->departemen_id == $d->id ? 'selected' : '' }}>
                                {{ $d->nama_departemen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>No HP</label>
                    <input type="text" name="no_hp" class="form-control"
                        value="{{ old('no_hp', $karyawan->no_hp) }}">
                </div>

                <div class="form-group">
                    <label>Alamat</label>
                    <textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $karyawan->alamat) }}</textarea>
                </div>

                <div class="form-group">
                    <label>Status Karyawan</label>
                    <select name="status_karyawan" class="form-control" required>
                        <option value="Aktif" {{ $karyawan->status_karyawan == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                        <option value="Nonaktif" {{ $karyawan->status_karyawan == 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection