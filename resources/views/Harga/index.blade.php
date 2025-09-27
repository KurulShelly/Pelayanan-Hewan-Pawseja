@extends('app')

@section('content')
<div class="container mt-5">
    <h1 class="text-center text-pastel">Daftar Harga</h1>
    <a href="{{ route('harga.create') }}" class="btn btn-success mb-3">Tambah Harga</a>

    <table class="table table-striped table-hover">
        <thead class="bg-pastel-light">
            <tr>
                <th>ID</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($harga as $h)
                <tr>
                    <td>{{ $h->id }}</td>
                    <td>{{ $h->kategori->nama }}</td>
                    <td>{{ $h->harga }}</td>
                    <td>
                        <a href="{{ route('harga.show', $h->id) }}" class="btn btn-info">Lihat</a>
                        <a href="{{ route('harga.edit', $h->id) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('harga.destroy', $h->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
