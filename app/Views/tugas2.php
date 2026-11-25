<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Tugas 2 — Demografi, Data Bank, dan Data Transaksi Keuangan. Portofolio Tugas Barlianor.">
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
      TUGAS 2 &bull; DEMOGRAFI &bull; DATA BANK &bull; DATA TRANSAKSI &bull; BARLIANOR &bull; PORTOFOLIO 2026 &bull; BANJARBARU &bull; TUGAS 2 &bull; DEMOGRAFI &bull; DATA BANK &bull; DATA TRANSAKSI &bull; BARLIANOR &bull; PORTOFOLIO 2026 &bull; BANJARBARU &bull;
    </div>
  </div>

  <div class="page-header">
    <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke folder">← Kembali ke Folder</a>
    <h1 class="page-header__title">TUGAS 2</h1>
    <p class="page-header__subtitle">Demografi, Data Bank, Data Transaksi</p>
  </div>

  <main class="content-section">

    <!-- ── SEKSI 1: DEMOGRAFI ── -->
    <section class="content-card reveal reveal-delay-1" aria-labelledby="section-demografi">
      <span class="content-card__label content-card__label--green">Demografi</span>
      <h2 class="content-card__title" id="section-demografi">Data Demografi Penduduk</h2>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Nama</th>
              <th scope="col">Usia</th>
              <th scope="col">Jenis Kelamin</th>
              <th scope="col">Kota</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>Ahmad Fauzi</td><td>24 Tahun</td><td>Laki-laki</td><td>Banjarbaru</td></tr>
            <tr><td>2</td><td>Siti Rahmawati</td><td>22 Tahun</td><td>Perempuan</td><td>Banjarmasin</td></tr>
            <tr><td>3</td><td>Muhammad Rizky Pratama</td><td>26 Tahun</td><td>Laki-laki</td><td>Martapura</td></tr>
            <tr><td>4</td><td>Nurul Hidayah</td><td>21 Tahun</td><td>Perempuan</td><td>Palangka Raya</td></tr>
            <tr><td>5</td><td>Budi Santoso</td><td>28 Tahun</td><td>Laki-laki</td><td>Balikpapan</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ── SEKSI 2: DATA BANK ── -->
    <section class="content-card reveal reveal-delay-2" aria-labelledby="section-bank">
      <span class="content-card__label content-card__label--blue">Data Bank</span>
      <h2 class="content-card__title" id="section-bank">Data Rekening Bank</h2>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Nama Bank</th>
              <th scope="col">Nomor Rekening</th>
              <th scope="col">Saldo</th>
              <th scope="col">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>Bank Mandiri</td><td>131-00-982145-2</td><td>Rp 15.450.000</td><td>Aktif</td></tr>
            <tr><td>2</td><td>Bank Central Asia (BCA)</td><td>783-054-9120</td><td>Rp 24.800.000</td><td>Aktif</td></tr>
            <tr><td>3</td><td>Bank Rakyat Indonesia (BRI)</td><td>0206-01-045612-50-8</td><td>Rp 8.750.000</td><td>Aktif</td></tr>
            <tr><td>4</td><td>Bank Negara Indonesia (BNI)</td><td>089-234-1189</td><td>Rp 12.300.000</td><td>Aktif</td></tr>
            <tr><td>5</td><td>Bank Syariah Indonesia (BSI)</td><td>714-889-2041</td><td>Rp 5.600.000</td><td>Aktif</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ── SEKSI 3: DATA TRANSAKSI ── -->
    <section class="content-card reveal reveal-delay-3" aria-labelledby="section-transaksi">
      <span class="content-card__label content-card__label--orange">Data Transaksi</span>
      <h2 class="content-card__title" id="section-transaksi">Data Transaksi Keuangan</h2>
      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th scope="col">No</th>
              <th scope="col">Tanggal</th>
              <th scope="col">Deskripsi</th>
              <th scope="col">Debit</th>
              <th scope="col">Kredit</th>
              <th scope="col">Saldo</th>
            </tr>
          </thead>
          <tbody>
            <tr><td>1</td><td>15/10/2026</td><td>Pembayaran SPP Kuliah Semester</td><td>-</td><td>Rp 3.500.000</td><td>Rp 21.300.000</td></tr>
            <tr><td>2</td><td>18/10/2026</td><td>Transfer Masuk Honor Proyek Web</td><td>Rp 5.000.000</td><td>-</td><td>Rp 26.300.000</td></tr>
            <tr><td>3</td><td>22/10/2026</td><td>Pembelian Buku &amp; Modul Pemrograman</td><td>-</td><td>Rp 450.000</td><td>Rp 25.850.000</td></tr>
            <tr><td>4</td><td>01/11/2026</td><td>Top Up Saldo E-Wallet &amp; Kuota Data</td><td>-</td><td>Rp 300.000</td><td>Rp 25.550.000</td></tr>
            <tr><td>5</td><td>10/11/2026</td><td>Transfer Masuk Beasiswa Prestasi</td><td>Rp 4.000.000</td><td>-</td><td>Rp 29.550.000</td></tr>
          </tbody>
        </table>
      </div>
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
