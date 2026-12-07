@extends('layouts.admin')

@section('title', 'Detail Pelamar')

@push('styles')
<style>
    .info { display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 25px; }
    .info div { padding: 13px; background: #f7f9fc; border-radius: 8px; overflow-wrap: anywhere; font-size: 13px; }
    .info small { display: block; color: #777; margin-bottom: 5px; }
    .form-actions { margin-top: 20px; display: flex; gap: 10px; flex-wrap: wrap; }

    @media (max-width: 550px) { .info { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

    <div class="page-header">
        <h1>Detail Data Pelamar</h1>
        <p>ID Pendaftaran: #{{ $applicant->id }}</p>
    </div>

    <section class="panel">

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <div class="info">
            <div><small>Nama Lengkap</small>{{ $applicant->nama }}</div>
            <div><small>Nomor HP</small>{{ $applicant->nomor_hp }}</div>
            <div><small>Umur</small>{{ $applicant->umur }} tahun</div>
            <div><small>Domisili</small>{{ $applicant->domisili }}</div>
            <div><small>Email</small>{{ $applicant->email ?? '-' }}</div>
            <div><small>Alamat</small>{{ $applicant->alamat ?? '-' }}</div>
            <div><small>Catatan</small>{{ $applicant->catatan ?? '-' }}</div>
            <div><small>Tanggal Pendaftaran</small>{{ $applicant->created_at->format('d-m-Y H:i') }}</div>
            <div><small>Status Saat Ini</small>{{ $applicant->status }}</div>
            <div><small>Nomor Induk Pengemudi (NIP)</small><strong>{{ $applicant->nip ?? '-' }}</strong></div>
        </div>

        <hr style="border:0;border-top:1px solid #eee;margin:25px 0;">

        <h3>Perbarui Status Pendaftaran</h3>

        <form action="{{ route('admin.applicants.update', $applicant->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Status Pelamar</label>
            <select name="status" required>
                @foreach(['Menunggu', 'Diproses', 'Diterima', 'Ditolak'] as $status)
                    <option value="{{ $status }}" @selected(old('status', $applicant->status) === $status)>
                        {{ $status }}
                    </option>
                @endforeach
            </select>

            @error('status')
                <div class="error">{{ $message }}</div>
            @enderror

            <label>Jadwal Interview</label>
            <input type="datetime-local" name="jadwal_interview"
                value="{{ old('jadwal_interview', $applicant->jadwal_interview ? $applicant->jadwal_interview->format('Y-m-d\TH:i') : '') }}">

            @error('jadwal_interview')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="form-actions">
                <button type="submit">Simpan Perubahan</button>
                <a href="{{ route('admin.applicants.index') }}" class="button gray">Kembali</a>
            </div>
        </form>

    </section>

@endsection
