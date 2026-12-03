<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin | KursusKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f2f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }
        .login-card {
            width: 950px;
            max-width: 95%;
            min-height: 580px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 40px #00000012;
        }
        .login-left {
            background: linear-gradient(145deg,#063f49,#087b82);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .login-left h1 {
            font-size: 38px;
            font-weight: bold;
            line-height: 1.3;
        }
        .login-right {
            padding: 55px 50px;
        }
        .form-control {
            padding: 14px;
            border-radius: 10px;
            margin-bottom: 20px;
        }
        .btn-login {
            background: #063f49;
            color: white;
            width: 100%;
            padding: 14px;
            border-radius: 10px;
        }
        .btn-login:hover {
            background: #087b82;
            color: white;
        }
        @media(max-width:700px) {
            .login-card {grid-template-columns:1fr;}
            .login-left {min-height:250px;}
            .login-right {padding:30px;}
        }
    </style>
</head>
<body>

<div class="login-card">

    <div class="login-left">
        <div>
            <h3>🎓 KursusKu</h3>
            <small>ADMIN PORTAL</small>
        </div>

        <div>
            <p>● Area administrasi</p>
            <h1>Kelola kursus dengan lebih mudah.</h1>
            <p>Satu ruang untuk mengelola data kursus,
                peserta, dan pendaftaran secara terpusat.</p>
        </div>

        <small>© 2026 KursusKu</small>
    </div>

    <div class="login-right">
        <a href="{{ route('home') }}" class="text-decoration-none text-dark">
            ← Kembali ke beranda
        </a>

        <p class="mt-5 text-uppercase fw-bold text-secondary">
            Portal Admin
        </p>

        <h2 class="fw-bold">Selamat datang kembali.</h2>
        <p class="text-secondary">
            Masuk dengan akun administrator untuk melanjutkan.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <label class="form-label fw-bold">Email admin</label>
            <input type="email" name="login"
                class="form-control"
                placeholder="admin@kursusku.test"
                value="{{ old('login') }}" required>

            <label class="form-label fw-bold">Password</label>
            <input type="password" name="password"
                class="form-control"
                placeholder="Masukkan password" required>

            <div class="form-check mb-3">
                <input type="checkbox" name="remember"
                    class="form-check-input" value="1">
                <label class="form-check-label">Ingat saya</label>
            </div>

            <button class="btn btn-login fw-bold">
                Masuk ke Dashboard →
            </button>
        </form>

        <p class="text-center mt-4 small text-secondary">
            Bukan administrator?
            <a href="{{ route('home') }}">Lihat katalog kursus</a>
        </p>
    </div>

</div>

</body>
</html>