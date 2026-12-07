@extends('layouts.admin')

@section('title', 'Data Pelamar')

@push('styles')
<style>
    .filters { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 20px; }
    .filters input, .filters select { width: auto; font-size: 12px; }
    .filters input { flex: 1; min-width: 180px; }
    .action { display: inline-block; margin: 2px; }
    .pagination { margin-top: 20px; }
</style>
@endpush

@section('content')

    <div class="page-header">
        <h1>Data Pelamar</h1>
        <p>Kelola data pendaftaran calon pengemudi Bluebird Pool Depok.</p>
    </div>

    <section class="panel">

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('admin.applicants.index') }}" method="GET" class="filters">
            <input type="text" name="search" value="{{ request('search') }}"
                placeholder="Cari nama, nomor HP, atau domisili...">

            <select name="status">
                <option value="">Semua Status</option>
                @foreach(['Menunggu', 'Diproses', 'Diterima', 'Ditolak'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>

            <button type="submit">Cari</button>
            <a href="{{ route('admin.applicants.index') }}" class="button gray">Reset</a>
        </form>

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
                        <th>NIP</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($pelamar as $index => $item)
                        <tr>
                            <td>{{ $pelamar->firstItem() + $index }}</td>
                            <td>{{ $item->nama }}</td>
                            <td>{{ $item->nomor_hp }}</td>
                            <td>{{ $item->umur }} tahun</td>
                            <td>{{ $item->domisili }}</td>
                            <td><span class="status {{ $item->status }}">{{ $item->status }}</span></td>
                            <td><strong>{{ $item->nip ?? '-' }}</strong></td>
                            <td>
                                <a href="{{ route('admin.applicants.show', $item->id) }}" class="button action">Detail</a>

                                <form action="{{ route('admin.applicants.destroy', $item->id) }}" method="POST"
                                    style="display:inline;"
                                    onsubmit="return confirm('Yakin ingin menghapus data pelamar ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align:center;">Belum ada data pelamar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $pelamar->links('admin.partials.pagination') }}
        </div>

    </section>

@endsection
