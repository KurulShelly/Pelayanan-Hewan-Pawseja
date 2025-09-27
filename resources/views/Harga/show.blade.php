@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="text-center text-pastel">Detail Harga</h1>

    <div class="mb-3">
        <label for="kategori" class="form-label">Kategori</label>
        <input type="text" class="form-control" value="{{ $harga->kategori->nama }}" disabled>
    </div>
    <div class="mb-3">
        <label for="harga" class="form-label">Harga</label>
        <input type="number" class="form-control" value="{{ $harga->harga }}" disabled>
    </div>
    <a href="{{ route('harga.index') }}" class="btn btn-primary">Kembali</a>
</div>
@endsection
