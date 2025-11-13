<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judulpage')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    /* === STYLE TABEL ORANGE LEMBUT === */
    .table-custom {
        width: 100%;
        border-collapse: collapse;
        border-radius: 8px;
        overflow: hidden;
    }

    /* Header */
    .table-custom thead {
        background-color: #ff8c42;
        /* orange lembut */
        color: white;
    }

    .table-custom th {
        padding: 12px 16px;
        font-size: 15px;
        font-weight: 600;
        text-align: center;
    }

    /* Isi */
    .table-custom td {
        padding: 10px 14px;
        font-size: 15px;
        vertical-align: middle;
        border-bottom: 1px solid #f5d7b5;
    }

    /* Warna baris selang-seling */
    .table-custom tbody tr:nth-child(odd) {
        background-color: #fff3e0;
        /* krem muda */
    }

    .table-custom tbody tr:nth-child(even) {
        background-color: #ffe0b2;
        /* orange muda */
    }

    /* Hover */
    .table-custom tbody tr:hover {
        background-color: #ffd180;
        /* sedikit lebih cerah */
    }

    /* Biar teks angka tetap rapi tengah */
    .table-custom td.text-center {
        text-align: center;
    }

    /* === NAVBAR ORANGE LEMBUT === */
    .navbar {
        background: linear-gradient(90deg, #ff9f45, #ff6f3c);
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        border-radius: 8px;
        margin-top: 20px;
        transition: all 0.3s ease;
    }

    /* Brand */
    .navbar-brand {
        color: #fff !important;
        font-weight: 700;
        font-size: 20px;
        letter-spacing: 0.5px;
    }

    /* Link */
    .navbar-nav .nav-link {
        color: #fff !important;
        margin-right: 15px;
        font-weight: 500;
        position: relative;
        transition: color 0.3s ease;
    }

    /* Efek hover: underline animasi */
    .navbar-nav .nav-link::after {
        content: "";
        position: absolute;
        bottom: 0;
        left: 50%;
        width: 0;
        height: 2px;
        background-color: #fff;
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }

    .navbar-nav .nav-link:hover::after {
        width: 50%;
    }

    /* Link aktif */
    .navbar-nav .nav-link.active {
        color: #fff;
        font-weight: 600;
    }

    /* Saat hover link */
    .navbar-nav .nav-link:hover {
        color: #ffe5b4 !important;
    }

    /* Responsif tombol toggle */
    .navbar-toggler {
        border: none;
        background-color: rgba(255, 255, 255, 0.3);
        border-radius: 5px;
    }

    .navbar-toggler-icon {
        filter: brightness(0) invert(1);
    }

    /* === CARD DETAIL STYLE (TEMA ORANGE LEMBUT) === */
    .konten h3 {
        text-align: center;
        font-weight: 700;
        color: #ff6f3c;
        margin-bottom: 25px;
    }

    /* Card utama */
    .card {
        background: linear-gradient(135deg, #fffaf5, #ffe8d6);
        border: none;
        border-radius: 15px;
        box-shadow: 0 4px 10px rgba(255, 111, 60, 0.15);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        margin: 0 auto;
    }

    /* Efek hover ringan */
    .card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 14px rgba(255, 111, 60, 0.25);
    }

    /* Judul dan subjudul */
    .card-title {
        color: #ff6f3c;
        font-weight: 700;
        font-size: 20px;
    }

    .card-subtitle {
        color: #5f6368;
        font-size: 15px;
    }

    /* Link di dalam card */
    .card-link {
        color: #ff6f3c;
        font-weight: 500;
        text-decoration: none;
        transition: 0.2s;
    }

    .card-link:hover {
        color: #e85d2d;
        text-decoration: underline;
    }

    /* Responsif */
    @media (max-width: 576px) {
        .card {
            width: 100% !important;
        }
    }

    /* === BACKGROUND UTAMA (TEMA ORANGE LEMBUT) === */
    body {
        background: linear-gradient(135deg, #fff4e6 0%, #ffe5cc 50%, #ffd8b1 100%);
        min-height: 100vh;
        font-family: 'Poppins', sans-serif;
        color: #333;
    }

    /* Buat konten kelihatan lebih rapi dan tidak terlalu mepet */
    .container {
        background-color: rgba(255, 255, 255, 0.75);
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 8px 18px rgba(0, 0, 0, 0.05);
        margin-top: 40px;
    }

    /* Warna judul halaman agar nyatu dengan tema */
    h2,
    h3 {
        color: #ff6f3c;
        font-weight: 700;
    }

    /* Navbar agar kontras tapi masih senada */
    .navbar {
        background: linear-gradient(90deg, #ff944d, #ff7a33);
        box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
    }

    .navbar .nav-link,
    .navbar .navbar-brand {
        color: white !important;
        font-weight: 500;
    }

    .navbar .nav-link:hover {
        color: #ffe7cc !important;
    }

    /* === GLOBAL BACKGROUND UNTUK SEMUA HALAMAN === */
    body {
        background: url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1950&q=80') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Poppins', sans-serif;
    }

    /* Overlay lembut biar teks tetap terbaca tapi gambar tetap jelas */
    body::before {
        content: "";
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        /* opacity dikurangi biar ga pudar */
        background: rgba(255, 245, 235, 0.65);
        z-index: -1;
    }
    </style>


</head>

<body>
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="./">LaravelApp</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                    aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item">
                            <a class="nav-link active" aria-current="page" href="./">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('listteman') }}">Staff</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('listproduk') }}">Produk</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="./about">About</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </div>
    @yield('konten')


</body>

</html>