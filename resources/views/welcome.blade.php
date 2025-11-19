<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Koperasi Tunas Inti</title>

    <!-- CSS FILES -->
    <!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/bootstrap-icons.css" rel="stylesheet">
    <link href="css/templatemo-kind-heart-charity.css" rel="stylesheet">

    <style>
      html {
        scroll-behavior: smooth;
      }

      /* Sembunyikan scrollbar tapi tetap bisa scroll */
      body {
        -ms-overflow-style: none;  /* IE and Edge */
        scrollbar-width: none;     /* Firefox */
      }

      body::-webkit-scrollbar {
        display: none;             /* Chrome, Safari, Opera */
      }
      .card-img-top {
  height: 180px;       /* Menyeragamkan tinggi gambar */
  object-fit: cover;   /* Biar gambar penuh dan tidak gepeng */
}

    </style>
  </head>

  <body id="section_1">
    <!-- HEADER -->
 <header class="site-header">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 col-12 d-flex flex-wrap">
        <a href="https://www.google.com/maps?q=6JX4+W5Q,+Jl.+Aie+Angek,+Padang+Belimbing,+Koto+Sani,+Kec.+X+Koto+Singkarak,+Kabupaten+Solok,+Sumatera+Barat+27312"
           target="_blank"
           class="d-flex me-4 mb-0 align-items-center text-white text-decoration-none">
          <i class="bi-geo-alt me-2"></i>
          Jorong Padang Belimbing, Koto Sani
        </a>
      </div>
    </div>
  </div>
</header>


    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg bg-light shadow-lg">
      <div class="container">
        <a class="navbar-brand" href="#section_1">
          <img src="images/logo.png" class="logo img-fluid" alt="Logo">
          <span>Koperasi Tunas Inti</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
          <span class="navbar-toggler-icon"></span>
        </button>

       <div class="collapse navbar-collapse" id="navbarNav">
  <ul class="navbar-nav ms-auto">
    <li class="nav-item">
      <a class="nav-link click-scroll" href="#section_1">Home</a>
    </li>
    <li class="nav-item">
      <a class="nav-link click-scroll" href="#about">About</a>
    </li>
    <li class="nav-item">
      <a class="nav-link click-scroll" href="#visi-misi">Visi & Misi</a>
    </li>
    <li class="nav-item">
      <a class="nav-link click-scroll" href="#contact">Contact</a>
    </li>
    <li class="nav-item ms-3">
      <a class="nav-link custom-btn custom-border-btn btn" href="{{ route('login') }}">Login</a>
    </li>
  </ul>
</div>

      </div>
    </nav>

  <!-- HOME SECTION -->
<section class="contact-section pt-3 pb-5 bg-light">

  <div class="container">
    <div class="row align-items-center">

      <!-- Teks di kiri -->
      <div class="col-lg-6 col-12 mb-4 mb-lg-0">
        <div class="custom-text-block pe-lg-4">
          <h1 class="mb-3 fw-bold" style="color: #1b5e20;">Selamat Datang di <span style="color: #43a047;">Koperasi Tunas Inti</span></h1>
          <h5 class="mb-4 text-dark">Bersama membangun ekonomi masyarakat yang kuat dan mandiri.</h5>
          <p class="text-dark" style="line-height: 1.8;">
            Koperasi Simpan Pinjam Padang Belimbing (KOPERNASTI), yang terletak di Desa Padang Belimbing, Kabupaten Solok, merupakan salah satu koperasi yang memiliki peran signifikan dalam mendukung perekonomian lokal.
          </p>
          <p class="text-dark" style="line-height: 1.8;">
            Koperasi ini telah menerima berbagai penghargaan dari pemerintah, termasuk pelatihan akuntansi dari Bupati Solok. Namun, tantangan seperti keterbatasan fasilitas dan sistem pencatatan masih perlu dibenahi.
          </p>

        </div>
      </div>

      <!-- Gambar di kanan -->
      <div class="col-lg-6 col-12 text-center">
        <img src="images/koperasi.jpg" alt="Koperasi Tunas Inti" class="img-fluid rounded-4 shadow" style="max-height: 400px;">
      </div>

    </div>
  </div>
</section>

