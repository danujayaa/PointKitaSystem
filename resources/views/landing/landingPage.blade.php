<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>PointKita — Kelola Bisnis Tanpa Ribet</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body>

<div class="bg-blob blob-1"></div>
<div class="bg-blob blob-2"></div>

<!-- ─── NAVBAR ─── -->
<nav>
  <div class="logo">
    <span class="logo-dot"></span>
    PointKita
  </div>
  <div class="nav-links">
    <a href="#fitur">Fitur</a>
    <a href="#harga">Harga</a>
    <a href="#tentang">Tentang</a>
  </div>
  <div class="nav-btn">
    <a href="/login" class="btn btn-login">Masuk</a>
    <a href="/register" class="btn btn-daftar">Daftar Gratis</a>
  </div>
</nav>

<!-- ─── HERO ─── -->
<section class="hero-wrapper">

  <div class="eyebrow">
    <span class="eyebrow-dot"></span>
    Sistem POS Modern untuk UMKM Indonesia
  </div>

  <h1 class="hero-title">
    PointKita Hadir untuk Mengelola Bisnis <em>Tanpa Ribet</em>
  </h1>

  <p class="hero-desc">
    Kelola bisnis Anda lebih mudah dengan sistem POS yang cepat, akurat, dan
    terintegrasi. Pantau penjualan, kontrol stok, dan tingkatkan keuntungan
    dalam satu dashboard sederhana.
  </p>

  <div class="hero-cta">
    <a href="/register" class="btn-cta-primary">
      Mulai Gratis Sekarang
      <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2.2">
        <path d="M2 7h10M8 3l4 4-4 4"/>
      </svg>
    </a>
    <a href="#fitur" class="btn-cta-secondary">
      <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2">
        <circle cx="7" cy="7" r="5.5"/><path d="M5.5 7l1.5 1.5 2-2.5"/>
      </svg>
      Lihat Demo
    </a>
  </div>

  <div class="trust-row">
    <div class="trust-avatars">
      <div class="trust-avatar ta1">AR</div>
      <div class="trust-avatar ta2">BS</div>
      <div class="trust-avatar ta3">CW</div>
      <div class="trust-avatar ta4">DN</div>
    </div>
    <span class="trust-stars">★★★★★</span>
    <span>Dipercaya <strong>2.000+</strong> pemilik usaha</span>
  </div>

  <!-- Image Frame -->
  <div class="hero-image-frame" style="position:relative">

    <div class="frame-bar">
      <div class="frame-dot fd1"></div>
      <div class="frame-dot fd2"></div>
      <div class="frame-dot fd3"></div>
    </div>
    <img src="{{ asset('img/dashboard.png') }}" alt="PointKita Dashboard Preview">
  </div>

</section>

<!-- ─── FEATURE STRIP ─── -->
<div class="feature-strip">
  <div class="strip-item">
    <div class="strip-icon">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#3B6D11" stroke-width="1.8">
        <path d="M3 8l3 3 7-6"/>
      </svg>
    </div>
    Tanpa biaya setup
  </div>
  <div class="strip-item">
    <div class="strip-icon">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#3B6D11" stroke-width="1.8">
        <circle cx="8" cy="8" r="6.5"/>
        <path d="M8 5v3l2 2"/>
      </svg>
    </div>
    Laporan real-time
  </div>
  <div class="strip-item">
    <div class="strip-icon">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#3B6D11" stroke-width="1.8">
        <rect x="2" y="3" width="12" height="10" rx="2"/>
        <path d="M5 7h6M5 10h4"/>
      </svg>
    </div>
    Struk digital otomatis
  </div>
  <div class="strip-item">
    <div class="strip-icon">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#3B6D11" stroke-width="1.8">
        <path d="M8 2a5 5 0 015 5c0 3.5-5 9-5 9S3 10.5 3 7a5 5 0 015-5z"/>
        <circle cx="8" cy="7" r="1.5"/>
      </svg>
    </div>
    Multi-cabang
  </div>
  <div class="strip-item">
    <div class="strip-icon">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#3B6D11" stroke-width="1.8">
        <path d="M13 3H3a1 1 0 00-1 1v2l6 4 6-4V4a1 1 0 00-1-1zM2 6v7a1 1 0 001 1h10a1 1 0 001-1V6"/>
      </svg>
    </div>
    Support 24/7
  </div>
</div>

<!-- ─── FEATURES ─── -->
<section class="features-section" id="fitur">
  <div class="section-eyebrow">Fitur Unggulan</div>
  <h2 class="section-title">Semua yang Anda Butuhkan, dalam Satu Tempat</h2>

  <div class="features-grid">

    <div class="feature-card featured">
      <div class="feat-icon">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="white" stroke-width="1.7">
          <rect x="2" y="3" width="18" height="16" rx="3"/>
          <path d="M2 8h18M7 3v5M15 3v5"/>
        </svg>
      </div>
      <div class="feat-title">Dashboard Pintar</div>
      <div class="feat-desc">Pantau pemasukan, pengeluaran, dan tren penjualan secara langsung dalam satu tampilan yang bersih dan mudah dipahami.</div>
    </div>

    <div class="feature-card">
      <div class="feat-icon">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#3B6D11" stroke-width="1.7">
          <path d="M3 3h2.5l2.5 11h10l2-7H7"/>
          <circle cx="9" cy="19" r="1.5"/>
          <circle cx="17" cy="19" r="1.5"/>
        </svg>
      </div>
      <div class="feat-title">Kasir Cepat</div>
      <div class="feat-desc">Proses transaksi dalam hitungan detik. Dukung pembayaran tunai, QRIS, dan transfer bank tanpa hambatan.</div>
    </div>

    <div class="feature-card">
      <div class="feat-icon">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#3B6D11" stroke-width="1.7">
          <path d="M4 17V8l7-5 7 5v9"/>
          <rect x="8" y="12" width="6" height="5" rx="1"/>
        </svg>
      </div>
      <div class="feat-title">Kontrol Stok</div>
      <div class="feat-desc">Notifikasi otomatis saat stok hampir habis. Kelola inventori dengan mudah tanpa takut kehabisan di waktu sibuk.</div>
    </div>

    <div class="feature-card">
      <div class="feat-icon">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#3B6D11" stroke-width="1.7">
          <rect x="3" y="4" width="16" height="15" rx="2"/>
          <path d="M3 9h16M7 4V2M15 4V2"/>
        </svg>
      </div>
      <div class="feat-title">Laporan Lengkap</div>
      <div class="feat-desc">Ekspor laporan penjualan harian, mingguan, atau bulanan ke PDF dan Excel kapan saja, dari mana saja.</div>
    </div>

    <div class="feature-card">
      <div class="feat-icon">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#3B6D11" stroke-width="1.7">
          <circle cx="9" cy="8" r="3.5"/>
          <path d="M3 18c0-3.3 2.7-6 6-6s6 2.7 6 6"/>
          <circle cx="16" cy="8" r="2.5"/>
          <path d="M19 18c0-2.5-1.3-4.6-3.2-5.5"/>
        </svg>
      </div>
      <div class="feat-title">Manajemen Karyawan</div>
      <div class="feat-desc">Atur hak akses kasir, pantau performa per shift, dan kelola jadwal dengan mudah dari satu panel admin.</div>
    </div>

    <div class="feature-card">
      <div class="feat-icon">
        <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#3B6D11" stroke-width="1.7">
          <path d="M11 3a8 8 0 100 16A8 8 0 0011 3z"/>
          <path d="M11 7v4l2.5 2.5"/>
        </svg>
      </div>
      <div class="feat-title">Program Loyalitas</div>
      <div class="feat-desc">Bangun kesetiaan pelanggan dengan sistem poin otomatis. Pelanggan senang, bisnis tumbuh.</div>
    </div>

  </div>
</section>

<!-- ─── TESTIMONIAL ─── -->
<div class="testimonial-section">
  <div style="font-size:28px;margin-bottom:16px">💬</div>
  <p class="testimonial-quote">
    "Sejak pakai PointKita, saya tidak perlu lagi repot hitung manual. Semuanya tercatat otomatis dan laporannya bisa saya cek kapan saja dari HP."
  </p>
  <div class="testimonial-author">
    <div class="author-avatar">SR</div>
    <div>
      <div class="author-name">Siti Rahayu</div>
      <div class="author-role">Pemilik Warung Makan Bu Siti, Semarang</div>
    </div>
  </div>
</div>

<!-- ─── CTA BANNER ─── -->
<section class="cta-section">
  <div class="cta-box">
    <h2 class="cta-title">Siap Kelola Bisnis Lebih Mudah?</h2>
    <p class="cta-sub">Bergabung bersama ribuan pemilik usaha yang sudah merasakan manfaat PointKita. Gratis untuk 30 hari pertama.</p>
    <div class="cta-btns">
      <a href="/register-page" class="btn-white">Daftar Gratis Sekarang</a>
      <a href="/login-page" class="btn-outline-white">Sudah punya akun? Masuk</a>
    </div>
  </div>
</section>

<!-- ─── FOOTER ─── -->
<footer>
  <div class="footer-logo">
    <span class="logo-dot"></span>
    PointKita
  </div>
  <div class="footer-links">
    <a href="#">Privasi</a>
    <a href="#">Syarat Penggunaan</a>
    <a href="#">Kontak</a>
  </div>
  <span class="footer-copy">© 2025 PointKita. Hak cipta dilindungi.</span>
</footer>

</body>
</html>
