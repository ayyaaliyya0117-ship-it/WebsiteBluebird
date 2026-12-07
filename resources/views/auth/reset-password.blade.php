<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/img/logobluebird.png') }}" type="image/x-icon">
    <title>Buat Password Baru - Bluebird Depok</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
            background: linear-gradient(135deg, #eef3fb 0%, #f8fafd 55%, #e5eefb 100%);
            color: #1e293b;
        }

        .auth-card {
            width: 100%;
            max-width: 460px;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(9, 44, 92, 0.12);
            border: 1px solid #e6edf7;
        }

        .auth-hero {
            background: linear-gradient(135deg, #092c5c 0%, #0f4488 60%, #0875c9 100%);
            padding: 26px 28px;
            color: #fff;
        }

        .hero-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 18px;
        }

        .brand-mini {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-mini img {
            height: 34px;
            width: auto;
            object-fit: contain;
        }

        .brand-mini span {
            font-size: 13px;
            font-weight: 600;
            color: #dce8f8;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            background: rgba(255, 255, 255, 0.16);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
        }

        .auth-hero h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .auth-hero p {
            font-size: 13px;
            color: #cfe0f5;
        }

        .auth-body {
            padding: 26px 28px 28px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            color: #334155;
            font-size: 13px;
            font-weight: 600;
        }

        .input-wrap {
            position: relative;
            margin-bottom: 16px;
        }

        .input-wrap i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 14px;
        }

        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1px solid #dbe3ef;
            border-radius: 11px;
            background: #f8fbff;
            font-size: 13.5px;
            outline: none;
            transition: all .2s ease;
        }

        input[readonly] {
            background: #eef2f7;
            color: #475569;
        }

        input:focus {
            background: #fff;
            border-color: #0875c9;
            box-shadow: 0 0 0 3px rgba(8, 117, 201, 0.12);
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #092c5c 0%, #0d458a 100%);
            color: #fff;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all .2s ease;
        }

        .btn-submit:hover {
            background: linear-gradient(135deg, #0b3773 0%, #0875c9 100%);
            box-shadow: 0 10px 24px rgba(9, 44, 92, 0.22);
        }

        .error {
            background: #ffe8e8;
            border: 1px solid #fecaca;
            color: #b42318;
            padding: 11px 13px;
            border-radius: 11px;
            font-size: 12.5px;
            margin-bottom: 16px;
        }

        .auth-links {
            margin-top: 18px;
            padding-top: 16px;
            border-top: 1px solid #eef2f7;
            text-align: center;
        }

        .auth-links a {
            color: #092c5c;
            font-size: 13px;
            font-weight: 500;
            text-decoration: none;
        }

        .auth-links a:hover {
            color: #0875c9;
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .auth-hero, .auth-body { padding: 22px 20px; }
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="auth-hero">
        <div class="hero-top">
            <div class="brand-mini">
                <img src="{{ asset('assets/img/logobluebird.png') }}" alt="Logo Bluebird">
                <span>Bluebird Pool Depok</span>
            </div>
            <span class="hero-badge"><i class="fa-solid fa-lock"></i> Password Baru</span>
        </div>

        <h2>Buat Password Baru</h2>
        <p>Masukkan password baru minimal 8 karakter untuk akun Anda</p>
    </div>

    <div class="auth-body">
        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('password.update') }}" method="POST">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <label for="email">Email</label>
            <div class="input-wrap">
                <i class="fa-solid fa-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" readonly required>
            </div>

            <label for="password">Password Baru</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock"></i>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
            </div>

            <label for="password_confirmation">Konfirmasi Password Baru</label>
            <div class="input-wrap">
                <i class="fa-solid fa-shield-halved"></i>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-check"></i>
                Simpan Password Baru
            </button>
        </form>

        <div class="auth-links">
            <a href="{{ route('login') }}">← Kembali ke halaman Login</a>
        </div>
    </div>
</div>

<script>
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
</body>
</html>
