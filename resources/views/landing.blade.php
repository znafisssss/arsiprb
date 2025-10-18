<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Rumah BUMN Sidoarjo — Arsip & Event Pelatihan</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
  <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <meta name="author" content="znafisss">
  <meta name="description" content="Rumah BUMN Sidoarjo - Arsip Digital & Dokumentasi Kegiatan Pelatihan">
  <meta name="keywords" content="Rumah BUMN Sidoarjo, Arsip Digital, Pelatihan UMKM, Event Kegiatan, Dokumentasi Pelatihan, Sidoarjo, UMKM, Kolaborasi UMKM">
  <meta name="robots" content="index, follow">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" type="image/png">


</head>
<body>

<!-- 🌐 Navbar Modern -->
<nav class="navbar navbar-expand-lg navbar-light fixed-top modern-navbar shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
        <!-- Logo & Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('landing') }}">
            <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" alt="Logo" width="36" height="36" class="rounded-circle">
            <span class="fw-semibold text-primary">Rumah BUMN Sidoarjo</span>
        </a>

        <!-- Toggle Button -->
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
            <ul class="navbar-nav align-items-center gap-lg-3">
                <li class="nav-item">
                    <a class="nav-link active" href="{{ route('landing') }}">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#events">Event</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#tentang">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#faq">FAQ</a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary rounded-pill px-3 py-1 ms-lg-2" href="{{ route('login') }}">Masuk</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

  <!-- 💙 Header -->
<header class="header-section text-center text-white d-flex flex-column justify-content-center align-items-center" data-aos="fade-down">
  <div class="overlay"></div>
  <div class="content">
    <h1 class="fw-bold">Rumah BUMN Sidoarjo</h1>
    <p class="lead mb-0">Arsip Digital & Dokumentasi Kegiatan Pelatihan</p>
  </div>
</header>
  <div class="container my-5">

    <!-- 🔍 Pencarian & Filter -->
    <div class="search-bar mb-5" data-aos="fade-up">
      <form method="GET" action="{{ route('landing') }}" class="d-flex justify-content-center flex-wrap gap-2">
        <input type="text" name="search" value="{{ request('search') }}" 
               class="form-control flex-grow-1" placeholder="🔎 Cari event berdasarkan judul, pemateri, atau lokasi...">

        <select name="category" class="form-select filter-select" onchange="this.form.submit()">
          <option value="">Semua Kategori</option>
          @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>
                  {{ $cat->name }}
              </option>
          @endforeach
        </select>

        <button type="submit" class="btn btn-primary px-4">Cari</button>
      </form>
    </div>

     <!-- ✅ BAGIAN INI DI TARUH DI BAWAH HEADER / DI ATAS PENCARIAN -->
  <!-- ========================================================= -->
 <section id="arsip" class="py-5 bg-light">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold text-primary">
        <i class="bi bi-archive"></i> Arsip & Pelatihan Terbaru
      </h2>
      <p class="text-muted">
        Dokumentasi dan materi pelatihan dari kegiatan Rumah BUMN Sidoarjo
      </p>
      <hr class="w-25 mx-auto text-primary opacity-50">
    </div>

    @if(isset($archives) && $archives->count() > 0)
      <div class="row g-4">
        @foreach ($archives as $archive)
          <div class="col-md-4 col-sm-6">
            <div class="card border-0 shadow-sm h-100 rounded-4 hover-card">
              <div class="card-img-top-wrapper">
                @if($archive->documentation)
                  <img src="{{ asset('storage/'.$archive->documentation) }}" 
                       class="card-img-top rounded-top-4" 
                       alt="{{ $archive->title }}" 
                       style="height: 200px; object-fit: cover;">
                @elseif($archive->event && $archive->event->poster)
                  <img src="{{ asset('storage/'.$archive->event->poster) }}" 
                       class="card-img-top rounded-top-4" 
                       alt="{{ $archive->title }}" 
                       style="height: 200px; object-fit: cover;">
                @else
                  <img src="https://placehold.co/600x400?text=Arsip+{{ urlencode($archive->title) }}" 
                       class="card-img-top rounded-top-4" 
                       alt="{{ $archive->title }}" 
                       style="height: 200px; object-fit: cover;">
                @endif
              </div>
              <div class="card-body">
                <h5 class="card-title fw-semibold text-primary">{{ $archive->title }}</h5>
                <p class="text-muted small mb-3">
                  <i class="bi bi-calendar-event"></i> 
                  @if($archive->event)
                    {{ \Carbon\Carbon::parse($archive->event->date_start)->format('d M Y') }}
                  @else
                    {{ \Carbon\Carbon::parse($archive->created_at)->format('d M Y') }}
                  @endif
                </p>
                <a href="{{ route('admin.archives.show', $archive->id) }}" 
                   class="stretched-link text-decoration-none fw-semibold text-dark">
                  Lihat Detail <i class="bi bi-arrow-right-short"></i>
                </a>
              </div>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <div class="text-center py-5">
        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076549.png" width="100" alt="No Data">
        <h5 class="mt-3 text-muted">Belum ada arsip atau pelatihan yang tersedia.</h5>
      </div>
    @endif
  </div>
</section>

  <!-- ========================================================= -->

    <!-- 🗂️ Daftar Event -->
    <section id="events" class="py-5">
      <div class="container">
        <div class="text-center mb-5">
          <h2 class="fw-bold text-primary">
            <i class="bi bi-calendar-event"></i> Event & Kegiatan Terbaru
          </h2>
          <p class="text-muted">
            Ikuti berbagai event dan kegiatan menarik dari Rumah BUMN Sidoarjo
          </p>
          <hr class="w-25 mx-auto text-primary opacity-50">
        </div>

        <div class="row g-4">
          @forelse ($events as $event)
              <div class="col-md-4" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                  <div class="card event-card">
                      @if ($event->poster)
                          <img src="{{ asset('storage/' . $event->poster) }}" alt="{{ $event->title }}" class="event-image">
                      @else
                          <img src="https://placehold.co/600x400?text=Event+{{ urlencode($event->title) }}" alt="No Image" class="event-image">
                      @endif
                      <div class="card-body">
                          <h5>{{ $event->title }}</h5>
                          <p class="event-meta mb-2">
                              📅 {{ \Carbon\Carbon::parse($event->date_start)->format('d M Y') }} <br>
                              📍 {{ $event->location ?? 'Lokasi belum ditentukan' }}
                          </p>
                          <p class="text-truncate">{{ $event->description }}</p>
                          <a href="{{ route('events.show', $event->id) }}" class="btn btn-outline-primary btn-sm rounded-pill mt-2">
                              Lihat Detail
                          </a>
                      </div>
                  </div>
              </div>
          @empty
              <div class="text-center py-5" data-aos="fade-up">
                  <h5 class="text-muted">Tidak ada event yang ditemukan.</h5>
              </div>
          @endforelse
        </div>
      </div>
    </section>

<!-- =========================================================
     <!-- =========================================================
     ✳️ SECTION: Tentang Rumah BUMN Sidoarjo (dengan Carousel)
     ========================================================= -->
<section id="tentang" class="py-5">
  <div class="container">
    <div class="row align-items-center g-5">

      <!-- 🖼️ Kolom Carousel Gambar -->
      <div class="col-md-6">
        <div id="tentangCarousel" class="carousel slide shadow-sm rounded-4" data-bs-ride="carousel">
          <div class="carousel-inner rounded-4">
            
            <!-- Slide 1 -->
            <div class="carousel-item active">
              <img src="https://images.openai.com/static-rsc-1/v7B4JFqVFMnbFDbc7kmfepinIzU14-Y4x2DlGi3CSyA3W2j3Rr2VUM46j_hxYUKbnMJOcyLHHI3rT4UAq6JoiLXS_491LsjBsg2kttDQfy1jDWwNFOHJYGX9r59yO0b5LqEM5oXyZetn7MtktwmQFw" 
                   class="d-block w-100 rounded-4"
                   alt="Workshop Digital UMKM"
                   style="object-fit: cover; height: 330px;">
            </div>

            <!-- Slide 2 -->
            <div class="carousel-item">
              <img src="https://images.openai.com/static-rsc-1/gcVHzUUP3BXTcfOi4MfPYibybJMWo-nRoZ2PZA8Erq6utLqO3dRZw7ONewIuGeVVQt0h9Dq7tkfKvrdidnlE-hdnDZSx6TTdaHCrViWk2Mt9rwWS5ZZSqcUXLSVulAp94OOykulD4qd5JpMbOdiLXw" 
                   class="d-block w-100 rounded-4"
                   alt="Pelatihan UMKM"
                   style="object-fit: cover; height: 330px;">
            </div>

            <!-- Slide 3 -->
            <div class="carousel-item">
              <img src="https://images.openai.com/static-rsc-1/56qjmZ1tzjlrcJBm0-uLZfeKFMxlv2XvefxqE0cfRpSgcg--u6Q9JWXpLYiwLO94AqYDcVZ2ntxnbyUN3RkQ73hpcatQnUIYciyyZY1bIhAeQ04lPJXqtoFiVEUChi23FCT2hwFnkItJ2HnvSxteRA" 
                   class="d-block w-100 rounded-4"
                   alt="Acara UMKM Surabaya"
                   style="object-fit: cover; height: 330px;">
            </div>

          </div>

          <!-- 🔘 Tombol Navigasi -->
          <button class="carousel-control-prev" type="button" data-bs-target="#tentangCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Sebelumnya</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#tentangCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Berikutnya</span>
          </button>
        </div>
      </div>

      <!-- 📝 Kolom Teks -->
      <div class="col-md-6">
        <h2 class="fw-bold text-primary mb-3 text-center">Tentang Rumah BUMN Sidoarjo</h2>
        <p class="text-muted" style="text-align: justify;">
          <strong>Rumah BUMN Sidoarjo</strong> merupakan wadah kolaborasi dan pemberdayaan bagi pelaku UMKM di wilayah Sidoarjo.
          Melalui berbagai program pelatihan, pendampingan, dan pengarsipan digital kegiatan, Rumah BUMN berkomitmen untuk
          meningkatkan daya saing UMKM agar mampu tumbuh dan berinovasi di era digital.
        </p>
        <p class="text-muted" style="text-align: justify;">
          Website ini dikembangkan untuk mempermudah akses terhadap arsip pelatihan, dokumentasi kegiatan, dan informasi event
          yang diselenggarakan, sehingga transparansi dan kolaborasi antar pelaku UMKM dapat terjaga dengan baik.
        </p>
        <div class="text-center">
          <a href="#kontak" class="btn btn-primary rounded-pill px-4 mt-3">
            Hubungi Kami
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 🌀 Auto-slide carousel -->
<script>
  const carousel = document.querySelector('#tentangCarousel');
  const carouselInstance = new bootstrap.Carousel(carousel, {
    interval: 3000, // 3 detik antar slide
    ride: 'carousel'
  });
</script>

  <!-- 🔹 FAQ Section -->
  <section class="faq-section">
    <div class="container">
      <h2 class="faq-title">Pertanyaan yang Sering Muncul</h2>
      <div class="accordion" id="faqAccordion">

        <div class="accordion-item mb-2">
          <h2 class="accordion-header">
            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
              Bagaimana cara mengunggah arsip baru?
            </button>
          </h2>
          <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Admin dapat mengunggah arsip baru melalui menu <b>Dashboard → Tambah Arsip</b> setelah login.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-2">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
              Siapa yang dapat mengakses data arsip?
            </button>
          </h2>
          <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Data arsip hanya dapat diakses oleh pengguna dengan peran <b>Admin</b>, sedangkan pengunjung hanya bisa melihat arsip yang dipublikasikan.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-2">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
              Apakah arsip dapat diunduh?
            </button>
          </h2>
          <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Ya, pengunjung dapat mengunduh file arsip yang tersedia di halaman publik apabila admin memberikan izin unduh.
            </div>
          </div>
        </div>

        <div class="accordion-item mb-2">
          <h2 class="accordion-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
              Bagaimana jika lupa password admin?
            </button>
          </h2>
          <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
            <div class="accordion-body">
              Silakan hubungi tim teknis Rumah BUMN Sidoarjo untuk melakukan reset akun admin.
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


<!-- ========================================================= -->
<section id="kontak" class="py-5 bg-light">
  <div class="container">
    <h2 class="fw-bold text-center mb-5 text-primary">Kontak & Lokasi</h2>

    <div class="row align-items-start">
      
     <!-- 📞 Kontak Kami -->
<div class="col-md-6 mb-4">
  <h4 class="fw-bold text-primary mb-4 text-center">Kontak Kami</h4>

  <!-- 📍 Info Kontak -->
  <ul class="list-unstyled text-start ms-4">
    <li class="mb-3 d-flex align-items-center">
      <i class="bi bi-geo-alt-fill me-2 fs-5 text-dark"></i>
      <span class="text-muted">Jl. Raya Ponti No.5, Lemahputro, Sidoarjo, Jawa Timur</span>
    </li>
    <li class="mb-3 d-flex align-items-center">
      <i class="bi bi-telephone-fill me-2 fs-5 text-dark"></i>
      <span class="text-muted">(+62) 812-3456-7890</span>
    </li>
    <li class="mb-3 d-flex align-items-center">
      <i class="bi bi-envelope-fill me-2 fs-5 text-dark"></i>
      <span class="text-muted">info@rumahbumnsidoarjo.id</span>
    </li>
  </ul>

  <!-- 🌐 Sosial Media -->
  <div class="d-flex justify-content-start gap-3 ms-4 mt-4 social-icons">
    <a href="https://www.instagram.com/rumahbumnsidoarjo" target="_blank" title="Instagram">
      <i class="bi bi-instagram"></i>
    </a>
    <a href="https://www.facebook.com/rumahbumnsidoarjo" target="_blank" title="Facebook">
      <i class="bi bi-facebook"></i>
    </a>
    <a href="https://wa.me/6281234567890" target="_blank" title="WhatsApp">
      <i class="bi bi-whatsapp"></i>
    </a>
    <a href="https://www.tiktok.com/@rumahbumnsidoarjo" target="_blank" title="TikTok">
      <i class="bi bi-tiktok"></i>
    </a>
    <a href="mailto:info@rumahbumnsidoarjo.id" title="Email">
      <i class="bi bi-envelope"></i>
    </a>
  </div>
</div>


      <!-- 🗺️ Lokasi (Google Maps) -->
      <div class="col-md-6 mb-4">
        <h4 class="fw-bold text-primary mb-3 text-center ">Lokasi Kami</h4>
        <div class="ratio ratio-16x9 rounded shadow-sm">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3956.594763496784!2d112.724!3d-7.450!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fbe2a8d58a87%3A0x68418b4530c6b6f7!2sRumah%20BUMN%20Sidoarjo!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
            width="100%" height="300" style="border:0; border-radius: 10px;" allowfullscreen="" loading="lazy">
          </iframe>
        </div>
      </div>

    </div>
  </div>
</section>

     <!-- ⚙️ FOOTER -->
     <!-- ========================================================= --> 
<footer class="text-center text-white py-3 mt-5" style="background-color: #004aad;">
  &copy; {{ date('Y') }} Rumah BUMN Sidoarjo — <span class="fw-semibold">Sistem Arsip Digital & Pelatihan</span>
  <br>
  <small>Developed by nafisbgt</small>
</footer>

<!-- 🔗 Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>AOS.init();</script>
</body>
</html>
