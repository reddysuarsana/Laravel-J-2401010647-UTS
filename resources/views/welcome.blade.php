@extends('layout.app')
@section('judulpage','Welcome Page')
@section('konten')
<div class="container text-center mt-5">

    <div class="welcome-box p-5">
        <h1 class="welcome-title mb-3">WELCOME TO <span class="highlight">MyLaravelProject</span> </h1>
        <p class="welcome-subtitle mb-4">
            Aplikasi ini dibuat untuk menampilkan daftar staff dan produk dengan tampilan modern dan elegan.
            Jelajahi fitur-fitur yang sudah kami siapkan untuk kamu!
        </p>

        <div class="d-flex justify-content-center gap-3 mt-4">
            <a href="{{ route('listteman') }}" class="btn btn-orange">Lihat Daftar Staff</a>
            <a href="{{ route('listproduk') }}" class="btn btn-outline-orange">Lihat Daftar Produk</a>
        </div>
    </div>

</div>

<style>
/* === WELCOME PAGE STYLE === */
body {
    background-size: cover;
}

/* Overlay halus biar teks tetap jelas */
body::before {
    content: "";
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(255, 245, 235, 0.85);
    z-index: -1;
}

/* Box utama */
.welcome-box {
    background-color: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(255, 111, 60, 0.15);
    max-width: 700px;
    margin: 0 auto;
}

/* Judul besar */
.welcome-title {
    font-weight: 700;
    color: #ff6f3c;
}

.highlight {
    color: #ff8533;
}

/* Subjudul */
.welcome-subtitle {
    color: #5f6368;
    font-size: 17px;
    line-height: 1.6;
}

/* Tombol utama */
.btn-orange {
    background-color: #ff6f3c;
    color: white;
    font-weight: 600;
    padding: 10px 25px;
    border-radius: 8px;
    border: none;
    transition: 0.3s;
}

.btn-orange:hover {
    background-color: #e85d2d;
}

/* Tombol outline */
.btn-outline-orange {
    border: 2px solid #ff6f3c;
    color: #ff6f3c;
    font-weight: 600;
    padding: 10px 25px;
    border-radius: 8px;
    transition: 0.3s;
}

.btn-outline-orange:hover {
    background-color: #ff6f3c;
    color: white;
}
</style>
@endsection