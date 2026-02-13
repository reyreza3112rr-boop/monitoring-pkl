@extends('layouts.app')

@section('content')
<div class="container">
    <h4>Edit Departemen</h4>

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

            <form action="{{ route('departemen.update', $departemen->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label>Nama Departemen</label>
                    <input type="text" name="nama_departemen" class="form-control" required
                        value="{{ old('nama_departemen', $departemen->nama_departemen) }}">
                </div>

                <button class="btn btn-primary">Update</button>
                <a href="{{ route('departemen.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>
@endsection