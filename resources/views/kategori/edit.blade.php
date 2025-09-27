@extends('app')

@section('title', 'Edit Kategori')

@section('content')
    <div class="container">
        <h1>Edit Kategori</h1>

        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="nama">Nama Kategori</label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ $kategori->nama }}" required>
            </div>
            <div class="form-group">
                <label for="gambar">Gambar</label>
                <input type="file" name="gambar" id="gambar" class="form-control">
                @if ($kategori->gambar)
                    <img src="{{ asset('storage/' . $kategori->gambar) }}" alt="Gambar Kategori" width="100" class="mt-2">
                @else
                    <p>Tidak ada gambar yang diunggah.</p>
                @endif
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
        </form>
    </div>
@endsection
