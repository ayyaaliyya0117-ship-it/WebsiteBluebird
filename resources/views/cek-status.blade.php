
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Status Pendaftaran - Bluebird Pool Depok</title>

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: #f3f6fb;
        }

        .status-container {
            width: 100%;
            max-width: 480px;
            padding: 32px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 30px rgba(0,0,0,.08);
        }

        .logo {
            display: block;
            width: 125px;
            margin: 0 auto 20px;
        }

        h2 {
            text-align: center;
            color: #073b78;
            margin-bottom: 10px;
        }

        .description {
            text-align: center;
            color: #667085;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 7px;
            font-weight: bold;
            color: #344054;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #d0d5dd;
            border-radius: 8px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #0875c9;
        }

        button {
            width: 100%;
            padding: 13px;
            margin-top: 22px;
            border: none;
            border-radius: 8px;
            background: #0875c9;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #075da0;
        }

        .error {
            color: #b42318;
            background: #fef3f2;
            border-radius: 8px;
            padding: 10px;
            margin-top: 15px;
            font-size: 13px;
        }

        .result {
            margin-top: 25px;
            padding: 18px;
            border-radius: 10px;
            background: #f3f8ff;
        }

        .result h3 {
            color: #073b78;
            margin-bottom: 15px;
        }

        .result p {
            margin: 10px 0;
            color: #344054;
            font-size: 14px;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background: #fff0c2;
            color: #8a5a00;
            font-weight: bold;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #0875c9;
            text-decoration: none;
            font-size: 14px;
        }

        .id-note {
            margin-top: 18px;
            padding: 16px;
            border-radius: 10px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            color: #78350f;
            font-size: 13px;
            line-height: 1.6;
        }

        .id-note[hidden] {
            display: none;
        }

        .id-note strong {
            display: block;
            margin-bottom: 4px;
            color: #92400e;
        }

        .id-note ul {
            margin: 6px 0 12px 18px;
        }

        .forgot-id-btn {
            width: 100%;
            padding: 11px;
            margin-top: 10px;
            border: 1px solid #0875c9;
            border-radius: 8px;
            background: #f0f7ff;
            color: #0875c9;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
        }

        .forgot-id-btn:hover {
            background: #e1effe;
        }

        .forgot-divider {
            border: 0;
            border-top: 1px solid #f3d98b;
            margin: 12px 0;
        }

        .id-note input {
            margin-top: 4px;
            margin-bottom: 10px;
            background: #fff;
        }

        .btn-find-id {
            margin-top: 6px;
            padding: 11px;
            background: #092c5c;
            font-size: 14px;
        }

        .btn-find-id:hover {
            background: #073b78;
        }

        .btn-wa-help {
            display: block;
            width: 100%;
            text-align: center;
            padding: 11px;
            margin-top: 10px;
            border-radius: 8px;
            background: #25D366;
            color: #fff;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
        }

        .btn-wa-help:hover {
            background: #20ba56;
        }

        .found-box {
            margin-top: 12px;
            padding: 12px;
            border-radius: 8px;
            background: #e8f7ee;
            border: 1px solid #b7e4c7;
            color: #166534;
        }

        .btn-use-id {
            margin-top: 8px;
            padding: 9px 12px;
            background: #166534;
            font-size: 13px;
        }

        .btn-use-id:hover {
            background: #14532d;
        }
    </style>
</head>

<body>
<div class="status-container">

    <img class="logo"
         src="{{ asset('assets/img/logobluebird.png') }}"
         alt="Logo Bluebird">

    <h2>Cek Status Pendaftaran</h2>

    <p class="description">
        Masukkan ID pendaftaran dan nomor HP yang digunakan
        saat mengisi formulir pendaftaran.
    </p>

    <form action="{{ route('cek-status.check') }}" method="POST" id="checkStatusForm">
        @csrf

        <label for="id_pendaftaran">ID Pendaftaran</label>
        <input
            id="id_pendaftaran"
            type="number"
            name="id_pendaftaran"
            value="{{ old('id_pendaftaran', session('found_id')) }}"
            placeholder="Contoh: 15"
            required
        >

        <label for="nomor_hp">Nomor HP</label>
        <input
            id="nomor_hp"
            type="text"
            name="nomor_hp"
            value="{{ old('nomor_hp', session('found_phone')) }}"
            placeholder="Masukkan nomor HP"
            required
        >

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit">Cek Status</button>

        <button
            type="button"
            class="forgot-id-btn"
            id="forgotIdBtn"
            aria-expanded="{{ $errors->forgot->any() || session('found_id') ? 'true' : 'false' }}"
            aria-controls="forgotIdPanel"
        >
            Lupa ID Pendaftaran?
        </button>
    </form>

    <div class="id-note" id="forgotIdPanel" @if(!$errors->forgot->any() && !session('found_id')) hidden @endif>
        <strong>Catatan &amp; Bantuan Lupa ID Pendaftaran</strong>
        <ul>
            <li>ID Pendaftaran tertera setelah mengirim formulir pendaftaran dan di riwayat pesan WhatsApp (baris <em>ID Pendaftaran: #...</em>).</li>
            <li>Jika lupa, cari ID Anda di bawah ini menggunakan <strong>Nama Lengkap</strong> dan <strong>Nomor HP</strong> saat mendaftar:</li>
        </ul>

        @if(session('found_id'))
            <div class="found-box">
                <div><strong>ID Pendaftaran ditemukan!</strong></div>
                <div>Nama: {{ session('found_nama') }}</div>
                <div>ID Pendaftaran: <strong>#{{ session('found_id') }}</strong></div>
                <button
                    type="button"
                    class="btn-use-id"
                    id="useFoundIdBtn"
                    data-id="{{ session('found_id') }}"
                    data-phone="{{ session('found_phone') }}"
                >
                    Gunakan ID #{{ session('found_id') }} &amp; Cek Status
                </button>
            </div>
        @endif

        <hr class="forgot-divider">

        <form action="{{ route('cek-status.forgot-id') }}" method="POST">
            @csrf

            <label for="forgot_nama">Nama Lengkap</label>
            <input
                id="forgot_nama"
                type="text"
                name="nama"
                value="{{ old('nama') }}"
                placeholder="Sesuai saat mendaftar"
                required
            >

            <label for="forgot_hp">Nomor HP</label>
            <input
                id="forgot_hp"
                type="text"
                name="nomor_hp"
                value="{{ old('nomor_hp') }}"
                placeholder="Contoh: 081234567890"
                required
            >

            @if($errors->forgot->any())
                <div class="error" style="margin-top:6px;margin-bottom:8px;">
                    @foreach($errors->forgot->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <button type="submit" class="btn-find-id">Cari ID Pendaftaran</button>
        </form>

        <a
            href="https://wa.me/6289682733661?text={{ rawurlencode("Halo tim HR Bluebird Pool Depok, saya lupa ID Pendaftaran saya.\n\nNama:\nNomor HP:") }}"
            target="_blank"
            rel="noopener noreferrer"
            class="btn-wa-help"
        >
            Tanya HR via WhatsApp (0896-8273-3661)
        </a>
    </div>

    @isset($applicant)
        <div class="result">
            <h3>Hasil Pendaftaran</h3>

            <p><strong>ID Pendaftaran:</strong> #{{ $applicant->id }}</p>
            <p><strong>Nama:</strong> {{ $applicant->nama }}</p>
            <p>
                <strong>Status:</strong>
                <span class="status">{{ $applicant->status }}</span>
            </p>

            @if($applicant->status === 'Diterima' && $applicant->nip)
                <p>
                    <strong>Nomor Induk Pengemudi (NIP):</strong>
                    <span style="display:inline-block;padding:4px 10px;border-radius:8px;background:#e8f7ee;color:#166534;font-weight:bold;">
                        {{ $applicant->nip }}
                    </span>
                </p>
                <p style="font-size:12.5px;color:#166534;background:#e8f7ee;padding:10px;border-radius:8px;">
                    Selamat! Anda telah diterima sebagai pengemudi. Gunakan NIP <strong>{{ $applicant->nip }}</strong>
                    saat mendaftar akun <strong>Pengemudi Bluebird</strong> di halaman
                    <a href="{{ route('register') }}" style="color:#0875c9;font-weight:bold;">Daftar Akun</a>.
                </p>
            @endif

            <p>
                <strong>Jadwal Interview:</strong>
                {{ $applicant->jadwal_interview
                    ? $applicant->jadwal_interview->format('d-m-Y H:i')
                    : 'Belum ditentukan' }}
            </p>

            <p>
                <strong>Tanggal Pendaftaran:</strong>
                {{ $applicant->created_at->format('d-m-Y') }}
            </p>
        </div>
    @endisset

    <a href="{{ url('/') }}" class="back">← Kembali ke Halaman Utama</a>

</div>

<script>
    const forgotIdBtn = document.getElementById('forgotIdBtn');
    const forgotIdPanel = document.getElementById('forgotIdPanel');
    const useFoundIdBtn = document.getElementById('useFoundIdBtn');
    const checkStatusForm = document.getElementById('checkStatusForm');

    forgotIdBtn?.addEventListener('click', () => {
        const isHidden = forgotIdPanel.hasAttribute('hidden');
        if (isHidden) {
            forgotIdPanel.removeAttribute('hidden');
            forgotIdBtn.setAttribute('aria-expanded', 'true');
        } else {
            forgotIdPanel.setAttribute('hidden', '');
            forgotIdBtn.setAttribute('aria-expanded', 'false');
        }
    });

    useFoundIdBtn?.addEventListener('click', () => {
        const idInput = document.getElementById('id_pendaftaran');
        const phoneInput = document.getElementById('nomor_hp');
        idInput.value = useFoundIdBtn.dataset.id || '';
        phoneInput.value = useFoundIdBtn.dataset.phone || '';
        checkStatusForm?.submit();
    });
</script>
</body>
</html>
