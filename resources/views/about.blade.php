@extends('layout.app')
@section('judulpage','About Page')
@section('konten')
<div class="container mt-5">

    <div class="about-box p-5 text-center">
        <h1 class="about-title mb-3">About <span class="highlight">MyLaravelProject</span></h1>
        <p class="about-desc mb-4">
            Project ini adalah aplikasi sederhana yang dirancang untuk menampilkan data secara efisien dan menarik.
            Dibangun menggunakan framework Laravel dan Bootstrap, aplikasi ini mengedepankan keindahan visual dan
            kemudahan penggunaan.
        </p>

        <hr class="divider my-4">

        <h3 class="section-title mb-3">Visi & Misi</h3>
        <div class="row justify-content-center">
            <div class="col-md-5 mb-3">
                <div class="vision-box p-3">
                    <h5 class="fw-bold text-orange mb-2">Visi</h5>
                    <p>Menjadi aplikasi berbasis web yang modern, interaktif, dan mudah diakses untuk semua pengguna.
                    </p>
                </div>
            </div>
            <div class="col-md-5 mb-3">
                <div class="mission-box p-3">
                    <h5 class="fw-bold text-orange mb-2">Misi</h5>
                    <ul class="list-unstyled">
                        <li>✅ Menyajikan data dengan tampilan menarik.</li>
                        <li>✅ Mengutamakan pengalaman pengguna yang nyaman.</li>
                        <li>✅ Mengembangkan sistem berbasis Laravel yang efisien.</li>
                    </ul>
                </div>
            </div>
        </div>

        <hr class="divider my-4">

        <h3 class="section-title mb-3">Developer Team</h3>
        <div class="d-flex flex-wrap justify-content-center gap-4">
            <div class="team-card p-3">
                <img src="https://i.pravatar.cc/100?img=12" alt="Team Member" class="rounded-circle mb-2">
                <h6 class="fw-bold mb-0">Reddy Suarsana</h6>
                <small class="text-muted">Developer</small>
            </div>
        </div>
    </div>

</div>

<style>
/* === ABOUT PAGE STYLE === */
body {
    background: linear-gradient(135deg, #fff4e6 0%, #ffe5cc 50%, #ffd8b1 100%);
    font-family: 'Poppins', sans-serif;
}

/* Box utama */
.about-box {
    background-color: rgba(255, 255, 255, 0.85);
    border-radius: 18px;
    box-shadow: 0 6px 18px rgba(255, 111, 60, 0.15);
    max-width: 900px;
    margin: 0 auto;
}

/* Judul dan teks */
.about-title {
    font-weight: 700;
    color: #ff6f3c;
}

.highlight {
    color: #ff8533;
}

.about-desc {
    color: #5f6368;
    font-size: 16px;
}

/* Divider */
.divider {
    border-top: 2px solid #ffc299;
    width: 80%;
    margin: 30px auto;
}

/* Subsection */
.section-title {
    color: #ff6f3c;
    font-weight: 600;
}

/* Visi & Misi box */
.vision-box,
.mission-box {
    background-color: #fff3e0;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(255, 111, 60, 0.1);
}

.text-orange {
    color: #ff6f3c;
}

/* Team section */
.team-card {
    background-color: #ffe0b2;
    border-radius: 12px;
    width: 150px;
    box-shadow: 0 2px 6px rgba(255, 111, 60, 0.15);
    transition: 0.3s;
}

.team-card:hover {
    background-color: #ffd180;
    transform: translateY(-3px);
}
</style>
@endsection