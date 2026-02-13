@extends('layouts.app')

@section('content')
<div class="container">

    <h4 class="mb-4">Dashboard Monitoring Karyawan</h4>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card text-white bg-primary">
                <div class="card-body">
                    <h6>Total Karyawan</h6>
                    <h3>{{ $totalKaryawan }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card text-white bg-dark">
                <div class="card-body">
                    <h6>Total Departemen</h6>
                    <h3>{{ $totalDepartemen }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="card text-white bg-info">
                <div class="card-body">
                    <h6>Log Hari Ini</h6>
                    <h3>{{ $totalLogHariIni }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="card text-white bg-success">
                <div class="card-body">
                    <h6>Masuk Hari Ini</h6>
                    <h3>{{ $totalMasukHariIni }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-2 mb-3">
            <div class="card text-white bg-danger">
                <div class="card-body">
                    <h6>Keluar Hari Ini</h6>
                    <h3>{{ $totalKeluarHariIni }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header">
            <b>10 Log Terbaru</b>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Karyawan</th>
                        <th>NIK</th>
                        <th>Tanggal</th>
                        <th>Jam</th>
                        <th>Status</th>
                        <th>Dicatat Oleh</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logTerbaru as $l)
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
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Belum ada log</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection