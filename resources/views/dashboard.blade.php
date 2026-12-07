<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/img/logobluebird.png') }}" type="image/x-icon">
    <title>Akun Saya - Bluebird Depok</title>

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

        .account-card {
            width: 100%;
            max-width: 560px;
            background: #fff;
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(9, 44, 92, 0.12);
            border: 1px solid #e6edf7;
        }

        .account-hero {
            background: linear-gradient(135deg, #092c5c 0%, #0f4488 60%, #0875c9 100%);
            padding: 28px 30px;
            color: #fff;
            position: relative;
        }

        .hero-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 22px;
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
            letter-spacing: 0.2px;
        }

        .role-badge {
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
            backdrop-filter: blur(4px);
        }

        .profile-row {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .avatar {
            position: relative;
            width: 64px;
            height: 64px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0;
        }

        .avatar-img {
            width: 100%;
            height: 100%;
            border-radius: 15px;
            object-fit: cover;
            display: block;
        }

        .avatar-edit-badge {
            position: absolute;
            right: -6px;
            bottom: -6px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #fff;
            color: #092c5c;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
            cursor: pointer;
        }

        .photo-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 14px;
        }

        .photo-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 7px 12px;
            border-radius: 9px;
            border: 1px solid rgba(255, 255, 255, 0.32);
            background: rgba(255, 255, 255, 0.14);
            color: #fff;
            font-size: 12px;
            font-weight: 500;
            cursor: pointer;
            transition: background .2s ease;
        }

        .photo-btn:hover {
            background: rgba(255, 255, 255, 0.25);
        }

        .photo-btn.remove {
            border-color: rgba(254, 202, 202, 0.5);
            color: #fee2e2;
        }

        .alert-error {
            background: #ffe8e8;
            border: 1px solid #fecaca;
            color: #b42318;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .profile-info h1 {
            font-size: 20px;
            font-weight: 700;
            line-height: 1.25;
            margin-bottom: 3px;
        }

        .profile-info p {
            font-size: 13px;
            color: #cfe0f5;
            word-break: break-word;
        }

        .account-body {
            padding: 26px 30px 28px;
        }

        .alert-success {
            background: #e8f7ee;
            border: 1px solid #b7e4c7;
            color: #166534;
            padding: 12px 14px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        .section-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: #64748b;
            margin-bottom: 12px;
        }

        .action-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .action-item {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 15px 16px;
            border-radius: 14px;
            border: 1px solid #e5ecf6;
            background: #f8fbff;
            text-decoration: none;
            color: #1e293b;
            transition: all .2s ease;
        }

        .action-item:hover {
            transform: translateY(-2px);
            border-color: #93c5fd;
            box-shadow: 0 8px 20px rgba(8, 117, 201, 0.1);
            background: #fff;
        }

        .action-item.primary {
            background: linear-gradient(135deg, #092c5c 0%, #0d458a 100%);
            border-color: transparent;
            color: #fff;
        }

        .action-item.primary:hover {
            background: linear-gradient(135deg, #0b3773 0%, #0875c9 100%);
            box-shadow: 0 10px 24px rgba(9, 44, 92, 0.25);
        }

        .action-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: #e5effd;
            color: #0875c9;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }

        .action-item.primary .action-icon {
            background: rgba(255, 255, 255, 0.16);
            color: #fff;
        }

        .action-text {
            flex: 1;
        }

        .action-text strong {
            display: block;
            font-size: 14.5px;
            font-weight: 600;
            margin-bottom: 2px;
        }

        .action-text small {
            display: block;
            font-size: 12px;
            color: #64748b;
        }

        .action-item.primary .action-text small {
            color: #cfe0f5;
        }

        .action-arrow {
            font-size: 13px;
            color: #94a3b8;
        }

        .action-item.primary .action-arrow {
            color: #fff;
        }

        .account-footer {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eef2f7;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
        }

        .member-since {
            font-size: 12px;
            color: #64748b;
        }

        .faq-history {
            margin-top: 22px;
            padding-top: 18px;
            border-top: 1px solid #eef2f7;
        }

        .faq-history-item {
            background: #f8fbff;
            border: 1px solid #e5ecf6;
            border-radius: 12px;
            padding: 12px 14px;
            margin-bottom: 10px;
        }

        .faq-history-item strong {
            display: block;
            font-size: 13px;
            color: #092c5c;
            margin-bottom: 4px;
        }

        .faq-history-item p {
            font-size: 12.5px;
            color: #475569;
            line-height: 1.6;
        }

        .faq-history-status {
            display: inline-block;
            font-size: 11px;
            font-weight: 600;
            padding: 3px 9px;
            border-radius: 999px;
            margin-top: 6px;
            background: #e5efff;
            color: #1755a0;
        }

        .faq-history-status.pending {
            background: #fff3cd;
            color: #856404;
        }

        .driver-activate-box {
            margin-top: 22px;
            padding: 16px;
            border-radius: 14px;
            background: #f0f7ff;
            border: 1px solid #bfdbfe;
        }

        .driver-activate-box h3 {
            font-size: 14px;
            color: #092c5c;
            margin-bottom: 4px;
        }

        .driver-activate-box p {
            font-size: 12px;
            color: #475569;
            margin-bottom: 10px;
            line-height: 1.5;
        }

        .driver-activate-form {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .driver-activate-form input {
            flex: 1;
            min-width: 170px;
            padding: 10px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            font-size: 13px;
            background: #fff;
        }

        .driver-activate-form button {
            padding: 10px 16px;
            border: none;
            border-radius: 9px;
            background: #092c5c;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }

        .driver-activate-form button:hover {
            background: #0875c9;
        }

        .logout-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 18px;
            border: 1px solid #fecaca;
            border-radius: 10px;
            background: #fff5f5;
            color: #dc2626;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all .2s ease;
        }

        .logout-btn:hover {
            background: #dc2626;
            border-color: #dc2626;
            color: #fff;
        }

        @media (max-width: 480px) {
            .account-hero, .account-body {
                padding: 22px 20px;
            }

            .profile-info h1 {
                font-size: 18px;
            }
        }
    </style>
</head>
<body>

@php
    $user = Auth::user();
    $isPengemudi = $user->role === 'pengemudi';
    $initial = mb_strtoupper(mb_substr($user->name, 0, 1));
@endphp

<div class="account-card">
    <div class="account-hero">
        <div class="hero-top">
            <div class="brand-mini">
                <img src="{{ asset('assets/img/logobluebird.png') }}" alt="Logo Bluebird">
                <span>Bluebird Pool Depok</span>
            </div>

            <span class="role-badge">
                <i class="fa-solid {{ $isPengemudi ? 'fa-id-badge' : 'fa-user' }}"></i>
                {{ $isPengemudi ? 'Pengemudi Bluebird' : 'Pelamar' }}
            </span>
        </div>

        <div class="profile-row">
            <div class="avatar">
                @if ($user->foto_profil)
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" alt="Foto Profil {{ $user->name }}" class="avatar-img">
                @else
                    {{ $initial }}
                @endif

                <label for="fotoProfilInput" class="avatar-edit-badge" title="Ubah foto profil">
                    <i class="fa-solid fa-camera"></i>
                </label>
            </div>

            <div class="profile-info">
                <h1>{{ $user->name }}</h1>
                <p>{{ $user->email }}</p>
                @if ($isPengemudi && $user->nip)
                    <p style="margin-top:4px;font-weight:600;color:#fff;">NIP: {{ $user->nip }}</p>
                @endif
            </div>
        </div>

        <div class="photo-actions">
            <form action="{{ route('dashboard.photo') }}" method="POST" enctype="multipart/form-data" id="photoUploadForm">
                @csrf
                <input
                    id="fotoProfilInput"
                    type="file"
                    name="foto_profil"
                    accept=".jpg,.jpeg,.png,.webp"
                    hidden
                    onchange="if (this.files.length) document.getElementById('photoUploadForm').submit();"
                >
                <label for="fotoProfilInput" class="photo-btn">
                    <i class="fa-solid fa-camera"></i>
                    {{ $user->foto_profil ? 'Ganti Foto Profil' : 'Tambah Foto Profil' }}
                </label>
            </form>

            @if ($user->foto_profil)
                <form action="{{ route('dashboard.photo.delete') }}" method="POST"
                    onsubmit="return confirm('Hapus foto profil ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="photo-btn remove">
                        <i class="fa-solid fa-trash"></i>
                        Hapus Foto
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="account-body">
        @if (session('success'))
            <div class="alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @error('foto_profil')
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $message }}</span>
            </div>
        @enderror

        @error('nip')
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $message }}</span>
            </div>
        @enderror

        <div class="section-label">Menu Akun</div>

        <div class="action-list">
            @if ($isPengemudi)
                <a href="{{ url('/#testimoni') }}" class="action-item primary">
                    <div class="action-icon"><i class="fa-solid fa-comment-dots"></i></div>
                    <div class="action-text">
                        <strong>Isi Testimoni Pengemudi</strong>
                        <small>Bagikan pengalaman Anda bekerja di Bluebird Pool Depok</small>
                    </div>
                    <i class="fa-solid fa-chevron-right action-arrow"></i>
                </a>
            @else
                <a href="{{ route('pendaftaran') }}" class="action-item primary">
                    <div class="action-icon"><i class="fa-solid fa-file-signature"></i></div>
                    <div class="action-text">
                        <strong>Daftar Kerja</strong>
                        <small>Isi formulir pendaftaran pengemudi Bluebird Pool Depok</small>
                    </div>
                    <i class="fa-solid fa-chevron-right action-arrow"></i>
                </a>

                <a href="{{ route('cek-status') }}" class="action-item">
                    <div class="action-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                    <div class="action-text">
                        <strong>Cek Status Pendaftaran</strong>
                        <small>Pantau status seleksi dan jadwal interview Anda</small>
                    </div>
                    <i class="fa-solid fa-chevron-right action-arrow"></i>
                </a>
            @endif

            <a href="{{ route('home') }}" class="action-item">
                <div class="action-icon"><i class="fa-solid fa-house"></i></div>
                <div class="action-text">
                    <strong>Kembali ke Halaman Utama</strong>
                    <small>Lihat informasi lowongan, fasilitas, FAQ, dan testimoni</small>
                </div>
                <i class="fa-solid fa-chevron-right action-arrow"></i>
            </a>
        </div>

        @if (! $isPengemudi)
            <div class="driver-activate-box">
                <h3>Sudah Diterima &amp; Punya NIP?</h3>
                <p>Masukkan Nomor Induk Pengemudi (NIP) Anda untuk mengaktifkan akun sebagai <strong>Pengemudi Bluebird</strong> agar bisa mengisi testimoni.</p>
                <form action="{{ route('dashboard.activate-driver') }}" method="POST" class="driver-activate-form">
                    @csrf
                    <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Contoh: BB-DPK-0005" required>
                    <button type="submit">Aktifkan Akun Pengemudi</button>
                </form>
            </div>
        @endif

        @if (! $isPengemudi || $myFaqs->isNotEmpty())
            <div class="faq-history">
                <div class="section-label">Pertanyaan Saya</div>
                @forelse ($myFaqs as $myFaq)
                    <div class="faq-history-item">
                        <strong>{{ $myFaq->pertanyaan }}</strong>
                        @if (filled($myFaq->jawaban))
                            <p><span style="font-weight:600;color:#092c5c;">Jawaban Admin:</span> {{ $myFaq->jawaban }}</p>
                            <span class="faq-history-status">
                                {{ $myFaq->is_active ? 'Dijawab & Tampil di Website' : 'Dijawab Admin (Khusus Anda)' }}
                            </span>
                        @else
                            <span class="faq-history-status pending">Menunggu Jawaban Admin</span>
                        @endif
                    </div>
                @empty
                    <div class="faq-history-item">
                        <p>Belum ada pertanyaan yang Anda kirim.</p>
                        <a href="{{ url('/#faq') }}" style="display:inline-block;margin-top:6px;font-size:12.5px;font-weight:600;color:#0875c9;text-decoration:none;">
                            Ajukan Pertanyaan →
                        </a>
                    </div>
                @endforelse
            </div>
        @endif

        <div class="account-footer">
            <span class="member-since">
                <i class="fa-regular fa-calendar"></i>
                Bergabung {{ $user->created_at?->format('d M Y') }}
            </span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Keluar
                </button>
            </form>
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