<!-- ABOUT SECTION -->
<!-- Section About -->
<section id="about" class="contact-section pt-3 pb-5 bg-light">
  <div class="container">

    <!-- Judul Tentang Kami -->
    <div class="row mb-5">
      <div class="col-lg-12 text-center">
        <h2 class="mb-3 text-success fw-bold">Tentang Kami</h2>
        <p>Koperasi Tunas Inti adalah koperasi yang bergerak di bidang simpan pinjam dan membantu meningkatkan kesejahteraan ekonomi anggota di Jorong Padang Belimbing, Koto Sani.</p>
      </div>
    </div>

    <!-- Kegiatan Koperasi -->
    <div class="row g-4">
      <!-- Card 1 -->
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="images/kegiatan2.jpg" class="card-img-top" alt="Pemeriksaan Koperasi">
          <div class="card-body">
            <h5 class="card-title">Pemeriksaan Koperasi</h5>
            <p class="card-text">Tim pengawas dari Provinsi Sumatera Barat melakukan pemeriksaan rutin untuk memastikan transparansi dan kepatuhan koperasi terhadap peraturan.</p>
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="images/kegiatan6.jpg" class="card-img-top" alt="Kunjungan Sosialisasi">
          <div class="card-body">
            <h5 class="card-title">Kunjungan Sosialisasi</h5>
            <p class="card-text">Pengurus Koperasi Tunas Inti melakukan kunjungan ke Koperasi BKM-T Kota Solok dalam rangka sosialisasi dan berbagi pengalaman pengelolaan koperasi.</p>
          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="images/kegiatan5.jpg" class="card-img-top" alt="RAT Tahun 2025">
          <div class="card-body">
            <h5 class="card-title">RAT Tahun 2025</h5>
            <p class="card-text">Koperasi Tunas Inti menyelenggarakan Rapat Anggota Tahunan (RAT) tahun 2025 sebagai bentuk pertanggungjawaban pengurus kepada anggota.</p>
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
          <img src="images/kegiatan3.jpg" class="card-img-top" alt="Pelatihan Koperasi">
          <div class="card-body">
            <h5 class="card-title">Pelatihan Koperasi</h5>
            <p class="card-text">Undangan khusus bagi pengurus koperasi se-Kabupaten Solok untuk mengikuti pelatihan peningkatan kapasitas dan manajemen koperasi.</p>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>

<!-- Section Visi & Misi -->
<section id="visi-misi" class="pt-3 pb-5">
  <div class="container">
     <!-- Judul Tentang Kami -->
    <div class="row mb-5">
      <div class="col-lg-12 text-center">
        <h2 class="mb-3 text-success fw-bold">Visi & Misi</h2>
      </div>
    </div>
    <div class="row mt-5">

      <!-- Visi -->
      <div class="col-lg-6 mb-4">
        <div class="p-4 shadow-sm border-start border-4 border-success rounded">
          <h4 class="mb-3 text-success"><i class="fas fa-eye me-2"></i>Visi</h4>
          <p class="mb-0">Menjadikan koperasi sebagai pilar pembangunan yang mensejahterakan seluruh anggota khususnya dan masyarakat umumnya secara adil dan merata.</p>
        </div>
      </div>

      <!-- Misi -->
      <div class="col-lg-6">
        <div class="p-4 shadow-sm border-start border-4 border-success rounded">
          <h4 class="mb-3 text-success"><i class="fas fa-bullseye me-2"></i>Misi</h4>
          <ul class="list-unstyled mb-0">
            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Menyelenggarakan pelayanan prima kepada anggota sesuai jati diri koperasi.</li>
            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Mendukung anggota untuk menyelenggarakan kegiatan usaha dengan memanfaatkan SDA yang ada.</li>
            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Membantu pengusaha kecil dan menengah dalam mobilisasi permodalan.</li>
            <li class="mb-2"><i class="fas fa-check-circle text-success me-2"></i>Menjalin kerja sama usaha dengan berbagai pihak.</li>
            <li><i class="fas fa-check-circle text-success me-2"></i>Meningkatkan peran serta anggota koperasi ke arah yang lebih baik dan produktif.</li>
          </ul>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- CONTACT SECTION -->
<section id="contact" class="contact-section section-padding bg-light">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-8">
        <h2 class="mb-3 text-success fw-bold">Hubungi Kami</h2>
        <p class="text-muted">Silakan hubungi kami melalui informasi di bawah jika Anda memiliki pertanyaan atau ingin mengetahui lebih lanjut tentang Koperasi Tunas Inti.</p>
      </div>
    </div>

    <div class="row g-4 align-items-stretch">
      <!-- Informasi Kontak -->
      <div class="col-lg-4">
        <div class="bg-white p-4 shadow-sm rounded h-100">
          <h5 class="text-success mb-3">Informasi Kontak</h5>
          <p class="mb-2"><strong>Alamat:</strong><br>Jorong Padang Belimbing, Koto Sani, Kabupaten Solok, Sumatera Barat</p>
          <p class="mb-0"><strong>Telepon:</strong><br>
<a href="https://wa.me/6281374230799" class="text-decoration-none text-success">+62 813‑7423‑0799</a>

          </p>
        </div>
      </div>

      <!-- Google Maps -->
      <div class="col-lg-8">
        <div class="ratio ratio-16x9 shadow-sm rounded h-100">
          <iframe
            src="https://www.google.com/maps?q=6JX4+W5Q,+Jl.+Aie+Angek,+Padang+Belimbing,+Koto+Sani,+Kec.+X+Koto+Singkarak,+Kabupaten+Solok,+Sumatera+Barat+27312&output=embed"
            allowfullscreen=""
            loading="lazy"
            style="border:0;">
          </iframe>
        </div>
      </div>
    </div>
  </div>
</section>



    <!-- FOOTER -->
    <footer class="site-footer text-white py-4" style="background: linear-gradient(to right, #5ec9b3, #57c0a5);">
      <div class="container text-center">
        <small>&copy; 2025 Koperasi Tunas Inti. All rights reserved.</small>
      </div>
    </footer>

    <!-- JS FILES -->
    <script src="js/bootstrap.bundle.min.js"></script>
  </body>
</html>
