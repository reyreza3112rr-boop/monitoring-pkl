@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h4>Data Departemen</h4>
        <a href="{{ route('departemen.create') }}" class="btn btn-primary">Tambah</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th width="80">No</th>
                <th>Nama Departemen</th>
                <th width="200">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($departemen as $d)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $d->nama_departemen }}</td>
                <td>
                    <a href="{{ route('departemen.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('departemen.destroy', $d->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="3" class="text-center">Data belum ada</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection