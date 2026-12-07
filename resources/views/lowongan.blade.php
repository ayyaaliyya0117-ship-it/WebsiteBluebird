<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="{{ asset('assets/img/logobluebird.png') }}" type="image/x-icon">

  <title>Lowongan Pengemudi Bluebird Pool Depok</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap"
    rel="stylesheet">

  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('style.css') }}?v={{ filemtime(public_path('style.css')) }}">
</head>

<body>

  <!-- NAVBAR -->
  <header class="site">
    <div class="wrap nav-row">

      <div class="brand">
        <img src="{{ asset('assets/img/logobluebird.png') }}" alt="Logo Bluebird"
          style="height:40px;width:auto;object-fit:contain;">
        <div class="brand-text">
          <span class="brand-main">Bluebird</span>
          <span class="brand-sub">Group</span>
        </div>
      </div>

      <button class="burger-btn" id="burgerBtn" aria-label="Buka menu" aria-expanded="false">
        <span></span>
        <span></span>
        <span></span>
      </button>

      @php
  $isAdmin = auth()->check() && auth()->user()->role === 'admin';
  $isPengemudi = auth()->check() && auth()->user()->role === 'pengemudi';
@endphp

<nav class="main-links" id="mainNav">
  <a href="#beranda">Beranda</a>
  <a href="#syarat">Syarat &amp; Benefit</a>
  <a href="#fasilitas">Fasilitas</a>
  <a href="#proses-pendaftaran">Proses Daftar</a>
  <a href="#lokasi">Lokasi</a>

  @auth
    @if ($isAdmin)
      {{-- ADMIN (desktop): dropdown garis 3 --}}
      <div class="admin-dropdown" id="adminDropdown">
        <button type="button" class="admin-dropdown-btn" id="adminDropdownBtn"
          aria-label="Menu admin" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>

        <div class="admin-dropdown-menu" id="adminDropdownMenu">
          <a href="{{ route('admin.dashboard') }}">Dashboard Admin</a>
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="dropdown-logout-btn">Keluar</button>
          </form>
        </div>
      </div>

      {{-- ADMIN (mobile): link biasa di burger menu --}}
      <a href="{{ route('admin.dashboard') }}" class="admin-mobile-link">Dashboard Admin</a>
      <form action="{{ route('logout') }}" method="POST" class="admin-mobile-link">
        @csrf
        <button type="submit" class="mobile-logout-btn">Keluar</button>
      </form>
    @else
      {{-- PELAMAR (desktop): dropdown garis 3 --}}
      <div class="admin-dropdown" id="applicantDropdown">
        <button type="button" class="admin-dropdown-btn" id="applicantDropdownBtn"
          aria-label="Menu pelamar" aria-expanded="false">
          <span></span><span></span><span></span>
        </button>

        <div class="admin-dropdown-menu" id="applicantDropdownMenu">
          @if ($isPengemudi)
            <a href="#testimoni">Isi Testimoni</a>
          @else
            <a href="{{ route('cek-status') }}">Cek Status</a>
          @endif
          <a href="{{ route('dashboard') }}">Akun Saya</a>
          <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="dropdown-logout-btn">Keluar</button>
          </form>
        </div>
      </div>

      {{-- PELAMAR / PENGEMUDI (mobile): link biasa di burger menu --}}
      @if ($isPengemudi)
        <a href="#testimoni" class="nav-mobile-link">Isi Testimoni</a>
      @else
        <a href="{{ route('cek-status') }}" class="nav-mobile-link">Cek Status</a>
      @endif
      <a href="{{ route('dashboard') }}" class="nav-mobile-link">Akun Saya</a>
      <form action="{{ route('logout') }}" method="POST" class="nav-mobile-link">
        @csrf
        <button type="submit" class="mobile-logout-btn">Keluar</button>
      </form>
    @endauth
  @else
    {{-- PENGUNJUNG / PELAMAR BELUM LOGIN (desktop): dropdown garis 3 --}}
    <div class="admin-dropdown" id="guestDropdown">
      <button type="button" class="admin-dropdown-btn" id="guestDropdownBtn"
        aria-label="Menu akun dan cek status" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <div class="admin-dropdown-menu" id="guestDropdownMenu">
        <a href="{{ route('cek-status') }}">Cek Status</a>
        <a href="{{ route('login') }}">Login</a>
        <a href="{{ route('register') }}">Daftar Akun</a>
      </div>
    </div>

    {{-- PENGUNJUNG (mobile): link biasa di burger menu --}}
    <a href="{{ route('cek-status') }}" class="nav-mobile-link">Cek Status</a>
    <a href="{{ route('login') }}" class="nav-mobile-link">Login</a>
    <a href="{{ route('register') }}" class="nav-mobile-link">Daftar Akun</a>
  @endauth

  {{-- Daftar Kerja disembunyikan untuk admin & pengemudi --}}
  @unless ($isAdmin || $isPengemudi)
    <a href="{{ route('pendaftaran') }}" class="btn-daftar-nav btn-daftar-mobile">Daftar Kerja</a>
  @endunless
</nav>

@unless ($isAdmin || $isPengemudi)
  <a href="{{ route('pendaftaran') }}" class="btn-daftar-nav btn-daftar-desktop">Daftar Kerja</a>
@endunless
    </div>
  </header>


  <!-- HERO -->
  <section class="hero-outer" id="beranda">
    <div class="wrap">

      <div class="hero-card">

        <div class="hero-left">
          <span class="hero-eyebrow">
            <i class="fa-solid fa-location-dot"></i> Rekrutmen Resmi · Pool Siliwangi Depok
          </span>

          <h1>Lowongan Pengemudi Bluebird Pool Depok</h1>

          <p>
            Bergabunglah bersama perusahaan transportasi terpercaya di Indonesia.
            Penempatan Pool Siliwangi Depok.
          </p>

          <div class="pill-row">
            <span class="pill"><i class="fa-solid fa-user-shield"></i> Perusahaan Terpercaya</span>
            <span class="pill"><i class="fa-solid fa-sack-dollar"></i> Penghasilan Menjanjikan</span>
            <span class="pill"><i class="fa-solid fa-heart-pulse"></i> Jaminan Kesehatan</span>
            <span class="pill"><i class="fa-solid fa-bed"></i> Fasilitas Mess</span>
            <span class="pill"><i class="fa-solid fa-chart-line"></i> Pendapatan Harian &amp; Bulanan</span>
          </div>

          <div class="hero-actions">
            @if ($isPengemudi)
              <a href="#testimoni" class="btn-primary">
                Isi Testimoni <i class="fa-solid fa-comment-dots"></i>
              </a>
            @elseif (! $isAdmin)
              <a href="{{ route('pendaftaran') }}" class="btn-primary">
                Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
              </a>
              <a href="{{ route('cek-status') }}" class="btn-secondary-hero">
                <i class="fa-solid fa-magnifying-glass"></i> Cek Status
              </a>
            @endif
          </div>
        </div>

        <div class="hero-right">
          <img src="{{ asset('assets/img/mobiltaxi.png') }}" alt="Mobil Bluebird" class="hero-car">
        </div>

      </div>
    </div>

    <div class="hero-bottom-fade"></div>
  </section>


  <!-- KEUNTUNGAN DAN PERSYARATAN -->
  <section id="syarat">
    <div class="wrap two-col">

      <div class="card-white reveal-left">
        <div class="card-head">
          <i class="fa-solid fa-table-cells"></i> Keuntungan Bergabung
        </div>

        <div class="content-with-icon">
          <div class="list-col">

            <div class="list-row">
              <span class="check-badge"><i class="fa-solid fa-check"></i></span>
              <span>Terdapat beasiswa anak</span>
            </div>

            <div class="list-row">
              <span class="check-badge"><i class="fa-solid fa-check"></i></span>
              <span>Terdapat jaminan kesehatan</span>
            </div>

            <div class="list-row">
              <span class="check-badge"><i class="fa-solid fa-check"></i></span>
              <span>Terdapat mess dengan loker barang</span>
            </div>

            <div class="list-row">
              <span class="check-badge"><i class="fa-solid fa-check"></i></span>
              <span>Penghasilan harian + bonus bulanan</span>
            </div>

            <div class="list-row">
              <span class="check-badge"><i class="fa-solid fa-check"></i></span>
              <span>Kendaraan siap pakai &amp; terawat</span>
            </div>

            <div class="list-row">
              <span class="check-badge"><i class="fa-solid fa-check"></i></span>
              <span>Pelatihan &amp; pembinaan profesional</span>
            </div>

            <div class="list-row">
              <span class="check-badge"><i class="fa-solid fa-check"></i></span>
              <span>Lingkungan kerja solid &amp; kekeluargaan</span>
            </div>

          </div>

          <div class="side-icon-circle">
            <i class="fa-solid fa-user"></i>
          </div>
        </div>
      </div>


      <div class="card-white reveal-right">
        <div class="card-head">
          <i class="fa-solid fa-users"></i> Persyaratan Pendaftaran
        </div>

        <div class="content-with-icon">
          <div class="list-col">

            <div class="list-row">
              <span class="check-badge blue"><i class="fa-solid fa-venus-mars"></i></span>
              <span>Pria / Wanita</span>
            </div>

            <div class="list-row">
              <span class="check-badge blue"><i class="fa-solid fa-id-card"></i></span>
              <span>Usia minimal 23 tahun</span>
            </div>

            <div class="list-row">
              <span class="check-badge blue"><i class="fa-solid fa-address-card"></i></span>
              <span>Memiliki KTP &amp; SIM A aktif</span>
            </div>

            <div class="list-row">
              <span class="check-badge blue"><i class="fa-solid fa-mobile-screen"></i></span>
              <span>HP Android min. RAM 4GB (Android 11+)</span>
            </div>

          </div>

          <div class="side-icon-circle">
            <i class="fa-solid fa-clipboard-list"></i>
          </div>
        </div>
      </div>

    </div>
  </section>


  <!-- FASILITAS -->
  <section id="fasilitas">
    <div class="wrap">

      <h2 class="section-title reveal">Fasilitas</h2>

      <div class="scroll-row-wrap">

        <button class="scroll-arrow scroll-arrow-left" id="fasilitasScrollLeft" aria-label="Geser ke kiri">
          <i class="fa-solid fa-chevron-left"></i>
        </button>

        <div class="scroll-row" id="fasilitasScrollRow">

          <!-- PARKIRAN -->
          <div class="card-white gallery-card reveal-scale" data-title="Area Parkiran Mobil">

            <h3><i class="fa-solid fa-car-side"></i> Area Parkiran Mobil</h3>

            <p>Kondisi armada selalu prima, bersih, dan siap pakai untuk mencari rezeki.</p>

            <div class="img-frame">
              <div class="img-track">
                <img src="{{ asset('assets/img/parkiran1.jpeg') }}" alt="Area Parkiran Mobil 1">
                <img src="{{ asset('assets/img/parkiran2.jpeg') }}" alt="Area Parkiran Mobil 2">
                <img src="{{ asset('assets/img/parkiran.jpeg') }}" alt="Area Parkiran Mobil 3">
              </div>

              <button type="button" class="arrow-btn arrow-left" aria-label="Foto sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
              </button>

              <button type="button" class="arrow-btn arrow-right" aria-label="Foto berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
              </button>

              <button type="button" class="zoom-btn" aria-label="Perbesar foto">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </button>

              <div class="img-dots"></div>
            </div>
          </div>


          <!-- MESS -->
          <div class="card-white gallery-card reveal-scale reveal-delay-1" data-title="Mess Pengemudi">

            <h3><i class="fa-solid fa-bed"></i> Mess Pengemudi</h3>

            <p>Fasilitas istirahat yang nyaman lengkap dengan loker penyimpanan barang pribadi.</p>

            <div class="img-frame">
              <div class="img-track">
                <img src="{{ asset('assets/img/mess.jpeg') }}" alt="Mess Pengemudi 1">
                <img src="{{ asset('assets/img/kamarmess.jpeg') }}" alt="Mess Pengemudi 2">
                <img src="{{ asset('assets/img/laundry.jpeg') }}" alt="Mess Pengemudi 3">
              </div>

              <button type="button" class="arrow-btn arrow-left" aria-label="Foto sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
              </button>

              <button type="button" class="arrow-btn arrow-right" aria-label="Foto berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
              </button>

              <button type="button" class="zoom-btn" aria-label="Perbesar foto">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </button>

              <div class="img-dots"></div>
            </div>
          </div>


          <!-- BENGKEL -->
          <div class="card-white gallery-card reveal-scale reveal-delay-2" data-title="Bengkel Internal">

            <h3><i class="fa-solid fa-screwdriver-wrench"></i> Bengkel Internal</h3>

            <p>Perawatan rutin ditangani langsung oleh mekanik profesional di dalam pool.</p>

            <div class="img-frame">
              <div class="img-track">
                <img src="{{ asset('assets/img/bengkel.jpeg') }}" alt="Bengkel Internal 1">
                <img src="{{ asset('assets/img/bengkel1.jpeg') }}" alt="Bengkel Internal 2">
                <img src="{{ asset('assets/img/bengkel2.jpeg') }}" alt="Bengkel Internal 3">
              </div>

              <button type="button" class="arrow-btn arrow-left" aria-label="Foto sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
              </button>

              <button type="button" class="arrow-btn arrow-right" aria-label="Foto berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
              </button>

              <button type="button" class="zoom-btn" aria-label="Perbesar foto">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </button>

              <div class="img-dots"></div>
            </div>
          </div>


          <!-- MOBIL -->
          <div class="card-white gallery-card reveal-scale reveal-delay-3" data-title="Mobil">

            <h3>
              <i class="fa-solid fa-car"></i> Mobil
              <span class="threeD-badge">
                <i class="fa-solid fa-cube"></i> 3D View
              </span>
            </h3>

            <p>
              Unit armada dilengkapi perawatan berkala dan perlengkapan standar
              untuk kenyamanan berkendara. Gerakkan kursor atau geser jari di atas
              foto untuk melihat efek 3D.
            </p>

            <div class="img-frame tilt-3d" id="mobil3dFrame">

              <div class="img-track">
                <img src="{{ asset('assets/img/mobilgas.png') }}" alt="Fasilitas Mobil 1">
                <img src="{{ asset('assets/img/mobil1.jpeg') }}" alt="Fasilitas Mobil 2">
                <img src="{{ asset('assets/img/mobil.jpeg') }}" alt="Fasilitas Mobil 3">
              </div>

              <div class="tilt-shine"></div>

              <button type="button" class="arrow-btn arrow-left" aria-label="Foto sebelumnya">
                <i class="fa-solid fa-chevron-left"></i>
              </button>

              <button type="button" class="arrow-btn arrow-right" aria-label="Foto berikutnya">
                <i class="fa-solid fa-chevron-right"></i>
              </button>

              <button type="button" class="zoom-btn" aria-label="Perbesar foto">
                <i class="fa-solid fa-magnifying-glass-plus"></i>
              </button>

              <div class="img-dots"></div>
            </div>
          </div>

        </div>

        <button class="scroll-arrow scroll-arrow-right" id="fasilitasScrollRight" aria-label="Geser ke kanan">
          <i class="fa-solid fa-chevron-right"></i>
        </button>

      </div>
    </div>
  </section>


  <!-- LIGHTBOX -->
  <div class="lightbox" id="updateLightbox">

    <button class="lightbox-close" id="lightboxClose" aria-label="Tutup">
      <i class="fa-solid fa-xmark"></i>
    </button>

    <button class="lightbox-arrow lightbox-arrow-left" id="lightboxPrev" aria-label="Sebelumnya">
      <i class="fa-solid fa-chevron-left"></i>
    </button>

    <img id="lightboxImg" src="" alt="">

    <button class="lightbox-arrow lightbox-arrow-right" id="lightboxNext" aria-label="Berikutnya">
      <i class="fa-solid fa-chevron-right"></i>
    </button>

    <div class="lightbox-caption" id="lightboxCaption"></div>
    <div class="lightbox-dots" id="lightboxDots"></div>

  </div>


  <!-- PROSES PENDAFTARAN -->
  <section id="proses-pendaftaran">
    <div class="wrap">

      <h2 class="section-title reveal">Proses Pendaftaran</h2>

      <p class="section-subtitle reveal">
        Cepat, mudah, dan transparan — ikuti 4 langkah berikut untuk bergabung bersama kami.
      </p>

      <div class="proses-cards">

        <div class="proses-card reveal-left">
          <div class="proses-img">
            <img src="{{ asset('assets/img/daftaronline.png') }}" alt="Daftar Online">
            <span class="proses-num">1</span>
          </div>

          <h4 class="proses-toggle">
            Daftar Online <i class="fa-solid fa-chevron-down proses-chevron"></i>
          </h4>

          <div class="proses-desc">
            <p>Isi formulir pendaftaran secara online melalui WhatsApp dengan melampirkan data diri singkat seperti
              nama, umur, dan domisili.</p>
          </div>
        </div>


        <div class="proses-card reveal-scale reveal-delay-1">
          <div class="proses-img">
            <img src="{{ asset('assets/img/interview.png') }}" alt="Interview">
            <span class="proses-num">2</span>
          </div>

          <h4 class="proses-toggle">
            Interview <i class="fa-solid fa-chevron-down proses-chevron"></i>
          </h4>

          <div class="proses-desc">
            <p>Sesi wawancara singkat dengan tim HR untuk mengenal lebih dekat pengalaman dan kesiapan Anda sebagai
              calon pengemudi.</p>
          </div>
        </div>


        <div class="proses-card reveal-scale reveal-delay-2">
          <div class="proses-img">
            <img src="{{ asset('assets/img/testdrive.png') }}" alt="Test Drive">
            <span class="proses-num">3</span>
          </div>

          <h4 class="proses-toggle">
            Test Drive <i class="fa-solid fa-chevron-down proses-chevron"></i>
          </h4>

          <div class="proses-desc">
            <p>Uji kemampuan mengemudi langsung di area pool untuk memastikan keterampilan dan kelayakan berkendara.</p>
          </div>
        </div>


        <div class="proses-card reveal-right reveal-delay-3">
          <div class="proses-img">
            <img src="{{ asset('assets/img/training.png') }}" alt="Training">
            <span class="proses-num">4</span>
          </div>

          <h4 class="proses-toggle">
            Training <i class="fa-solid fa-chevron-down proses-chevron"></i>
          </h4>

          <div class="proses-desc">
            <p>Pelatihan resmi dari perusahaan mengenai standar pelayanan, penggunaan aplikasi, dan aturan keselamatan
              berkendara.</p>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- FAQ SECTION -->
  <section id="faq" class="faq-section">

    <div class="container">
      <div class="section-heading">
        <h2>Pertanyaan yang Sering Diajukan</h2>
        <p>Temukan informasi seputar pendaftaran pengemudi Bluebird Pool Depok.</p>
      </div>

      <div class="faq-list">

        @forelse($faqs as $faq)
          <details class="faq-item">
            <summary>{{ $faq->pertanyaan }}</summary>
            <div class="faq-answer">
              {{ $faq->jawaban }}
            </div>
          </details>
        @empty
          <p>Informasi FAQ akan segera tersedia.</p>
        @endforelse

      </div>

      @if (auth()->check() && ! $isAdmin)
        <div class="public-form-card">
          <h3>Punya Pertanyaan Lain?</h3>
          <p class="public-form-desc">Ajukan pertanyaan Anda di bawah ini, tim admin akan menjawabnya.</p>

          @if (session('faq_success'))
            <div class="public-form-success">{{ session('faq_success') }}</div>
          @endif

          @if ($errors->faq->any())
            <div class="public-form-error">
              @foreach ($errors->faq->all() as $error)
                <div>{{ $error }}</div>
              @endforeach
            </div>
          @endif

          <form action="{{ route('faq.store') }}" method="POST" class="public-form">
            @csrf
            <label for="faq_pertanyaan">Pertanyaan Anda</label>
            <input
              id="faq_pertanyaan"
              type="text"
              name="pertanyaan"
              value="{{ $errors->faq->any() ? old('pertanyaan') : '' }}"
              placeholder="Contoh: Apakah tersedia mess untuk pengemudi baru?"
              required
            >
            <button type="submit" class="btn-primary">Kirim Pertanyaan</button>
          </form>

          @if ($myFaqs->isNotEmpty())
            <div class="my-faqs-wrap">
              <h4>Pertanyaan yang Anda Kirim</h4>
              @foreach ($myFaqs as $myFaq)
                <div class="my-faq-item">
                  <div class="my-faq-head">
                    <strong>{{ $myFaq->pertanyaan }}</strong>
                    @if (blank($myFaq->jawaban))
                      <span class="my-faq-badge pending">Menunggu Jawaban Admin</span>
                    @elseif ($myFaq->is_active)
                      <span class="my-faq-badge active">Dijawab &amp; Tampil di Website</span>
                    @else
                      <span class="my-faq-badge private">Dijawab Admin (Khusus Anda)</span>
                    @endif
                  </div>
                  @if (filled($myFaq->jawaban))
                    <p class="my-faq-answer">{{ $myFaq->jawaban }}</p>
                  @endif
                </div>
              @endforeach
            </div>
          @endif
        </div>
      @elseif (! $isAdmin)
        <div class="public-form-card" style="text-align:center;">
          <h3>Punya Pertanyaan Lain?</h3>
          <p class="public-form-desc" style="margin-bottom:0;">
            Silakan <strong>login terlebih dahulu</strong> untuk mengajukan pertanyaan kepada admin.
            <a href="{{ route('login') }}" style="color:#0875c9;font-weight:600;text-decoration:underline;">Login</a>
            atau
            <a href="{{ route('register') }}" style="color:#0875c9;font-weight:600;text-decoration:underline;">Daftar Akun</a>.
          </p>
        </div>
      @endif
    </div>

  </section>
  <!-- END FAQ SECTION -->


  <!-- TESTIMONI SECTION -->
  <section id="testimoni" class="testimoni-section">

    <div class="container">
      <div class="section-heading">
        <h2>Apa Kata Mereka?</h2>
        <p>Pengalaman para pengemudi Bluebird Pool Depok.</p>
      </div>

      <div class="testimoni-list">

        @forelse($testimonials as $testimonial)
          <article class="testimoni-card">
            <div class="testimoni-quote-icon">
              <i class="fa-solid fa-quote-left"></i>
            </div>

            <p class="testimoni-quote">
              “{{ $testimonial->isi_testimoni }}”
            </p>

            <div class="testimoni-author">
              @if($testimonial->foto)
                <img src="{{ asset('storage/' . $testimonial->foto) }}" alt="Foto {{ $testimonial->nama }}"
                  class="testimoni-photo">
              @else
                <div class="testimoni-avatar">
                  {{ mb_strtoupper(mb_substr($testimonial->nama, 0, 1)) }}
                </div>
              @endif

              <div class="testimoni-content">
                <h3>{{ $testimonial->nama }}</h3>
                <span>{{ $testimonial->jabatan }}</span>
              </div>
            </div>
          </article>
        @empty
          <p>Testimoni pengemudi akan segera tersedia.</p>
        @endforelse

      </div>

      @if ($isPengemudi)
        <div class="public-form-card" style="max-width:none;margin-top:32px;">
          <h3>Bagikan Pengalaman Anda</h3>
          <p class="public-form-desc">Silakan tulis pengalaman Anda sebagai pengemudi Bluebird Depok.</p>

          @if (session('testimonial_success'))
            <div class="public-form-success">{{ session('testimonial_success') }}</div>
          @endif

          @if ($errors->testimonial->any())
            <div class="public-form-error">
              @foreach ($errors->testimonial->all() as $error)
                <div>{{ $error }}</div>
              @endforeach
            </div>
          @endif

          <form action="{{ route('testimoni.store') }}" method="POST" enctype="multipart/form-data" class="public-form">
            @csrf
            <div class="public-form-grid">
              <div>
                <label for="testimoni_nama">Nama *</label>
                <input
                  id="testimoni_nama"
                  type="text"
                  name="nama"
                  value="{{ $errors->testimonial->any() ? old('nama') : auth()->user()->name }}"
                  placeholder="Masukkan nama Anda"
                  required
                >
              </div>

              <div>
                <label for="testimoni_jabatan">Jabatan / Status</label>
                <input
                  id="testimoni_jabatan"
                  type="text"
                  name="jabatan"
                  value="{{ $errors->testimonial->any() ? old('jabatan') : 'Pengemudi Bluebird' }}"
                  placeholder="Contoh: Pengemudi Bluebird"
                >
              </div>
            </div>

            <label for="testimoni_isi">Isi Testimoni *</label>
            <textarea
              id="testimoni_isi"
              name="isi_testimoni"
              placeholder="Ceritakan pengalaman Anda bergabung di Bluebird Pool Depok..."
              required
            >{{ $errors->testimonial->any() ? old('isi_testimoni') : '' }}</textarea>

            <label for="testimoni_foto">Foto (opsional, maksimal 2 MB)</label>
            <input id="testimoni_foto" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp">

            <button type="submit" class="btn-primary">Kirim Testimoni</button>
          </form>
        </div>
      @elseif (! $isAdmin)
        <div class="public-form-card" style="max-width:none;margin-top:32px;text-align:center;">
          <h3>Ingin Menulis Testimoni?</h3>
          <p class="public-form-desc" style="margin-bottom:0;">
            Testimoni hanya dapat diisi oleh akun <strong>Pengemudi Bluebird</strong> yang sudah login.
            <a href="{{ route('login') }}" style="color:#0875c9;font-weight:600;text-decoration:underline;">Login</a>
            atau
            <a href="{{ route('register') }}" style="color:#0875c9;font-weight:600;text-decoration:underline;">Daftar sebagai Pengemudi</a>.
          </p>
        </div>
      @endif
    </div>

  </section>
  <!-- END TESTIMONI SECTION -->


  <!-- LOKASI -->
  <section id="lokasi">
    <div class="wrap">

      <div class="card-white lokasi-card reveal-scale">

        <div class="lokasi-head">
          <i class="fa-solid fa-location-dot"></i> Lokasi Pool Depok
        </div>

        <div class="lokasi-addr">
          Jl. Siliwangi No.51, Pancoran Mas, Depok
        </div>

        <iframe class="map-frame"
          src="https://www.google.com/maps?q=Jl.+Siliwangi+No.51,+Pancoran+Mas,+Depok&output=embed" loading="lazy"
          referrerpolicy="no-referrer-when-downgrade" title="Peta lokasi Bluebird Pool Siliwangi Depok">
        </iframe>

      </div>
    </div>
  </section>


  @unless ($isAdmin || $isPengemudi)
  <!-- CTA PENDAFTARAN -->
  <section id="daftar">
    <div class="wrap">

      <div class="cta-banner reveal-rotate">

        <div class="cta-left">
          <i class="fa-solid fa-user-check avatar"></i>

          <div>
            <h3>Siap Bergabung dengan Bluebird?</h3>
            <p>Daftarkan diri Anda sekarang dan mulai perjalanan karir yang menjanjikan!</p>
          </div>
        </div>

        <a href="{{ route('pendaftaran') }}" class="btn-primary">
          Daftar Sekarang <i class="fa-solid fa-arrow-right"></i>
        </a>

      </div>
    </div>
  </section>
  @endunless


  <!-- FOOTER -->
  <footer class="site">
    <div class="wrap footer-grid">

      <div class="footer-col footer-brand">

        <div class="brand footer-logo">
          <img src="{{ asset('assets/img/logobluebird.png') }}" alt="Logo Bluebird">

          <div class="brand-text">
            <span class="brand-main">Bluebird</span>
            <span class="brand-sub">Group</span>
          </div>
        </div>

        <p>
          Bluebird Pool Siliwangi Depok adalah cabang operasional Bluebird Group
          untuk wilayah Depok dan sekitarnya, melayani penempatan, pelatihan,
          dan pembinaan pengemudi.
        </p>

      </div>


      <div class="footer-col">
        <h5>Bluebird Pool Siliwangi Depok</h5>

        <div class="footer-row">
          <i class="fa-solid fa-location-dot"></i>
          <span>Jl. Siliwangi No.51, Pancoran Mas, Depok, Jawa Barat</span>
        </div>

        <div class="footer-row">
          <i class="fa-solid fa-clock"></i>
          <span>Senin – Minggu, 08.00 – 17.00 WIB</span>
        </div>
      </div>


      <div class="footer-col">
        <h5>Kontak Kantor</h5>

        <div class="footer-row">
          <i class="fa-solid fa-phone"></i>
          <span id="footer-telp">0896-8273-3661</span>
        </div>

        <div class="footer-row">
          <i class="fa-brands fa-whatsapp"></i>
          <span>WhatsApp: <span id="footer-wa">0896-8273-3661</span></span>
        </div>

        <div class="footer-row">
          <i class="fa-solid fa-envelope"></i>
          <span>poolsiliwangidepok@gmail.com</span>
        </div>
      </div>

    </div>

    <div class="footer-bottom">
      &copy; {{ date('Y') }} Informasi Lowongan Kerja Pengemudi Bluebird Depok.
    </div>
  </footer>


  <!-- TIKTOK FLOATING BUTTON -->
  <a href="https://www.tiktok.com/@bluebirddepok" target="_blank" rel="noopener noreferrer"
    class="wa-float tiktok-float">

    <i class="fa-brands fa-tiktok"></i>
    Kunjungi TikTok Kami

  </a>


  <!-- JAVASCRIPT -->
  <script>

    // =====================================
    // KONFIGURASI WHATSAPP
    // =====================================

    const NOMOR_HP = "6289682733661";
    const FORMAT_HP = "0896-8273-3661";

    const PESAN_WA =
      "Saya ingin daftar menjadi Pengemudi Taxi Bluebird\n\n" +
      "Nama:\nUmur:\nDomisili:";


    document.addEventListener("DOMContentLoaded", () => {

      // UPDATE NOMOR KONTAK
      document.getElementById("footer-telp").textContent = FORMAT_HP;
      document.getElementById("footer-wa").textContent = FORMAT_HP;

      document.querySelectorAll(".wa-link").forEach(link => {
        link.href = `https://wa.me/${NOMOR_HP}?text=${encodeURIComponent(PESAN_WA)}`;
        link.target = "_blank";
        link.rel = "noopener noreferrer";
      });


      // =====================================
      // BURGER MENU
      // =====================================

      const burgerBtn = document.getElementById("burgerBtn");
      const mainNav = document.getElementById("mainNav");

      burgerBtn?.addEventListener("click", () => {
        const isOpen = mainNav.classList.toggle("open");
        burgerBtn.classList.toggle("active", isOpen);
        burgerBtn.setAttribute("aria-expanded", String(isOpen));
      });

      mainNav?.querySelectorAll("a").forEach(link => {
        link.addEventListener("click", () => {
          mainNav.classList.remove("open");
          burgerBtn?.classList.remove("active");
          burgerBtn?.setAttribute("aria-expanded", "false");
        });
      });

      // =====================================
      // DROPDOWN NAVBAR (ADMIN & PELAMAR)
      // =====================================
      function setupNavDropdown(btnId, menuId) {
        const btn = document.getElementById(btnId);
        const menu = document.getElementById(menuId);

        if (!btn || !menu) return;

        btn.addEventListener("click", event => {
          event.stopPropagation();
          const isOpen = menu.classList.toggle("open");
          btn.setAttribute("aria-expanded", String(isOpen));
        });

        document.addEventListener("click", event => {
          if (!menu.contains(event.target)) {
            menu.classList.remove("open");
            btn.setAttribute("aria-expanded", "false");
          }
        });

        document.addEventListener("keydown", event => {
          if (event.key === "Escape") {
            menu.classList.remove("open");
            btn.setAttribute("aria-expanded", "false");
          }
        });
      }

      setupNavDropdown("adminDropdownBtn", "adminDropdownMenu");
      setupNavDropdown("applicantDropdownBtn", "applicantDropdownMenu");
      setupNavDropdown("guestDropdownBtn", "guestDropdownMenu");


      // =====================================
      // LIGHTBOX
      // =====================================

      const lightbox = document.getElementById("updateLightbox");
      const lightboxImg = document.getElementById("lightboxImg");
      const lightboxCaption = document.getElementById("lightboxCaption");
      const lightboxDots = document.getElementById("lightboxDots");

      const lightboxPrev = document.getElementById("lightboxPrev");
      const lightboxNext = document.getElementById("lightboxNext");

      let lightboxImages = [];
      let lightboxIndex = 0;


      function renderLightbox() {
        if (!lightboxImages.length) return;

        const current = lightboxImages[lightboxIndex];

        lightboxImg.src = current.src;
        lightboxImg.alt = current.alt;
        lightboxCaption.textContent = current.title;

        [...lightboxDots.children].forEach((dot, index) => {
          dot.classList.toggle("active", index === lightboxIndex);
        });
      }


      function goToLightbox(index) {
        if (!lightboxImages.length) return;

        lightboxIndex =
          (index + lightboxImages.length) % lightboxImages.length;

        renderLightbox();
      }


      function openLightbox(images, startIndex, title) {
        lightboxImages = images.map(img => ({
          src: img.src,
          alt: img.alt || title,
          title
        }));

        lightboxIndex = startIndex;
        lightboxDots.replaceChildren();

        lightboxImages.forEach((_, index) => {
          const dot = document.createElement("span");

          dot.addEventListener("click", event => {
            event.stopPropagation();
            goToLightbox(index);
          });

          lightboxDots.appendChild(dot);
        });

        const showArrows = lightboxImages.length > 1;

        lightboxPrev.style.display = showArrows ? "flex" : "none";
        lightboxNext.style.display = showArrows ? "flex" : "none";

        renderLightbox();

        lightbox.classList.add("open");
        document.body.style.overflow = "hidden";
      }


      function closeLightbox() {
        lightbox.classList.remove("open");
        document.body.style.overflow = "";
      }


      lightboxPrev.addEventListener("click", event => {
        event.stopPropagation();
        goToLightbox(lightboxIndex - 1);
      });

      lightboxNext.addEventListener("click", event => {
        event.stopPropagation();
        goToLightbox(lightboxIndex + 1);
      });

      document.getElementById("lightboxClose")
        .addEventListener("click", closeLightbox);

      lightbox.addEventListener("click", event => {
        if (event.target === lightbox) closeLightbox();
      });


      // KEYBOARD LIGHTBOX
      document.addEventListener("keydown", event => {
        if (!lightbox.classList.contains("open")) return;

        if (event.key === "Escape") closeLightbox();
        if (event.key === "ArrowLeft") goToLightbox(lightboxIndex - 1);
        if (event.key === "ArrowRight") goToLightbox(lightboxIndex + 1);
      });


      // SWIPE LIGHTBOX
      let touchStartX = 0;

      lightboxImg.addEventListener("touchstart", event => {
        touchStartX = event.touches[0].clientX;
      }, {passive: true});

      lightboxImg.addEventListener("touchend", event => {
        const difference =
          event.changedTouches[0].clientX - touchStartX;

        if (Math.abs(difference) > 40) {
          goToLightbox(
            lightboxIndex + (difference < 0 ? 1 : -1)
          );
        }
      });



      // =====================================
      // CAROUSEL FOTO FASILITAS
      // Hanya bergerak melalui tombol panah
      // =====================================

      document.querySelectorAll(".img-frame").forEach(frame => {
        const track = frame.querySelector(".img-track");
        const images = track ? [...track.querySelectorAll("img")] : [];
        const dotsWrap = frame.querySelector(".img-dots");

        if (!track || !images.length) return;

        let index = 0;

        function updateCarousel() {
          track.style.transform = `translateX(-${index * 100}%)`;

          if (dotsWrap) {
            [...dotsWrap.children].forEach((dot, dotIndex) => {
              dot.classList.toggle("active", dotIndex === index);
            });
          }
        }

        function goTo(newIndex) {
          index = Math.max(0, Math.min(newIndex, images.length - 1));
          updateCarousel();
        }

        // Tombol foto berikutnya
        frame.querySelector(".arrow-right")?.addEventListener("click", () => {
          goTo(index + 1);
        });

        // Tombol foto sebelumnya
        frame.querySelector(".arrow-left")?.addEventListener("click", () => {
          goTo(index - 1);
        });

        // Tombol zoom
        frame.querySelector(".zoom-btn")?.addEventListener("click", event => {
          event.stopPropagation();

          const title =
            frame.closest(".gallery-card")?.dataset.title || "Fasilitas";

          openLightbox(images, index, title);
        });

        // Pastikan foto pertama ditampilkan
        updateCarousel();
      });

      // =====================================
      // SCROLL FASILITAS
      // =====================================

      const fasilitasRow =
        document.getElementById("fasilitasScrollRow");


      function scrollFasilitas(direction) {
        if (!fasilitasRow) return;

        const card = fasilitasRow.querySelector(".card-white");

        const cardWidth = card
          ? card.getBoundingClientRect().width + 24
          : 320;

        fasilitasRow.scrollBy({
          left: direction * cardWidth,
          behavior: "smooth"
        });
      }


      document.getElementById("fasilitasScrollLeft")
        ?.addEventListener("click", () => scrollFasilitas(-1));

      document.getElementById("fasilitasScrollRight")
        ?.addEventListener("click", () => scrollFasilitas(1));


      // =====================================
      // SCROLL REVEAL
      // =====================================

      const revealElements = document.querySelectorAll(
        ".reveal, .reveal-left, .reveal-right, .reveal-scale, .reveal-rotate"
      );


      if ("IntersectionObserver" in window) {

        const observer = new IntersectionObserver(entries => {

          entries.forEach(entry => {

            if (entry.isIntersecting) {
              entry.target.classList.add("is-visible");
            } else {
              entry.target.classList.remove("is-visible");
            }

          });

        }, {
          threshold: 0.15
        });

        revealElements.forEach(element => observer.observe(element));

      } else {
        revealElements.forEach(element => {
          element.classList.add("is-visible");
        });
      }


      // =====================================
      // ACCORDION PROSES PENDAFTARAN
      // =====================================

      document.querySelectorAll(".proses-toggle").forEach(title => {

        title.addEventListener("click", () => {

          const card = title.closest(".proses-card");

          card.classList.toggle("active");

        });

      });

    });

    window.addEventListener("pageshow", event => {
      if (event.persisted) {
        window.location.reload();
      }
    });

  </script>

</body>

</html>