@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="text-center text-pastel">Detail Kategori</h1>

    <div class="mb-3">
        <label for="nama" class="form-label">Nama Kategori</label>
        <input type="text" class="form-control" id="nama" value="{{ $kategori->nama }}" disabled>
    </div>
    <a href="{{ route('kategori.index') }}" class="btn btn-primary">Kembali</a>
</div>
@endsection
