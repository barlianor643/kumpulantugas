<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Tugas 1: Biodata, Gallery, dan Video — Portofolio Tugas Barlianor.">
  <title>Tugas 1 — Portofolio Tugas</title>
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>
<body>

  <!-- ═══ NAVBAR ═══ -->
  <header>
    <nav class="navbar" role="navigation" aria-label="Navigasi utama">
      <a href="<?= base_url('/') ?>" class="navbar__logo">
        <span class="navbar__logo-icon">📂</span>
        Barlianor
      </a>
      <div class="nav-overlay" aria-hidden="true"></div>
      <ul class="navbar__links" id="navLinks" role="menubar">
        <li role="none"><a href="<?= base_url('/') ?>" class="navbar__link" role="menuitem">Beranda</a></li>
        <li role="none"><a href="<?= base_url('/#folder-section') ?>" class="navbar__link" role="menuitem">Folder</a></li>
      </ul>
      <button class="hamburger" aria-label="Buka menu navigasi" aria-expanded="false" aria-controls="navLinks">
        <span class="hamburger__line"></span>
        <span class="hamburger__line"></span>
        <span class="hamburger__line"></span>
      </button>
    </nav>
  </header>

  <!-- ═══ MARQUEE STRIP ═══ -->
  <div class="marquee" aria-hidden="true">
    <div class="marquee__inner">
      PORTOFOLIO TUGAS &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; KUMPULAN TUGAS &bull; PORTOFOLIO TUGAS &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; KUMPULAN TUGAS &bull; PORTOFOLIO TUGAS &bull; 2026 &bull; BANJARBARU &bull;
    </div>
  </div>

  <!-- ═══ MAIN CONTENT ═══ -->
  <main>
    <section class="page-header" aria-label="Kepala Halaman Tugas 1">
      <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke halaman folder">← Kembali ke Folder</a>
      <h1 class="page-header__title">TUGAS 1</h1>
      <p class="page-header__subtitle">Biodata, Gallery, Video</p>
    </section>

    <section class="content-section" aria-label="Konten Tugas 1">

      <!-- ── a) BIODATA ─── -->
      <article class="content-card reveal reveal-delay-1" id="biodata">
        <span class="content-card__label content-card__label--yellow">Biodata</span>
        <h2 class="content-card__title">Biodata Diri</h2>
        <table class="biodata-table" aria-label="Tabel Biodata Barlianor">
          <tbody>
            <tr><th scope="row">Nama</th><td>Barlianor</td></tr>
            <tr><th scope="row">Tempat/Tanggal Lahir</th><td>Banjarbaru, 15 Januari 2004</td></tr>
            <tr><th scope="row">Alamat</th><td>Banjarbaru, Kalimantan Selatan</td></tr>
            <tr><th scope="row">Jurusan</th><td>Teknik Informatika</td></tr>
            <tr><th scope="row">Hobi</th><td>Pemrograman &amp; Desain Grafis</td></tr>
            <tr><th scope="row">Email</th><td>placeholder@email.com</td></tr>
          </tbody>
        </table>
      </article>

      <!-- ── b) GALLERY ─── -->
      <article class="content-card reveal reveal-delay-2" id="gallery">
        <span class="content-card__label content-card__label--pink">Gallery</span>
        <h2 class="content-card__title">Galeri Foto</h2>
        <div class="gallery-grid">
          <figure class="gallery-item">
            <img src="https://placehold.co/400x300/FFD93D/000?text=Foto+1" alt="Foto Galeri 1" width="400" height="300" loading="lazy">
            <figcaption class="gallery-item__caption">Foto 1</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://placehold.co/400x300/FFD93D/000?text=Foto+2" alt="Foto Galeri 2" width="400" height="300" loading="lazy">
            <figcaption class="gallery-item__caption">Foto 2</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://placehold.co/400x300/FFD93D/000?text=Foto+3" alt="Foto Galeri 3" width="400" height="300" loading="lazy">
            <figcaption class="gallery-item__caption">Foto 3</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://placehold.co/400x300/FFD93D/000?text=Foto+4" alt="Foto Galeri 4" width="400" height="300" loading="lazy">
            <figcaption class="gallery-item__caption">Foto 4</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://placehold.co/400x300/FFD93D/000?text=Foto+5" alt="Foto Galeri 5" width="400" height="300" loading="lazy">
            <figcaption class="gallery-item__caption">Foto 5</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="https://placehold.co/400x300/FFD93D/000?text=Foto+6" alt="Foto Galeri 6" width="400" height="300" loading="lazy">
            <figcaption class="gallery-item__caption">Foto 6</figcaption>
          </figure>
        </div>
      </article>

      <!-- ── c) VIDEO ─── -->
      <article class="content-card reveal reveal-delay-3" id="video">
        <span class="content-card__label content-card__label--blue">Video</span>
        <h2 class="content-card__title">Video Dokumentasi</h2>
        <div class="video-wrapper">
          <iframe src="https://www.youtube.com/embed/dQw4w9WgXcQ" title="Video Presentasi Tugas 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy"></iframe>
        </div>
      </article>

    </section>
  </main>

  <div class="deco-zigzag" aria-hidden="true">▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼</div>

  <footer class="footer">
    <p class="footer__text">Barlianor — <span>Portofolio Tugas</span> © <span data-year>2026</span></p>
    <p class="footer__text mt-1">Banjarbaru, Kalimantan Selatan</p>
  </footer>

  <script src="<?= base_url('js/main.js') ?>"></script>
</body>
</html>
