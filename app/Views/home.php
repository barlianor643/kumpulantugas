<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Portofolio Tugas Kuliah Barlianor — Kumpulan tugas dari semester ke semester, 2026.">
  <title>Portofolio Tugas Saya — Barlianor</title>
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
        <li role="none"><a href="<?= base_url('/') ?>" class="navbar__link navbar__link--active"
            role="menuitem">Beranda</a></li>
        <li role="none"><a href="#folder-section" class="navbar__link" role="menuitem">Folder</a></li>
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
      BANJARBARU &bull; BARLIANOR &bull; KUMPULAN TUGAS &bull; PORTOFOLIO TUGAS &bull; 2026 &bull; BANJARBARU &bull;
    </div>
  </div>

  <!-- ═══ HERO SECTION ═══ -->
  <section class="hero" aria-label="Hero">
    <!-- Geometric decorations -->
    <div class="hero__deco hero__deco--1 hero__deco--star" aria-hidden="true">★</div>
    <div class="hero__deco hero__deco--2 hero__deco--circle" aria-hidden="true"></div>
    <div class="hero__deco hero__deco--3 hero__deco--zigzag" aria-hidden="true">⚡</div>
    <div class="hero__deco hero__deco--4 hero__deco--star" aria-hidden="true">✦</div>
    <div class="hero__deco hero__deco--5 hero__deco--zigzag" aria-hidden="true">〰</div>

    <div class="hero__inner">
      <div class="hero__content">
        <span class="hero__label">Kumpulan Tugas Saya</span>

        <h1 class="hero__title">
          FOLDER <span>TUGAS</span> SAYA
        </h1>

        <p class="hero__name">Barlianor</p>

        <span class="hero__badge">✦ 2026 ✦</span>
      </div>

      <div class="hero__photo-wrap">
        <figure class="hero__photo">
          <img src="<?= base_url('images/home/foto1.png') ?>" alt="Foto Barlianor">
        </figure>
      </div>
    </div>
  </section>

  <!-- ═══ MARQUEE STRIP (BOTTOM) ═══ -->
  <div class="marquee" aria-hidden="true" style="border-top: 4px solid #000; border-bottom: none;">
    <div class="marquee__inner" style="animation-direction: reverse;">
      ★ TUGAS KULIAH ★ BANJARBARU, KALIMANTAN SELATAN ★ PORTOFOLIO 2026 ★ TUGAS KULIAH ★ BANJARBARU, KALIMANTAN SELATAN
      ★ PORTOFOLIO 2026 ★ TUGAS KULIAH ★ BANJARBARU, KALIMANTAN SELATAN ★ PORTOFOLIO 2026 ★ TUGAS KULIAH ★ BANJARBARU,
      KALIMANTAN SELATAN ★
    </div>
  </div>

  <!-- ═══ FOLDER SECTION ═══ -->
  <main>
    <section class="section" id="folder-section" aria-label="Daftar Folder Tugas">
      <div class="section__header">
        <span class="section__label">Koleksi Tugas</span>
        <h2 class="section__title">Pilih Folder Dari 01 Sampai 05</h2>
      </div>

      <div class="folder-grid">

        <!-- ── FOLDER 01 ─── -->
        <article class="folder-card folder-card--1 reveal reveal-delay-1" id="folder-01">
          <span class="folder-card__number" aria-hidden="true">01</span>
          <span class="folder-card__badge">✦ Aktif</span>
          <h3 class="folder-card__title">Tugas 1</h3>
          <p class="folder-card__desc">Biodata lengkap, galeri foto, dan video presentasi diri.</p>
          <a href="<?= base_url('tugas1') ?>" class="folder-card__btn" aria-label="Buka folder tugas 1">
            Buka Folder →
          </a>
        </article>

        <!-- ── FOLDER 02 ─── -->
        <article class="folder-card folder-card--2 reveal reveal-delay-2" id="folder-02">
          <span class="folder-card__number" aria-hidden="true">02</span>
          <span class="folder-card__badge">✦ Aktif</span>
          <h3 class="folder-card__title">Tugas 2</h3>
          <p class="folder-card__desc">Google Form, spreadsheet response, dan analisis Data Studio.</p>
          <a href="<?= base_url('tugas2') ?>" class="folder-card__btn" aria-label="Buka folder tugas 2">
            Buka Folder →
          </a>
        </article>

        <!-- ── FOLDER 03 ─── -->
        <article class="folder-card folder-card--3 reveal reveal-delay-3" id="folder-03">
          <span class="folder-card__number" aria-hidden="true">03</span>
          <span class="folder-card__badge">✦ Aktif</span>
          <h3 class="folder-card__title">Tugas 3</h3>
          <p class="folder-card__desc">Google Form, spreadsheet response, dan analisis Data Studio.</p>
          <a href="<?= base_url('tugas3') ?>" class="folder-card__btn" aria-label="Buka folder tugas 3">
            Buka Folder →
          </a>
        </article>

        <!-- ── FOLDER 04 ─── -->
        <article class="folder-card folder-card--4 reveal reveal-delay-4" id="folder-04">
          <span class="folder-card__number" aria-hidden="true">04</span>
          <span class="folder-card__badge">✦ Aktif</span>
          <h3 class="folder-card__title">Tugas 4</h3>
          <p class="folder-card__desc">Buku tamu kelompok, agenda surat, notulen rapat, spreadsheet, dan Data Studio.
          </p>
          <a href="<?= base_url('tugas4') ?>" class="folder-card__btn" aria-label="Buka folder tugas 4">
            Buka Folder →
          </a>
        </article>

        <!-- ── FOLDER 05 (TUGAS AKHIR) ─── -->
        <article class="folder-card folder-card--5 reveal reveal-delay-5" id="folder-05">
          <div class="sticker" style="background: var(--purple);" aria-hidden="true">⭐</div>
          <span class="folder-card__number" aria-hidden="true">05</span>
          <span class="folder-card__badge">✦ Aktif</span>
          <h3 class="folder-card__title">Tugas Akhir</h3>
          <p class="folder-card__desc">Data individu tugas akhir — rangkuman akhir semester.</p>
          <a href="<?= base_url('tugas-akhir') ?>" class="folder-card__btn" aria-label="Buka folder tugas akhir">
            Buka Folder →
          </a>
        </article>

      </div>
    </section>
  </main>

  <!-- ═══ DECORATIVE ZIGZAG ═══ -->
  <div class="deco-zigzag" aria-hidden="true">▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼</div>

  <!-- ═══ FOOTER ═══ -->
  <footer class="footer">
    <p class="footer__text">
      Barlianor — <span>Portofolio Tugas</span> © <span data-year>2026</span>
    </p>
    <p class="footer__text mt-1">
      Banjarbaru, Kalimantan Selatan
    </p>
  </footer>

  <script src="<?= base_url('js/main.js') ?>"></script>
</body>

</html>