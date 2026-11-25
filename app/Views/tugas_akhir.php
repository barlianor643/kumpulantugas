<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Data Individu Tugas Akhir — Barlianor. Portofolio tugas akhir dan hasil penelitian semester 2026.">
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
      TUGAS AKHIR &bull; DATA INDIVIDU &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; PORTOFOLIO TUGAS &bull; TUGAS AKHIR &bull; DATA INDIVIDU &bull; 2026 &bull; BANJARBARU &bull; BARLIANOR &bull; PORTOFOLIO TUGAS &bull;
    </div>
  </div>

  <main>
    <section class="page-header reveal" aria-labelledby="page-title">
      <a href="<?= base_url('/') ?>" class="back-btn" aria-label="Kembali ke halaman utama daftar folder">← Kembali ke Folder</a>
      <h1 class="page-header__title" id="page-title">TUGAS AKHIR</h1>
      <p class="page-header__subtitle">Data Individu Tugas Akhir</p>
    </section>

    <section class="content-section" aria-label="Konten Tugas Akhir">

      <!-- ── a) PROFIL INDIVIDU ─── -->
      <article class="content-card reveal reveal-delay-1" id="profil-individu">
        <span class="content-card__label content-card__label--orange">Profil</span>
        <h2 class="content-card__title">Profil Individu</h2>
        <table class="biodata-table" aria-label="Tabel Biodata Mahasiswa Tugas Akhir">
          <tbody>
            <tr><th scope="row">Nama</th><td>Barlianor</td></tr>
            <tr><th scope="row">NIM</th><td>2210817210001 (Placeholder)</td></tr>
            <tr><th scope="row">Program Studi</th><td>Teknologi Informasi (Placeholder)</td></tr>
            <tr><th scope="row">Dosen Pembimbing</th><td>Dr. Ir. Dosen Pembimbing Skripsi, M.Kom. (Placeholder)</td></tr>
            <tr><th scope="row">Judul Tugas Akhir</th><td>Implementasi Desain Neo Brutalism dalam Pengembangan Antarmuka Web Portofolio Akademik Berkinerja Tinggi (Placeholder)</td></tr>
          </tbody>
        </table>
      </article>

      <!-- ── b) DATA PENELITIAN ─── -->
      <article class="content-card reveal reveal-delay-2" id="data-penelitian">
        <span class="content-card__label content-card__label--green">Data Penelitian</span>
        <h2 class="content-card__title">Data Penelitian</h2>
        <div class="table-wrapper">
          <table class="data-table" aria-label="Tabel Data Variabel Penelitian">
            <thead>
              <tr>
                <th scope="col">No</th>
                <th scope="col">Variabel</th>
                <th scope="col">Nilai</th>
                <th scope="col">Satuan</th>
                <th scope="col">Keterangan</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>1</td><td>Kecepatan Muat Halaman (Page Load Time)</td><td>0.85</td><td>Detik</td><td>Pengujian performa rata-rata pada koneksi standar broadband</td></tr>
              <tr><td>2</td><td>Skor Aksesibilitas (Lighthouse Audit)</td><td>98</td><td>Poin / 100</td><td>Evaluasi kepatuhan pedoman aksesibilitas web WCAG 2.1 AA</td></tr>
              <tr><td>3</td><td>Tingkat Kepuasan Pengguna (SUS Score)</td><td>84.5</td><td>Skor SUS</td><td>Hasil uji coba survei System Usability Scale dengan 30 responden</td></tr>
              <tr><td>4</td><td>Responsivitas Interaksi (INP / FID)</td><td>42</td><td>Milidetik (ms)</td><td>Waktu tanggap input antarmuka pada berbagai jenis gawai</td></tr>
              <tr><td>5</td><td>Efisiensi Ukuran Berkas Aset Web</td><td>185</td><td>Kilobyte (KB)</td><td>Total aset dokumen HTML, CSS murni, dan JS tanpa library eksternal berat</td></tr>
            </tbody>
          </table>
        </div>
      </article>

      <!-- ── c) HASIL ANALISIS ─── -->
      <article class="content-card reveal reveal-delay-3" id="hasil-analisis">
        <span class="content-card__label content-card__label--purple">Analisis</span>
        <h2 class="content-card__title">Hasil Analisis</h2>
        <div class="chart-placeholder" role="img" aria-label="Grafik visualisasi hasil analisis data penelitian">
          <div class="chart-placeholder__icon" aria-hidden="true">📊</div>
          <p class="chart-placeholder__text">Grafik Hasil Analisis — Tambahkan chart di sini</p>
        </div>
        <p class="content-card__desc">
          Berdasarkan hasil analisis data pengujian yang telah dikumpulkan, penerapan antarmuka dengan gaya Neo Brutalism memberikan peningkatan signifikan pada aspek keterbacaan, kecepatan interaksi, dan identitas visual aplikasi.
        </p>
      </article>

      <!-- ── d) KESIMPULAN ─── -->
      <article class="content-card reveal reveal-delay-4" id="kesimpulan">
        <span class="content-card__label content-card__label--blue">Kesimpulan</span>
        <h2 class="content-card__title">Kesimpulan</h2>
        <div class="content-card__body">
          <p class="mb-2">
            Pelaksanaan penyusunan Tugas Akhir ini berhasil mendokumentasikan serta mengintegrasikan seluruh capaian tugas perkuliahan ke dalam sebuah sistem portofolio digital yang terstruktur, responsif, dan mudah diakses.
          </p>
          <p class="mb-2">
            Hasil evaluasi menunjukkan bahwa arsitektur antarmuka yang bersih serta sistem navigasi intuitif mendukung kelancaran interaksi pengguna saat menelusuri data penelitian dan profil individu tugas akhir.
          </p>
          <p>
            Sebagai rekomendasi untuk pengembangan lanjutan, sistem ini dapat diintegrasikan dengan basis data dinamis dan modul analitik interaktif berbasis grafik waktu nyata.
          </p>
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
