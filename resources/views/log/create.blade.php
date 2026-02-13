@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Tambah Log Keluar Masuk</h4>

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

            <form action="{{ route('log.store') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label>Karyawan</label>
                    <select name="karyawan_id" class="form-control" required>
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($karyawan as $k)
                            <option value="{{ $k->id }}">
                                {{ $k->nama_karyawan }} ({{ $k->nik }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Tanggal</label>
                    <input type="date" name="tanggal" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>

                <div class="form-group">
                    <label>Jam</label>
                    <input type="time" name="jam" class="form-control" required value="{{ date('H:i') }}">
                </div>

                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Masuk">Masuk</option>
                        <option value="Keluar">Keluar</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Keterangan (Opsional)</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Izin keluar sebentar">
                </div>

                <button class="btn btn-warning">Simpan</button>
                <a href="{{ route('log.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection