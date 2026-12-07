<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/img/logobluebird.png') }}" type="image/x-icon">
    <title>Formulir Pendaftaran Pengemudi - Bluebird Depok</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            min-height: 100vh;
            padding: 28px 16px;
            background: linear-gradient(135deg, #eef3fb 0%, #f8fafd 55%, #e5eefb 100%);
            color: #1e293b;
        }

        .form-card {
            max-width: 660px;
            margin: auto;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(9, 44, 92, 0.12);
            border: 1px solid #e6edf7;
        }

        .form-hero {
            background: linear-gradient(135deg, #092c5c 0%, #0f4488 60%, #0875c9 100%);
            padding: 26px 30px;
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

        .form-hero h2 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .form-hero p {
            font-size: 13px;
            color: #cfe0f5;
        }

        .form-body {
            padding: 26px 30px 28px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }

        label {
            display: block;
            font-weight: 600;
            font-size: 13px;
            color: #334155;
            margin-bottom: 6px;
        }

        input, textarea {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid #dbe3ef;
            border-radius: 11px;
            background: #f8fbff;
            outline: none;
            margin-bottom: 16px;
            font-size: 13.5px;
            transition: all .2s ease;
        }

        input:focus, textarea:focus {
            background: #fff;
            border-color: #0875c9;
            box-shadow: 0 0 0 3px rgba(8, 117, 201, 0.12);
        }

        textarea {
            resize: vertical;
            min-height: 85px;
        }

        .hint {
            color: #64748b;
            font-size: 11.5px;
            margin-top: -11px;
            margin-bottom: 16px;
        }

        .error {
            background: #ffe8e8;
            border: 1px solid #fecaca;
            color: #b42318;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 18px;
            font-size: 12.5px;
        }

        .button {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #092c5c 0%, #0d458a 100%);
            color: white;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: all .2s ease;
        }

        .button:hover {
            background: linear-gradient(135deg, #0b3773 0%, #0875c9 100%);
            box-shadow: 0 10px 24px rgba(9, 44, 92, 0.22);
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            padding-top: 16px;
            border-top: 1px solid #eef2f7;
            text-decoration: none;
            color: #64748b;
            font-size: 13px;
            font-weight: 500;
        }

        .back:hover {
            color: #092c5c;
        }

        .success-box {
            background: #e8f7ee;
            border: 1px solid #b7e4c7;
            color: #166534;
            padding: 22px;
            border-radius: 14px;
            text-align: center;
        }

        .success-box h3 {
            margin-bottom: 8px;
        }

        .success-box p {
            font-size: 13px;
            line-height: 1.6;
            margin-bottom: 14px;
        }

        .wa-button {
            display: block;
            padding: 13px;
            border-radius: 11px;
            background: #25D366;
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 12px;
        }

        .wa-button:hover {
            background: #20ba56;
        }

        .link-secondary {
            display: block;
            color: #092c5c;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            margin-top: 6px;
        }

        @media (max-width: 560px) {
            .form-hero, .form-body {
                padding: 22px 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
                gap: 0;
            }
        }
    </style>
</head>

<body>

<div class="form-card">
    <div class="form-hero">
        <div class="hero-top">
            <div class="brand-mini">
                <img src="{{ asset('assets/img/logobluebird.png') }}" alt="Logo Bluebird">
                <span>Bluebird Pool Depok</span>
            </div>
            <span class="hero-badge"><i class="fa-solid fa-file-signature"></i> Pendaftaran</span>
        </div>

        <h2>Formulir Pendaftaran</h2>
        <p>Pendaftaran Pengemudi Bluebird Pool Siliwangi Depok</p>
    </div>

    <div class="form-body">
        @if (session('success'))
            <div class="success-box">
                <h3>✓ {{ session('success') }}</h3>

                <p>
                    ID Pendaftaran kamu: <strong>#{{ session('applicant_id') }}</strong><br>
                    <strong>Catatan:</strong> Catat atau screenshot ID ini karena diperlukan saat mengecek status pendaftaran.
                    Data kamu sudah tersimpan, silakan lanjutkan ke WhatsApp
                    agar tim HR dapat menghubungi kamu (ID pendaftaran juga otomatis tercantum di pesan WhatsApp).
                </p>

                <a href="{{ session('wa_url') }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="wa-button">
                    <i class="fa-brands fa-whatsapp"></i> Lanjutkan Pendaftaran via WhatsApp
                </a>

                <a href="{{ route('cek-status') }}" class="link-secondary">
                    Cek status pendaftaran →
                </a>
            </div>
        @elseif (isset($recentApplicant) && $recentApplicant)
            <div class="success-box" style="background:#f0f7ff;border-color:#bfdbfe;color:#092c5c;">
                <h3>Anda Sudah Mengirim Pendaftaran</h3>

                <p>
                    Pendaftaran Anda tercatat dengan ID <strong>#{{ $recentApplicant->id }}</strong>
                    (Status: <strong>{{ $recentApplicant->status }}</strong>) pada
                    <strong>{{ $recentApplicant->created_at->format('d-m-Y H:i') }}</strong>.<br><br>
                    Untuk mencegah data ganda, Anda baru dapat mengirim pendaftaran lagi minimal
                    <strong>7 hari (1 minggu)</strong> setelah pendaftaran sebelumnya
                    (mulai <strong>{{ $nextAvailableAt?->format('d-m-Y H:i') }}</strong>).
                </p>

                <a href="{{ route('cek-status') }}" class="button" style="text-decoration:none;">
                    <i class="fa-solid fa-magnifying-glass"></i> Cek Status Pendaftaran
                </a>
            </div>
        @else
            @if ($errors->any())
                <div class="error">
                    <strong>Periksa kembali data kamu:</strong>
                    <ul style="padding-left:20px;margin-top:5px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('pendaftaran.store') }}" method="POST">
                @csrf

                <div class="form-grid">
                    <div>
                        <label for="nama">Nama Lengkap *</label>
                        <input
                            id="nama"
                            type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div>
                        <label for="nomor_hp">Nomor WhatsApp *</label>
                        <input
                            id="nomor_hp"
                            type="tel"
                            name="nomor_hp"
                            value="{{ old('nomor_hp') }}"
                            placeholder="Contoh: 081234567890"
                            required
                        >
                    </div>
                </div>

                <div class="form-grid">
                    <div>
                        <label for="umur">Umur *</label>
                        <input
                            id="umur"
                            type="number"
                            name="umur"
                            value="{{ old('umur') }}"
                            min="23"
                            max="70"
                            placeholder="Minimal 23 tahun"
                            required
                        >
                        <p class="hint">Persyaratan usia minimal 23 tahun.</p>
                    </div>

                    <div>
                        <label for="domisili">Domisili *</label>
                        <input
                            id="domisili"
                            type="text"
                            name="domisili"
                            value="{{ old('domisili') }}"
                            placeholder="Contoh: Depok"
                            required
                        >
                    </div>
                </div>

                <label for="email">Email</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan alamat email (opsional)"
                >

                <label for="alamat">Alamat Lengkap</label>
                <textarea
                    id="alamat"
                    name="alamat"
                    placeholder="Masukkan alamat lengkap"
                >{{ old('alamat') }}</textarea>

                <label for="catatan">Catatan Tambahan</label>
                <textarea
                    id="catatan"
                    name="catatan"
                    placeholder="Informasi tambahan (opsional)"
                >{{ old('catatan') }}</textarea>

                <button type="submit" class="button">
                    <i class="fa-solid fa-paper-plane"></i>
                    Kirim Pendaftaran
                </button>
            </form>
        @endif

        <a href="{{ route('home') }}" class="back">
            ← Kembali ke halaman utama
        </a>
    </div>
</div>

</body>
</html>
