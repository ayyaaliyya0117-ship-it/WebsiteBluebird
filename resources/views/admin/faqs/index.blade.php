@extends('layouts.admin')

@section('title', 'Kelola FAQ')

@push('styles')
<style>
    .item { border: 1px solid #e8edf3; padding: 18px; border-radius: 10px; margin-top: 15px; }
</style>
@endpush

@section('content')

    <div class="page-header">
        <h1>Kelola FAQ</h1>
        <p>Jawab pertanyaan dari pelamar atau hapus FAQ yang tidak sesuai.</p>
    </div>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert-error">
            Periksa kembali data yang kamu masukkan.
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <section class="panel">
        <h2>Daftar Pertanyaan Pelamar</h2>

        @forelse($faqs as $faq)
            <div class="item">
                <p class="muted">
                    FAQ #{{ $faq->id }} |
                    {{ blank($faq->jawaban) ? 'Menunggu Jawaban' : ($faq->is_active ? 'Aktif' : 'Nonaktif') }}
                </p>

                <p style="font-weight:600;color:#092c5c;margin:8px 0 12px;">
                    {{ $faq->pertanyaan }}
                </p>

                <form action="{{ route('admin.faqs.update', $faq->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <label>Jawaban Admin</label>
                    <textarea name="jawaban" placeholder="Tulis jawaban untuk pertanyaan ini..." required>{{ $faq->jawaban }}</textarea>

                    <label>Urutan Tampilan</label>
                    <input type="number" name="urutan" value="{{ $faq->urutan }}" min="0" required>

                    <div class="checkbox">
                        <input type="checkbox" name="is_active" value="1" @checked($faq->is_active)>
                        <label>Tampilkan di website</label>
                    </div>

                    <button type="submit">Simpan Jawaban</button>
                </form>

                <form action="{{ route('admin.faqs.destroy', $faq->id) }}" method="POST"
                    style="margin-top:10px;"
                    onsubmit="return confirm('Yakin ingin menghapus FAQ ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="danger">Hapus FAQ</button>
                </form>
            </div>
        @empty
            <p class="muted">Belum ada pertanyaan FAQ dari pelamar.</p>
        @endforelse
    </section>

@endsection
