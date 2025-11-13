@extends('layout.app')
@section('judulpage', 'Daftar Produk')
@section('konten')

<div class="container py-5">
    <h2 class="mb-4 text-center">DAFTAR PRODUK</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table-custom align-middle">
                    <thead>
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nama Produk</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $index => $item)
                        <tr>
                            <td class="text-center">{{ $index + 1 }}</td>
                            <td class="text-center">{{ $item['nama'] }}</td>
                            <td class="text-center">Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                            <td class="text-center">{{ $item['stok'] }}</td>
                            <td class="text-center">
                                <a href="{{ route('detailproduk', ['id' => $index]) }}"
                                    class="btn btn-sm btn-warning text-white">Detail</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@endsection