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
        <li role="none"><a href="<?= base_url('/#folder-section') ?>" class="navbar__link" role="menuitem">Folder</a>
        </li>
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
      PORTOFOLIO TUGAS &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; KUMPULAN TUGAS &bull; PORTOFOLIO TUGAS
      &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; KUMPULAN TUGAS &bull; PORTOFOLIO TUGAS &bull; 2026 &bull;
      BANJARBARU &bull;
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
        <div class="biodata-layout">
          <div class="biodata-photo">
            <img src="<?= base_url('images/tugas1/foto0.png') ?>" alt="Foto Profil Barlianor" loading="lazy">
          </div>
          <div class="biodata-table-wrap">
            <table class="biodata-table" aria-label="Tabel Biodata Barlianor">
              <tbody>
                <tr>
                  <th scope="row">Nama</th>
                  <td>Barlianor</td>
                </tr>
                <tr>
                  <th scope="row">Tempat/Tanggal Lahir</th>
                  <td>Banjarmasin, 19 Januari 2006</td>
                </tr>
                <tr>
                  <th scope="row">Alamat</th>
                  <td>Sinar Baru, JL. H. Muhammad Yunus, Rantau Badauh, Kalimantan Selatan</td>
                </tr>
                <tr>
                  <th scope="row">Universitas</th>
                  <td>Lambung Mangkurat</td>
                </tr>
                <tr>
                  <th scope="row">Fakultas</th>
                  <td>Perikanan & Ilmu Kelautan</td>
                </tr>
                <tr>
                  <th scope="row">Jurusan</th>
                  <td>Sosial Ekonomi Perikanan</td>
                </tr>
                <tr>
                  <th scope="row">Hobi</th>
                  <td>Futsal, Badminton, & Tenis Meja</td>
                </tr>
                <tr>
                  <th scope="row">Email</th>
                  <td>barlianor643@gmail.com</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </article>

      <!-- ── b) GALLERY ─── -->
      <article class="content-card reveal reveal-delay-2" id="gallery">
        <span class="content-card__label content-card__label--pink">Gallery</span>
        <h2 class="content-card__title">Galeri Foto</h2>
        <div class="gallery-grid">
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto1.png') ?>" alt="Foto Galeri 1" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+1'">
            <figcaption class="gallery-item__caption">Foto 1</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto2.png') ?>" alt="Foto Galeri 2" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+2'">
            <figcaption class="gallery-item__caption">Foto 2</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto3.png') ?>" alt="Foto Galeri 3" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+3'">
            <figcaption class="gallery-item__caption">Foto 3</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto4.png') ?>" alt="Foto Galeri 4" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+4'">
            <figcaption class="gallery-item__caption">Foto 4</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto5.jpg') ?>" alt="Foto Galeri 5" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+5'">
            <figcaption class="gallery-item__caption">Foto 5</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto6.jpg') ?>" alt="Foto Galeri 6" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+6'">
            <figcaption class="gallery-item__caption">Foto 6</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto6.jpg') ?>" alt="Foto Galeri 6" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+7'">
            <figcaption class="gallery-item__caption">Foto 7</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto6.jpg') ?>" alt="Foto Galeri 6" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+8'">
            <figcaption class="gallery-item__caption">Foto 8</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto6.jpg') ?>" alt="Foto Galeri 6" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+9'">
            <figcaption class="gallery-item__caption">Foto 9</figcaption>
          </figure>
          <figure class="gallery-item">
            <img src="<?= base_url('images/tugas1/foto6.jpg') ?>" alt="Foto Galeri 6" width="400" height="300"
              loading="lazy" onerror="this.src='https://placehold.co/400x300/FFD93D/000?text=Foto+10'">
            <figcaption class="gallery-item__caption">Foto 10</figcaption>
          </figure>
        </div>
      </article>

      <!-- ── c) VIDEO ─── -->
      <article class="content-card reveal reveal-delay-3" id="video">
        <span class="content-card__label content-card__label--blue">Video</span>
        <h2 class="content-card__title">Video Dokumentasi</h2>
        <div class="video-wrapper">
          <video controls preload="metadata"
            style="position:absolute; top:0; left:0; width:100%; height:100%; object-fit:contain; background:#000;">
            <source src="<?= base_url('videos/tugas1/video1.mp4') ?>" type="video/mp4">
            Browser Anda tidak mendukung tag video
          </video>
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