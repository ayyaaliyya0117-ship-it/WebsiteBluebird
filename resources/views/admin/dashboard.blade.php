@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@push('styles')
<style>
    .cards {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 18px;
        margin-bottom: 22px;
    }

    .card {
        background: white;
        padding: 22px;
        border-radius: 13px;
        box-shadow: 0 3px 15px rgba(0,0,0,.04);
    }

    .card p { color: #777; font-size: 12px; margin-bottom: 12px; }
    .card h2 { color: #092c5c; font-size: 27px; }

    @media (max-width: 1000px) { .cards { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 650px)  { .cards { grid-template-columns: 1fr; } }
</style>
@endpush

@section('content')

    <div class="page-header">
        <h1>Dashboard Admin</h1>
        <p>Selamat datang, {{ Auth::user()->name }}.</p>
    </div>

    <section class="cards">
        <div class="card"><p>Total Pendaftar</p><h2>{{ $totalPelamar }}</h2></div>
        <div class="card"><p>Menunggu</p><h2>{{ $pelamarMenunggu }}</h2></div>
        <div class="card"><p>Diproses</p><h2>{{ $pelamarDiproses }}</h2></div>
        <div class="card"><p>Diterima</p><h2>{{ $pelamarDiterima }}</h2></div>
        <div class="card"><p>Ditolak</p><h2>{{ $pelamarDitolak }}</h2></div>
        <div class="card"><p>Testimoni</p><h2>{{ $totalTestimoni }}</h2></div>
        <div class="card"><p>FAQ</p><h2>{{ $totalFaq }}</h2></div>
    </section>

    <section class="panel">
        <h3>Data Pendaftar Terbaru</h3>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama</th>
                        <th>Nomor HP</th>
                        <th>Umur</th>
                        <th>Domisili</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pelamarTerbaru as $index => $pelamar)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $pelamar->nama }}</td>
                            <td>{{ $pelamar->nomor_hp }}</td>
                            <td>{{ $pelamar->umur }}</td>
                            <td>{{ $pelamar->domisili }}</td>
                            <td><span class="status {{ $pelamar->status }}">{{ $pelamar->status }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">Belum ada data pendaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

@endsection
