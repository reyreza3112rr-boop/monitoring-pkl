<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Monitoring Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<style>
    body {
        min-height: 100vh;
        background: linear-gradient(135deg, #0d6efd, #20c997);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
        font-family: Arial, sans-serif;
    }

    .auth-card {
        width: 100%;
        max-width: 980px;
        border-radius: 18px;
        overflow: hidden;
        box-shadow: 0px 15px 40px rgba(0,0,0,0.2);
        background: white;
    }

    .auth-left {
        padding: 50px 40px;
        color: white;
        background: linear-gradient(135deg, #0d6efd, #20c997);
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-height: 460px;
        position: relative;
    }

    .auth-left h1 {
        font-size: 32px;
        font-weight: 700;
        margin-bottom: 12px;
    }

    .auth-left p {
        opacity: 0.9;
        font-size: 15px;
        line-height: 1.6;
    }

    /* GAMBAR ANIME */
    .anime-img {
        width: 100%;
        max-width: 280px;
        margin-top: 25px;
        border-radius: 18px;
        box-shadow: 0px 10px 25px rgba(0,0,0,0.25);
        animation: floatAnime 3s ease-in-out infinite;
        object-fit: cover;
    }

    @keyframes floatAnime {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    .auth-right {
        padding: 45px 40px;
        display: flex;
        flex-direction: column;
        justify-content: center;
    }

    .auth-right h2 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .auth-right small {
        color: #6c757d;
    }

    .form-control {
        padding: 12px 14px;
        border-radius: 12px;
    }

    .btn-auth {
        padding: 12px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 16px;
    }

    .link-auth {
        text-decoration: none;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .auth-left {
            padding: 35px 25px;
            text-align: center;
            min-height: auto;
        }

        .anime-img {
            max-width: 200px;
            margin-left: auto;
            margin-right: auto;
        }

        .auth-right {
            padding: 35px 25px;
        }
    }
</style>

<body>

<div class="auth-card row g-0">

    <!-- KIRI -->
    <div class="col-md-5 auth-left">
        <h1>INDONETWORK</h1>
        <p>
           DAFTAR AKUN BARU BIAR BISA MONITORING 🔥
        </p>

        <!-- GAMBAR REGISTER -->
        <img class="anime-img"
             src="{{ asset('img/bahlil.jpg') }}"
             alt="Bahlil Register">
    </div>

    <!-- KANAN -->
    <div class="col-md-7 auth-right">

        <h2>Register</h2>
        <small>Isi data kamu untuk membuat akun baru.</small>

        @if(session('success'))
            <div class="alert alert-success mt-3">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger mt-3">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger mt-3">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST" class="mt-4">
            @csrf

            <!-- NAME -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name') }}" placeholder="Masukkan nama kamu" required>
            </div>

            <!-- EMAIL -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ old('email') }}" placeholder="contoh@gmail.com" required>
            </div>

            <!-- PASSWORD -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" name="password" class="form-control"
                       placeholder="Masukkan password" required>
            </div>

            <!-- PASSWORD CONFIRM -->
            <div class="mb-3">
                <label class="form-label fw-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control"
                       placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-success w-100 btn-auth mt-2">
                Register
            </button>

            <div class="text-center mt-4">
                <span class="text-muted">Sudah punya akun?</span>
                <a href="{{ route('login') }}" class="link-auth">Login</a>
            </div>

        </form>
    </div>

</div>

</body>
</html>