@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Detail Karyawan</h4>

    <div class="card mt-3">
        <div class="card-body">

            <table class="table">
                <tr>
                    <th width="200">Nama</th>
                    <td>{{ $karyawan->nama_karyawan }}</td>
                </tr>
                <tr>
                    <th>NIK</th>
                    <td>{{ $karyawan->nik }}</td>
                </tr>
                <tr>
                    <th>Jabatan</th>
                    <td>{{ $karyawan->jabatan }}</td>
                </tr>
                <tr>
                    <th>Departemen</th>
                    <td>{{ $karyawan->departemen ? $karyawan->departemen->nama_departemen : '-' }}</td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td>{{ $karyawan->no_hp }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $karyawan->alamat }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>{{ $karyawan->status_karyawan }}</td>
                </tr>
            </table>

            <a href="{{ route('karyawan.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection