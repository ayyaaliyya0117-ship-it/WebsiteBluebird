<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="{{ asset('assets/img/logobluebird.png') }}" type="image/x-icon">
    <title>@yield('title') - Bluebird Depok</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        /* ===== BASE (sama untuk semua halaman admin) ===== */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }

        /* scrollbar selalu ada supaya layout tidak bergeser antar halaman */
        html { overflow-y: scroll; }

        body { background: #f4f6fa; color: #263445; }

        /* ===== SIDEBAR ===== */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            z-index: 50;
            width: 245px;
            height: 100vh;
            padding: 25px 18px;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            background: #092c5c;
            color: white;
        }

        .sidebar-brand { margin-bottom: 35px; }

        .sidebar-logo {
            display: block;
            width: 84px;
            height: auto;
            margin-bottom: 12px;
            object-fit: contain;
        }

        .sidebar-brand p { font-size: 11px; color: #c6d5e8; }

        .sidebar a {
            display: block;
            padding: 13px;
            margin-bottom: 8px;
            border-radius: 8px;
            color: white;
            text-decoration: none;
            font-size: 13px;
        }

        .sidebar a:hover,
        .sidebar a.active { background: #174b83; }

        .sidebar-logout { margin-top: auto; padding-top: 12px; }

        .sidebar-logout button {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 8px;
            background: #dc3545;
            color: white;
            font-size: 13px;
            text-align: left;
            cursor: pointer;
        }

        .sidebar-logout button:hover { opacity: .88; }

        /* ===== KONTEN UTAMA ===== */
        .main { margin-left: 245px; padding: 32px; }

        .page-header { margin-bottom: 25px; }
        .page-header h1 { color: #092c5c; font-size: 25px; margin-bottom: 5px; }
        .page-header p { color: #777; font-size: 13px; }

        .panel {
            background: white;
            padding: 22px;
            margin-bottom: 22px;
            border-radius: 13px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .panel h2, .panel h3 { color: #092c5c; margin-bottom: 18px; }
        .panel h2 { font-size: 18px; }
        .panel h3 { font-size: 15px; }

        /* ===== FORM ===== */
        label { display: block; font-size: 13px; font-weight: 600; margin: 12px 0 6px; }

        input[type=text], input[type=number], input[type=file],
        input[type=datetime-local], select, textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 13px;
        }

        textarea { min-height: 90px; resize: vertical; }

        .checkbox { display: flex; align-items: center; gap: 8px; margin: 15px 0; font-size: 13px; }
        .checkbox label { margin: 0; }

        /* ===== TOMBOL ===== */
        button, .button {
            display: inline-block;
            padding: 10px 15px;
            border: 0;
            border-radius: 8px;
            background: #092c5c;
            color: white;
            font-size: 12px;
            text-decoration: none;
            cursor: pointer;
        }

        button:hover, .button:hover { opacity: .88; }
        .danger { background: #dc3545; }
        .gray { background: #777; }

        /* ===== NOTIFIKASI ===== */
        .success, .alert-error {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 8px;
            font-size: 13px;
        }

        .success { background: #e4f7eb; color: #176b37; }
        .alert-error { background: #ffe8e8; color: #b42318; }
        .error { color: #b42318; font-size: 12px; margin-top: 5px; }
        .muted { color: #777; font-size: 12px; }

        /* ===== TABEL ===== */
        .table-wrapper { overflow-x: auto; }

        table { width: 100%; min-width: 700px; border-collapse: collapse; }

        th, td {
            padding: 13px 10px;
            text-align: left;
            border-bottom: 1px solid #eee;
            font-size: 12px;
        }

        th { background: #f7f9fc; color: #092c5c; }

        .status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            background: #fff3cd;
            color: #856404;
            font-size: 11px;
        }

        .status.Diterima { background: #e1f6e9; color: #176b37; }
        .status.Ditolak  { background: #ffe5e5; color: #b42318; }
        .status.Diproses { background: #e5efff; color: #1755a0; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 650px) {
            .sidebar { position: static; width: 100%; height: auto; }
            .sidebar-logout { margin-top: 12px; }
            .main { margin-left: 0; padding: 18px; }
        }
    </style>

    @stack('styles')
</head>
<body>

    @include('admin.partials.sidebar')

    <main class="main">
        @yield('content')
    </main>

    <script>
        window.addEventListener('pageshow', function (event) {
            if (event.persisted) {
                window.location.reload();
            }
        });
    </script>
</body>
</html>
