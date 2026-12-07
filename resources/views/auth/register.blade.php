<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/img/logobluebird.png') }}" type="image/x-icon">
    <title>Daftar Akun - Bluebird Depok</title>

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
            max-width: 480px;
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

        input[type="text"], input[type="email"], input[type="password"], select {
            width: 100%;
            padding: 12px 14px 12px 40px;
            border: 1px solid #dbe3ef;
            border-radius: 11px;
            background: #f8fbff;
            font-size: 13.5px;
            outline: none;
            transition: all .2s ease;
        }

        input:focus, select:focus {
            background: #fff;
            border-color: #0875c9;
            box-shadow: 0 0 0 3px rgba(8, 117, 201, 0.12);
        }

        .btn-submit {
            width: 100%;
            padding: 13px;
            margin-top: 4px;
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
            display: flex;
            flex-direction: column;
            gap: 8px;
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

        .auth-links a.muted-link {
            color: #64748b;
        }

        .nip-group[hidden] {
            display: none;
        }

        .nip-hint {
            font-size: 11.5px;
            color: #64748b;
            margin: -10px 0 14px;
            line-height: 1.5;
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
            <span class="hero-badge"><i class="fa-solid fa-user-plus"></i> Daftar Akun</span>
        </div>

        <h2>Daftar Akun</h2>
        <p>Buat akun Pelamar atau Pengemudi Bluebird Depok</p>
    </div>

    <div class="auth-body">
        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <label for="name">Nama Lengkap</label>
            <div class="input-wrap">
                <i class="fa-solid fa-user"></i>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" autocomplete="name" required>
            </div>

            <label for="email">Email</label>
            <div class="input-wrap">
                <i class="fa-solid fa-envelope"></i>
                <input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="Masukkan email" autocomplete="username" required>
            </div>

            <label for="role">Daftar Sebagai</label>
            <div class="input-wrap">
                <i class="fa-solid fa-id-badge"></i>
                <select id="role" name="role" required>
                    <option value="user" @selected(old('role', 'user') === 'user')>Pelamar</option>
                    <option value="pengemudi" @selected(old('role') === 'pengemudi')>Pengemudi Bluebird</option>
                </select>
            </div>

            <div class="nip-group" id="nipGroup" @if(old('role', 'user') !== 'pengemudi') hidden @endif>
                <label for="nip">Nomor Induk Pengemudi (NIP) *</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-address-card"></i>
                    <input
                        id="nip"
                        type="text"
                        name="nip"
                        value="{{ old('nip') }}"
                        placeholder="Contoh: BB-DPK-0001"
                        @if(old('role', 'user') === 'pengemudi') required @endif
                    >
                </div>
                <p class="nip-hint">
                    NIP didapatkan otomatis di halaman <a href="{{ route('cek-status') }}" style="color:#0875c9;font-weight:600;text-decoration:none;">Cek Status</a> setelah pendaftaran Anda berstatus <strong>Diterima</strong>.
                </p>
            </div>

            <label for="password">Password</label>
            <div class="input-wrap">
                <i class="fa-solid fa-lock"></i>
                <input id="password" type="password" name="password" placeholder="Minimal 8 karakter" autocomplete="new-password" required>
            </div>

            <label for="password_confirmation">Konfirmasi Password</label>
            <div class="input-wrap">
                <i class="fa-solid fa-shield-halved"></i>
                <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Ulangi password" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn-submit">
                <i class="fa-solid fa-user-check"></i>
                Daftar Sekarang
            </button>
        </form>

        <div class="auth-links">
            <a href="{{ route('login') }}">Sudah punya akun? Masuk di sini</a>
            <a href="{{ route('home') }}" class="muted-link">← Kembali ke halaman utama</a>
        </div>
    </div>
</div>

<script>
    const roleSelect = document.getElementById('role');
    const nipGroup = document.getElementById('nipGroup');
    const nipInput = document.getElementById('nip');

    function syncNipField() {
        const isDriver = roleSelect.value === 'pengemudi';
        if (isDriver) {
            nipGroup.removeAttribute('hidden');
            nipInput.setAttribute('required', 'required');
        } else {
            nipGroup.setAttribute('hidden', '');
            nipInput.removeAttribute('required');
        }
    }

    roleSelect?.addEventListener('change', syncNipField);
    syncNipField();

    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            window.location.reload();
        }
    });
</script>
</body>
</html>
