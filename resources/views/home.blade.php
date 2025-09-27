<!-- resources/views/home.blade.php -->
@extends('app') <!-- Menggunakan layout 'app.blade.php' -->

@section('content')
    <div class="row">
        <!-- Sidebar untuk kategori -->
        <div class="col-md-3">
            <h5 class="mb-4">Kategori Produk</h5>
            <ul class="list-group">
                @foreach ($kategori as $kategoriItem)
                    <li class="list-group-item">
                        <a href="{{ route('kategori.show', $kategoriItem->id) }}" class="text-decoration-none">
                            <!-- Menampilkan gambar kategori -->
                            <img src="{{ asset('storage/' . $kategoriItem->gambar) }}" alt="{{ $kategoriItem->nama }}" class="img-fluid" style="max-height: 50px; object-fit: cover;">
                            {{ $kategoriItem->nama }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <!-- Bagian Produk -->
        <div class="col-md-9">
            <div class="row">
                @foreach ($harga as $hargaItem)
                    <div class="col-md-4 mb-4">
                        <div class="card product-card">
                            <!-- Menampilkan gambar produk -->
                            <img src="{{ asset('storage/' . $hargaItem->kategori->gambar) }}" class="card-img-top product-img" alt="{{ $hargaItem->kategori->nama }}" style="height: 250px; object-fit: cover;">
                            <div class="card-body">
                                <h5 class="card-title">{{ $hargaItem->nama }}</h5>
                                <p class="card-text">Harga: Rp{{ number_format($hargaItem->harga, 0, ',', '.') }}</p>
                                <a href="{{ route('produk.show', $hargaItem->id) }}" class="btn btn-primary btn-sm">Beli Sekarang</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
