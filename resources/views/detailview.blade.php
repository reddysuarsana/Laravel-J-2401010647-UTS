@extends('layout.app')
@section('judulpage','Data Detail page')
@section('konten')
<div class="container mt-4">

    <div class="konten text-center">
        <h3 class="mb-4 fw-bold" style="color:#ff6f3c;">DETAIL STAFF</h3>

        <div class="card mx-auto shadow-sm"
            style="width: 22rem; border: none; border-radius: 15px; overflow: hidden; background: linear-gradient(135deg, #fff8f2, #ffe5cc);">

            <!-- Foto Profil -->
            <div style="background-color: #ffb380;">
                <img src="https://images.unsplash.com/photo-1607746882042-944635dfe10e?auto=format&fit=crop&w=600&q=80"
                    alt="Foto Staff" class="img-fluid rounded-circle shadow-sm mx-auto d-block mt-3"
                    style="width: 130px; height: 130px; object-fit: cover; border: 4px solid white; background-color: white;">

            </div>

            <div class="card-body">
                <!-- Nama -->
                <h5 class="card-title fw-bold" style="color:#ff6f3c;">{{ $data["namatamu"] }}</h5>

                <!-- Alamat -->
                <h6 class="card-subtitle mb-2 text-muted">
                    {{ $data["alamat"] }}, {{ $data["kota"] }}
                </h6>

                <!-- Nomor WA -->
                <p class="card-text mt-2">
                    <strong>WhatsApp:</strong>
                    <a href="https://wa.me/{{ $data['wa'] }}" target="_blank"
                        style="color:#ff6f3c; text-decoration:none;">
                        {{ $data["wa"] }}
                    </a>
                </p>

                <!-- Tombol aksi -->
                <div class="d-flex justify-content-center gap-3 mt-3">
                    <a href="{{ route('listteman') }}" class="btn btn-sm text-white"
                        style="background-color:#ff7a33; border:none; border-radius:6px;">
                        Kembali
                    </a>
                    <a href="#" class="btn btn-sm btn-outline-warning" style="border-color:#ff944d; color:#ff7a33;">
                        Edit
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection