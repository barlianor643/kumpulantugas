<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description"
    content="Tugas 4 — Buku Tamu Kelompok, Agenda Surat, Notulen Rapat, Spreadsheet, dan Data Studio. Portofolio Barlianor.">
  <title>Tugas 4 — Portofolio Tugas</title>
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
      TUGAS 4 &bull; BUKU TAMU &bull; AGENDA SURAT &bull; NOTULEN RAPAT &bull; SPREADSHEET &bull; DATA STUDIO &bull;
      BARLIANOR &bull; PORTOFOLIO 2026 &bull; TUGAS 4 &bull; BUKU TAMU &bull; AGENDA SURAT &bull; NOTULEN RAPAT &bull;
    </div>
  </div>

  <main>
    <div class="page-header">
      <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke halaman utama">← Kembali ke Folder</a>
      <h1 class="page-header__title">Tugas 4</h1>
      <p class="page-header__subtitle">Formulir Administrasi, Spreadsheet &amp; Data Studio</p>
    </div>

    <div class="content-section">

      <!-- ── SEKSI 1: 3 GOOGLE FORM SEJAJAR HORIZONTAL ── -->
      <section class="content-card reveal reveal-delay-1" aria-labelledby="section-forms">
        <span class="content-card__label content-card__label--green">Google Form</span>
        <h2 class="content-card__title" id="section-forms">Formulir Tugas 4</h2>

        <div class="form-grid-3">
          <!-- Form 1: Buku Tamu Kelompok -->
          <div class="form-grid-3__item">
            <h3 class="form-grid-3__title">Buku Tamu Kelompok</h3>
            <div class="form-embed">
              <iframe
                src="https://docs.google.com/forms/d/e/1FAIpQLSehdi1TF_CBCgmTb0beDG_qSSl6VgMkr6RezYVSHzO1_mAZ6w/viewform?embedded=true"
                title="Form Buku Tamu Kelompok" loading="lazy">
                Memuat formulir…
              </iframe>
            </div>
            <a href="https://forms.gle/hvvmCmrqERMfzTms7" target="_blank" rel="noopener noreferrer"
              class="folder-card__btn">
              Buka Form ↗
            </a>
          </div>

          <!-- Form 2: Agenda Surat -->
          <div class="form-grid-3__item">
            <h3 class="form-grid-3__title">Agenda Surat</h3>
            <div class="form-embed">
              <iframe
                src="https://docs.google.com/forms/d/e/1FAIpQLSfyf9_Co-cE4bEXTxC5rCa1a5p-GKFawhSj_EpU9-ejYO4bAQ/viewform?embedded=true"
                title="Form Agenda Surat" loading="lazy">
                Memuat formulir…
              </iframe>
            </div>
            <a href="https://forms.gle/KrpiBdKwNTduZVze6" target="_blank" rel="noopener noreferrer"
              class="folder-card__btn">
              Buka Form ↗
            </a>
          </div>

          <!-- Form 3: Notulen Rapat -->
          <div class="form-grid-3__item">
            <h3 class="form-grid-3__title">Notulen Rapat</h3>
            <div class="form-embed">
              <iframe
                src="https://docs.google.com/forms/d/e/1FAIpQLScBMntX_YoYqvRK1M17wfVZ6d_2WN9phfPWU4k4IUqSQwVg2g/viewform?embedded=true"
                title="Form Notulen Rapat" loading="lazy">
                Memuat formulir…
              </iframe>
            </div>
            <a href="https://forms.gle/ceMuwm7gDMfE5JEfA" target="_blank" rel="noopener noreferrer"
              class="folder-card__btn">
              Buka Form ↗
            </a>
          </div>
        </div>
      </section>

      <!-- ── SEKSI 2: SPREADSHEET RESPONSE ── -->
      <section class="content-card reveal reveal-delay-2" aria-labelledby="section-spreadsheet">
        <span class="content-card__label content-card__label--blue">Spreadsheet</span>
        <h2 class="content-card__title" id="section-spreadsheet">Spreadsheet Response</h2>
        <div class="form-embed">
          <iframe src="https://docs.google.com/spreadsheets/d/1mWQRo1rwbLKTFl8EIO0aBYcxVe3_39hGtpbrhJaeuEI/preview"
            title="Spreadsheet Response Tugas 4" loading="lazy">
            Memuat spreadsheet…
          </iframe>
        </div>
        <a href="https://docs.google.com/spreadsheets/d/1mWQRo1rwbLKTFl8EIO0aBYcxVe3_39hGtpbrhJaeuEI/edit?usp=sharing"
          target="_blank" rel="noopener noreferrer" class="folder-card__btn">
          Buka Spreadsheet ↗
        </a>
      </section>

      <!-- ── SEKSI 3: ANALISIS DATA (DATA STUDIO / LOOKER STUDIO) ── -->
      <section class="content-card reveal reveal-delay-3" aria-labelledby="section-datastudio">
        <span class="content-card__label content-card__label--yellow">Data Studio</span>
        <h2 class="content-card__title" id="section-datastudio">Analisis Data — Data Studio</h2>
          <div class="form-embed">
            <iframe src="https://lookerstudio.google.com/embed/reporting/99b298df-6ed2-41d4-8dea-a968dc00565c"
              title="Analisis Data Data Studio Tugas 4" allowfullscreen
              sandbox="allow-storage-access-by-user-activation allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"
              loading="lazy">
              Memuat laporan Data Studio…
            </iframe>
          </div>
          <a href="https://datastudio.google.com/reporting/99b298df-6ed2-41d4-8dea-a968dc00565c" target="_blank"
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