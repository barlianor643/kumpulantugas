<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Tugas 4 — Sajian Data dalam bentuk tabel dan visualisasi. Portofolio Barlianor.">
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
      PORTOFOLIO TUGAS &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; KUMPULAN TUGAS &bull; PORTOFOLIO TUGAS &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; KUMPULAN TUGAS &bull;
    </div>
  </div>

  <main>
    <div class="page-header">
      <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke halaman utama">← Kembali ke Folder</a>
      <h1 class="page-header__title">Tugas 4</h1>
      <p class="page-header__subtitle">Sajian Data</p>
    </div>

    <div class="content-section">

      <!-- ── TABEL DATA ── -->
      <section class="content-card reveal" aria-label="Tabel data">
        <span class="content-card__label content-card__label--green">📊 Tabel Data</span>
        <h2 class="content-card__title">Data Statistik</h2>
        <div class="table-wrapper">
          <table class="data-table">
            <thead>
              <tr>
                <th>No</th>
                <th>Kategori</th>
                <th>Nilai 2024</th>
                <th>Nilai 2025</th>
                <th>Perubahan (%)</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>1</td><td>Pendapatan Daerah</td><td>Rp 450 M</td><td>Rp 520 M</td><td>+15.6%</td></tr>
              <tr><td>2</td><td>Jumlah Penduduk</td><td>265.000</td><td>272.000</td><td>+2.6%</td></tr>
              <tr><td>3</td><td>Tingkat Pendidikan</td><td>78.5%</td><td>82.3%</td><td>+4.8%</td></tr>
              <tr><td>4</td><td>Angka Pengangguran</td><td>6.2%</td><td>5.1%</td><td>-1.1%</td></tr>
              <tr><td>5</td><td>Investasi Masuk</td><td>Rp 120 M</td><td>Rp 185 M</td><td>+54.2%</td></tr>
            </tbody>
          </table>
        </div>
      </section>

      <!-- ── VISUALISASI DATA ── -->
      <section class="content-card reveal" aria-label="Visualisasi data">
        <span class="content-card__label content-card__label--yellow">📈 Visualisasi</span>
        <h2 class="content-card__title">Visualisasi Data</h2>
        <div class="chart-placeholder">
          <div class="chart-placeholder__icon">📊</div>
          <p class="chart-placeholder__text">Grafik Batang — Tambahkan chart di sini</p>
        </div>
        <div class="chart-placeholder">
          <div class="chart-placeholder__icon">📈</div>
          <p class="chart-placeholder__text">Grafik Garis — Tambahkan chart di sini</p>
        </div>
        <p style="font-family: var(--font-mono); font-size: 0.8rem; color: var(--dark); margin-top: 0.75rem;">
          Anda bisa menggunakan library seperti Chart.js atau memasukkan gambar grafik di sini.
        </p>
      </section>

      <!-- ── RINGKASAN ── -->
      <section class="content-card reveal" aria-label="Ringkasan">
        <span class="content-card__label content-card__label--blue">📋 Ringkasan</span>
        <h2 class="content-card__title">Ringkasan Data</h2>
        <p style="line-height: 1.8; margin-bottom: 1rem;">
          Berdasarkan data yang dikumpulkan, terdapat beberapa temuan penting yang dapat
          digunakan sebagai dasar analisis lebih lanjut. Data menunjukkan tren positif
          pada sebagian besar indikator yang diamati.
        </p>
        <ul style="list-style: disc; padding-left: 1.5rem; line-height: 2;">
          <li><strong>Pendapatan daerah</strong> meningkat sebesar 15.6% dibanding tahun sebelumnya.</li>
          <li><strong>Tingkat pendidikan</strong> mengalami peningkatan signifikan sebesar 4.8%.</li>
          <li><strong>Angka pengangguran</strong> berhasil ditekan turun 1.1%.</li>
          <li><strong>Investasi masuk</strong> melonjak lebih dari 54%, menunjukkan iklim usaha yang kondusif.</li>
        </ul>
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
