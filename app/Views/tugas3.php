<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Tugas 3: Google Form dan Sub-folder Lainnya — Portofolio Tugas Barlianor 2026.">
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
        <li role="none"><a href="<?= base_url('/#folder-section') ?>" class="navbar__link" role="menuitem">Folder</a></li>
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
      TUGAS 3 &bull; GOOGLE FORM &bull; SUB-FOLDER LAINNYA &bull; BARLIANOR &bull; PORTOFOLIO 2026 &bull; BANJARBARU &bull; TUGAS 3 &bull; GOOGLE FORM &bull; SUB-FOLDER LAINNYA &bull; BARLIANOR &bull; PORTOFOLIO 2026 &bull; BANJARBARU &bull;
    </div>
  </div>

  <main>
    <header class="page-header reveal">
      <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke Folder">← Kembali ke Folder</a>
      <h1 class="page-header__title">TUGAS 3</h1>
      <p class="page-header__subtitle">Google Form &amp; Sub-folder Lainnya</p>
    </header>

    <div class="content-section">

      <!-- ── Section A: Google Form ── -->
      <section class="content-card reveal reveal-delay-1" aria-labelledby="form-card-title">
        <span class="content-card__label content-card__label--pink">Google Form</span>
        <h2 class="content-card__title" id="form-card-title">Google Form</h2>
        <div class="form-embed">
          <iframe
            src="https://docs.google.com/forms/d/e/PLACEHOLDER_FORM_ID/viewform?embedded=true"
            title="Google Form Tugas"
            width="640"
            height="600"
            loading="lazy">
            Memuat formulir…
          </iframe>
        </div>
        <p style="font-family: var(--font-mono); font-size: 0.85rem; font-weight: 500; background: var(--bg-cream); border: var(--border); padding: 0.75rem 1rem; margin-top: 1rem; display: inline-block;">Ganti URL iframe di atas dengan link Google Form Anda.</p>
      </section>

      <!-- ── Section B: Sub-folder Lainnya ── -->
      <section class="content-card reveal reveal-delay-2" aria-labelledby="subfolder-card-title">
        <span class="content-card__label content-card__label--purple">Sub-folder</span>
        <h2 class="content-card__title" id="subfolder-card-title">Sub-folder Lainnya</h2>
        <div class="subfolder-list">
          <article class="subfolder-item">
            <div class="subfolder-item__icon" aria-hidden="true" style="background: var(--yellow);">📋</div>
            <div class="subfolder-item__content">
              <h3 class="subfolder-item__title">Formulir Tambahan</h3>
              <p class="subfolder-item__desc">Kumpulan instrumen survei kuesioner dan kuis evaluasi materi.</p>
            </div>
          </article>
          <article class="subfolder-item">
            <div class="subfolder-item__icon" aria-hidden="true" style="background: var(--cyan);">📊</div>
            <div class="subfolder-item__content">
              <h3 class="subfolder-item__title">Data Responden</h3>
              <p class="subfolder-item__desc">Tabel rekapitulasi masukan data dan rekam respons responden survei.</p>
            </div>
          </article>
          <article class="subfolder-item">
            <div class="subfolder-item__icon" aria-hidden="true" style="background: var(--green);">📝</div>
            <div class="subfolder-item__content">
              <h3 class="subfolder-item__title">Analisis Hasil</h3>
              <p class="subfolder-item__desc">Ringkasan hasil olah data statistik dan diagram temuan kuesioner.</p>
            </div>
          </article>
          <article class="subfolder-item">
            <div class="subfolder-item__icon" aria-hidden="true" style="background: var(--orange);">📁</div>
            <div class="subfolder-item__content">
              <h3 class="subfolder-item__title">Dokumentasi</h3>
              <p class="subfolder-item__desc">Arsip bukti pengisian form, petunjuk pengerjaan, dan berkas pendukung.</p>
            </div>
          </article>
        </div>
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
