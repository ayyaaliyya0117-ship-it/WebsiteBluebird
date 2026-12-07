@extends('layouts.admin')

@section('title', 'NIP Pengemudi')

@section('content')

    <div class="page-header">
        <h1>Data NIP Pengemudi</h1>
        <p>Daftarkan NIP pengemudi aktif yang belum memiliki akun agar dapat mendaftar sebagai Pengemudi Bluebird. Pelamar yang diterima otomatis masuk ke daftar ini.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="panel">
        <h2>Tambah NIP Pengemudi</h2>

        <form action="{{ route('admin.drivers.store') }}" method="POST">
            @csrf

            <label>Nomor Induk Pengemudi (NIP) *</label>
            <input type="text" name="nip" value="{{ old('nip') }}" placeholder="Contoh: BB-DPK-1001" required>

            <label>Nama Pengemudi (opsional)</label>
            <input type="text" name="nama" value="{{ old('nama') }}" placeholder="Masukkan nama pengemudi">

            <button type="submit" style="margin-top:14px;">Simpan NIP Pengemudi</button>
        </form>
    </section>

    <section class="panel">
        <h2>Daftar NIP Terdaftar</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>NIP</th>
                        <th>Nama</th>
                        <th>Sumber</th>
                        <th>Status Akun</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($drivers as $index => $driver)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $driver->nip }}</strong></td>
                            <td>{{ $driver->nama ?? '-' }}</td>
                            <td>{{ $driver->applicant_id ? 'Pelamar Diterima (#' . $driver->applicant_id . ')' : 'Input Admin' }}</td>
                            <td>
                                @if(isset($usedNips[$driver->nip]))
                                    <span class="status Diterima">Sudah Dipakai ({{ $usedNips[$driver->nip] }})</span>
                                @else
                                    <span class="status">Belum Dipakai Daftar</span>
                                @endif
                            </td>
                            <td>
                                <form action="{{ route('admin.drivers.destroy', $driver->id) }}" method="POST"
                                    onsubmit="return confirm('Hapus NIP {{ $driver->nip }} dari daftar?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">Belum ada NIP pengemudi terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@endsection
