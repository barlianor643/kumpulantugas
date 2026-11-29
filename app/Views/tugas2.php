<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Tugas 2 — Google Form dan Spreadsheet Response. Portofolio Tugas Barlianor.">
  <title>Tugas 2 — Portofolio Tugas</title>
  <link rel="stylesheet" href="<?= base_url('css/style.css') ?>">
</head>

<body>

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

  <div class="marquee" aria-hidden="true">
    <div class="marquee__inner">
      TUGAS 2 &bull; GOOGLE FORM &bull; SPREADSHEET RESPONSE &bull; DATA STUDIO &bull; BARLIANOR &bull; PORTOFOLIO 2026
      &bull; BANJARBARU &bull; TUGAS 2 &bull; GOOGLE FORM &bull; SPREADSHEET RESPONSE &bull; DATA STUDIO &bull;
      BARLIANOR &bull; PORTOFOLIO 2026 &bull; BANJARBARU &bull;
    </div>
  </div>

  <div class="page-header">
    <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke folder">← Kembali ke Folder</a>
    <h1 class="page-header__title">TUGAS 2</h1>
    <p class="page-header__subtitle">Google Form, Spreadsheet Response &amp; Data Studio</p>
  </div>

  <main class="content-section">

    <!-- ── SEKSI 1: GOOGLE FORM ── -->
    <section class="content-card reveal reveal-delay-1" aria-labelledby="section-gform">
      <span class="content-card__label content-card__label--blue">Google Form</span>
      <h2 class="content-card__title" id="section-gform">Formulir Google Form</h2>
      <div class="form-embed">
        <iframe
          src="https://docs.google.com/forms/d/e/1FAIpQLScWZ32GQunuoXwFD_7QiAWb6UNpC0mz0rFDzS0jA-6vS0Mh8g/viewform?embedded=true"
          title="Google Form Tugas 2" loading="lazy">
          Memuat formulir…
        </iframe>
      </div>
      <a href="https://forms.gle/FNWuBFJwhkdupw4T6" target="_blank" rel="noopener noreferrer" class="folder-card__btn">
        Buka Google Form ↗
      </a>
    </section>

    <!-- ── SEKSI 2: SPREADSHEET RESPONSE ── -->
    <section class="content-card reveal reveal-delay-2" aria-labelledby="section-spreadsheet">
      <span class="content-card__label content-card__label--green">Spreadsheet</span>
      <h2 class="content-card__title" id="section-spreadsheet">Spreadsheet Response</h2>
      <div class="form-embed">
        <iframe src="https://docs.google.com/spreadsheets/d/1YUPkMtn26e7DzgCx6hyDnLXoVBOUIab6aXvvGXGVWU8/preview"
          title="Spreadsheet Response Tugas 2" loading="lazy">
          Memuat spreadsheet…
        </iframe>
      </div>
      <a href="https://docs.google.com/spreadsheets/d/1YUPkMtn26e7DzgCx6hyDnLXoVBOUIab6aXvvGXGVWU8/edit?usp=sharing"
        target="_blank" rel="noopener noreferrer" class="folder-card__btn">
        Buka Spreadsheet ↗
      </a>
    </section>

    <!-- ── SEKSI 3: ANALISIS DATA (DATA STUDIO) ── -->
    <section class="content-card reveal reveal-delay-3" aria-labelledby="section-looker">
      <span class="content-card__label content-card__label--orange">Data Studio</span>
      <h2 class="content-card__title" id="section-looker">Analisis Data Studio</h2>
      <div class="form-embed">
        <iframe src="https://lookerstudio.google.com/embed/reporting/f8bc1a11-86b0-4195-8eed-3fdfb0da4bd4"
          title="Analisis Data Studio Tugas 2" allowfullscreen
          sandbox="allow-storage-access-by-user-activation allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"
          loading="lazy">
          Memuat laporan Data Studio…
        </iframe>
      </div>
      <a href="https://datastudio.google.com/reporting/f8bc1a11-86b0-4195-8eed-3fdfb0da4bd4" target="_blank"
        rel="noopener noreferrer" class="folder-card__btn">
        Buka Data Studio ↗
      </a>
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