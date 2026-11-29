<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Tugas 3 — Google Form dan Spreadsheet Response. Portofolio Tugas Barlianor 2026.">
  <title>Tugas 3 — Portofolio Tugas</title>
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
      TUGAS 3 &bull; GOOGLE FORM &bull; SPREADSHEET RESPONSE &bull; DATA STUDIO &bull; BARLIANOR &bull; PORTOFOLIO 2026
      &bull; BANJARBARU &bull; TUGAS 3 &bull; GOOGLE FORM &bull; SPREADSHEET RESPONSE &bull; DATA STUDIO &bull;
      BARLIANOR &bull; PORTOFOLIO 2026 &bull; BANJARBARU &bull;
    </div>
  </div>

  <main>
    <header class="page-header reveal">
      <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke Folder">← Kembali ke Folder</a>
      <h1 class="page-header__title">TUGAS 3</h1>
      <p class="page-header__subtitle">Google Form, Spreadsheet Response &amp; Data Studio</p>
    </header>

    <div class="content-section">

      <!-- ── Section A: Google Form ── -->
      <section class="content-card reveal reveal-delay-1" aria-labelledby="form-card-title">
        <span class="content-card__label content-card__label--pink">Google Form</span>
        <h2 class="content-card__title" id="form-card-title">Formulir Google Form</h2>
        <div class="form-embed">
          <iframe
            src="https://docs.google.com/forms/d/e/1FAIpQLScY6IFOIo26zuNNhXlVGnT9l5wfxlphXqgDFMKiX0j-Qpp8YA/viewform?embedded=true"
            title="Google Form Tugas 3" loading="lazy">
            Memuat formulir…
          </iframe>
        </div>
        <a href="https://forms.gle/LbKM7ZGUgKH3g8wbA" target="_blank" rel="noopener noreferrer"
          class="folder-card__btn">
          Buka Google Form ↗
        </a>
      </section>

      <!-- ── Section B: Spreadsheet Response ── -->
      <section class="content-card reveal reveal-delay-2" aria-labelledby="spreadsheet-card-title">
        <span class="content-card__label content-card__label--purple">Spreadsheet</span>
        <h2 class="content-card__title" id="spreadsheet-card-title">Spreadsheet Response</h2>
        <div class="form-embed">
          <iframe src="https://docs.google.com/spreadsheets/d/1oCq8vMBYvoPsn9wtES7bW4pt-oakrHXycEFMSKfsLCs/preview"
            title="Spreadsheet Response Tugas 3" loading="lazy">
            Memuat spreadsheet…
          </iframe>
        </div>
        <a href="https://docs.google.com/spreadsheets/d/1oCq8vMBYvoPsn9wtES7bW4pt-oakrHXycEFMSKfsLCs/edit?usp=sharing"
          target="_blank" rel="noopener noreferrer" class="folder-card__btn">
          Buka Spreadsheet ↗
        </a>
      </section>

      <!-- ── Section C: Analisis Data (Data Studio) ── -->
      <section class="content-card reveal reveal-delay-3" aria-labelledby="looker-card-title">
        <span class="content-card__label content-card__label--yellow">Data Studio</span>
        <h2 class="content-card__title" id="looker-card-title">Analisis Data Studio</h2>
        <div class="form-embed">
          <iframe src="https://lookerstudio.google.com/embed/reporting/05de0147-15fe-4591-ba62-e53aa9008b47"
            title="Analisis Data Studio Tugas 3" allowfullscreen
            sandbox="allow-storage-access-by-user-activation allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"
            loading="lazy">
            Memuat laporan Data Studio…
          </iframe>
        </div>
        <a href="https://datastudio.google.com/reporting/05de0147-15fe-4591-ba62-e53aa9008b47" target="_blank"
          rel="noopener noreferrer" class="folder-card__btn">
          Buka Data Studio ↗
        </a>
      </section>

    </div>
  </main>

  <div class="deco-zigzag" aria-hidden="true">▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼ ▲ ▼</div>

  <footer class="footer">
    <p class="footer__text">Barlianor — <span>Portofolio Tugas</span> © <span data-year>2026</span></p>
    <p class="footer__text mt-1">Banjarbaru, Kalimantan Selatan</p>
  </footer>

  <script src="<?= base_url('js/main.js') ?>"></script>
</body>

</html>