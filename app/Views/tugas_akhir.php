<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Data Individu Tugas Akhir — Barlianor. Portofolio tugas akhir dan hasil penelitian semester 2026.">
  <title>Tugas Akhir — Portofolio Tugas</title>
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

  <header>
    <nav class="navbar" role="navigation" aria-label="Navigasi utama">
      <a href="<?= base_url('/') ?>" class="navbar__logo">
        <span class="navbar__logo-icon" aria-hidden="true">📂</span>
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

  <div class="marquee" aria-hidden="true">
    <div class="marquee__inner">
      TUGAS AKHIR &bull; DATA INDIVIDU &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; PORTOFOLIO TUGAS &bull;
      TUGAS AKHIR &bull; DATA INDIVIDU &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; PORTOFOLIO TUGAS &bull;
    </div>
  </div>

  <main>
    <section class="page-header reveal" aria-labelledby="page-title">
      <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke halaman utama daftar folder">← Kembali ke
        Folder</a>
      <h1 class="page-header__title" id="page-title">TUGAS AKHIR</h1>
      <p class="page-header__subtitle">Data Individu Tugas Akhir</p>
    </section>

    <section class="content-section" aria-label="Konten Tugas Akhir">

      <!-- ── a) PROFIL INDIVIDU ─── -->
      <article class="content-card reveal reveal-delay-1" id="profil-individu">
        <span class="content-card__label content-card__label--orange">Profil</span>
        <h2 class="content-card__title">Profil Individu</h2>
      </article>

      <!-- ── b) DATA PENELITIAN ─── -->
      <article class="content-card reveal reveal-delay-2" id="data-penelitian">
        <span class="content-card__label content-card__label--green">Data Penelitian</span>
        <h2 class="content-card__title">Data Penelitian</h2>
      </article>

      <!-- ── c) HASIL ANALISIS ─── -->
      <article class="content-card reveal reveal-delay-3" id="hasil-analisis">
        <span class="content-card__label content-card__label--purple">Analisis</span>
        <h2 class="content-card__title">Hasil Analisis</h2>
      </article>

      <!-- ── d) KESIMPULAN ─── -->
      <article class="content-card reveal reveal-delay-4" id="kesimpulan">
        <span class="content-card__label content-card__label--blue">Kesimpulan</span>
        <h2 class="content-card__title">Kesimpulan</h2>
        <div class="content-card__body">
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