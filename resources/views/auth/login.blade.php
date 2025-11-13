@extends('layout.app')
@section('judulpage', 'Login Page')

@section('konten')
<div class="login-container d-flex justify-content-center align-items-center min-vh-100">

    <div class="login-card p-5 text-center">
        <h2 class="mb-3 text-orange fw-bold">Login ke MyLaravelApp</h2>
        <p class="text-muted mb-4">Masukkan email dan password untuk melanjutkan</p>

        @if($errors->has('loginError'))
        <div class="alert alert-danger">{{ $errors->first('loginError') }}</div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf
            <div class="form-group mb-3 text-start">
                <label for="email" class="fw-semibold text-orange">Email</label>
                <input type="email" name="email" id="email" class="form-control form-control-lg"
                    placeholder="Masukkan email" required>
            </div>

            <div class="form-group mb-4 text-start">
                <label for="password" class="fw-semibold text-orange">Password</label>
                <input type="password" name="password" id="password" class="form-control form-control-lg"
                    placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-orange w-100 py-2">Login</button>
        </form>

        <p class="mt-4 mb-0 text-muted">Gunakan akun demo:
            <br><strong>admin@gmail.com</strong> / <strong>admin123</strong>
        </p>
    </div>
</div>

<style>
/* === LOGIN PAGE STYLE === */
body {
    background: linear-gradient(135deg, #fff4e6 0%, #ffe5cc 50%, #ffd8b1 100%);
    font-family: 'Poppins', sans-serif;
}

.login-container {
    padding: 30px;
}

.login-card {
    background: rgba(255, 255, 255, 0.9);
    border-radius: 20px;
    box-shadow: 0 6px 18px rgba(255, 111, 60, 0.2);
    width: 400px;
}

.text-orange {
    color: #ff6f3c;
}

.btn-orange {
    background-color: #ff6f3c;
    color: white;
    font-weight: 600;
    border-radius: 8px;
    border: none;
    transition: 0.3s;
}

.btn-orange:hover {
    background-color: #e85d2d;
}
</style>
@endsection