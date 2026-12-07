@extends('layouts.admin')

@section('title', 'Kelola Testimoni')

@push('styles')
<style>
    .item { border: 1px solid #e8edf3; padding: 18px; border-radius: 10px; margin-top: 15px; }
    .photo { width: 75px; height: 75px; object-fit: cover; border-radius: 10px; }
</style>
@endpush

@section('content')

    <div class="page-header">
        <h1>Kelola Testimoni Pengemudi</h1>
        <p>Daftar testimoni yang dikirim oleh pengemudi atau pelamar. Admin dapat menghapus testimoni yang tidak sesuai.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <section class="panel">
        <h2>Daftar Testimoni</h2>

        @forelse($testimonials as $testimonial)
            <div class="item">
                <p class="muted">
                    Testimoni #{{ $testimonial->id }} |
                    {{ $testimonial->created_at->format('d-m-Y H:i') }}
                </p>

                @if($testimonial->foto)
                    <img src="{{ asset('storage/' . $testimonial->foto) }}" class="photo"
                        style="margin:10px 0;"
                        alt="Foto {{ $testimonial->nama }}">
                @endif

                <h3 style="margin:8px 0 4px;color:#092c5c;">{{ $testimonial->nama }}</h3>
                <p class="muted" style="margin-bottom:10px;">{{ $testimonial->jabatan }}</p>
                <p style="font-size:13px;line-height:1.7;margin-bottom:14px;">“{{ $testimonial->isi_testimoni }}”</p>

                <form action="{{ route('admin.testimonials.destroy', $testimonial->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin menghapus testimoni ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="danger">Hapus Testimoni</button>
                </form>
            </div>
        @empty
            <p class="muted">Belum ada testimoni dari pengemudi atau pelamar.</p>
        @endforelse
    </section>

@endsection
