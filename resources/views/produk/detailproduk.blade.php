@extends('layout.app')
@section('judulpage', 'Detail Produk')
@section('konten')

<div class="container mt-5">
    <h3 class="text-center mb-4">DETAIL PRODUK</h3>

    <div class="card mx-auto shadow-sm" style="max-width: 720px; border-radius: 16px; overflow: hidden;">
        <div class="row g-0">
            <div class="col-md-6">
                <img src="{{ $data['gambar'] ?? 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80' }}"
                    alt="{{ $data['nama'] }}" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div class="col-md-6">
                <div class="card-body">
                    <h4 class="card-title text-orange fw-bold">{{ $data['nama'] }}</h4>
                    <p class="card-text mt-2">Harga: <strong>Rp
                            {{ number_format($data['harga'], 0, ',', '.') }}</strong></p>

                    <p class="card-text">Stok Tersedia: <span class="fw-bold">{{ $data['stok'] }}</span> unit</p>

                    <p class="card-text">
                        <!-- contoh status stok -->
                        @if($data['stok'] > 50)
                        <span class="badge bg-success">Stok Aman</span>
                        @elseif($data['stok'] > 10)
                        <span class="badge bg-warning text-dark">Stok Menipis</span>
                        @else
                        <span class="badge bg-danger">Hampir Habis</span>
                        @endif
                    </p>

                    <div class="mt-4 d-flex gap-2">
                        <a href="{{ route('listproduk') }}" class="btn btn-outline-orange">Kembali</a>
                        <button class="btn btn-orange" disabled>Tambah ke Keranjang</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.text-orange {
    color: #ff6f3c;
}

.btn-orange {
    background-color: #ff6f3c;
    color: white;
    border-radius: 8px;
    border: none;
    padding: 8px 16px;
}

.btn-orange:hover {
    background-color: #e85d2d;
}

.btn-outline-orange {
    border: 2px solid #ff6f3c;
    color: #ff6f3c;
    padding: 8px 16px;
    border-radius: 8px;
}

.btn-outline-orange:hover {
    background-color: #ff6f3c;
    color: #fff;
}
</style>

@endsection