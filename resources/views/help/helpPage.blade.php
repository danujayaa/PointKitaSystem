@extends('layouts.app')

@section('title','Bantuan — PointKita')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bantuan — PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/help.css') }}">
</head>
<body>

<!-- MAIN -->
<div>
  <div class="topbar">
    <span class="topbar-title">Bantuan</span>
    <div class="topbar-right">
      <button class="btn btn-primary">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2a6 6 0 100 12A6 6 0 008 2zM5.5 10.5l5-5M10.5 10.5v-5h-5"/></svg>
        Kirim Tiket
      </button>
    </div>
  </div>

  <div class="page-content">

    <!-- HERO -->
    <div class="help-hero">
      <div class="hero-text">
        <div class="hero-eyebrow">
          <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2"><circle cx="5" cy="5" r="4"/><path d="M5 3v2.5l1.5 1"/></svg>
          Dukungan tersedia 7 hari seminggu
        </div>
        <div class="hero-title">Halo, ada yang bisa kami bantu?</div>
        <div class="hero-sub">Temukan jawaban dari pertanyaan umum, panduan penggunaan, atau hubungi tim dukungan kami.</div>
      </div>
      <div class="hero-search">
        <svg class="hero-search-icon" width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/></svg>
        <input type="text" placeholder="Cari panduan, artikel, atau FAQ...">
      </div>
    </div>

    <!-- QUICK ACTIONS -->
    <div class="quick-grid">
      <div class="quick-card">
        <div class="quick-icon" style="background:var(--g50)"><svg width="20" height="20" viewBox="0 0 22 22" fill="none" stroke="#3B6D11" stroke-width="1.7"><rect x="3" y="3" width="16" height="16" rx="3"/><path d="M7 11h8M7 7h5M7 15h3"/></svg></div>
        <div style="flex:1"><div class="quick-title">Panduan Pengguna</div><div class="quick-sub">Dokumentasi lengkap semua fitur PointKita</div></div>
        <svg class="quick-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
      </div>
      <div class="quick-card">
        <div class="quick-icon" style="background:var(--b50)"><svg width="20" height="20" viewBox="0 0 22 22" fill="none" stroke="#185FA5" stroke-width="1.7"><path d="M12 2l7 4v6c0 4-3.5 7.5-7 8-3.5-.5-7-4-7-8V6l7-4z"/><path d="M8 11l2 2 4-4"/></svg></div>
        <div style="flex:1"><div class="quick-title">Video Tutorial</div><div class="quick-sub">Pelajari cara pakai PointKita lewat video singkat</div></div>
        <svg class="quick-arrow" width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 8h10M9 4l4 4-4 4"/></svg>
      </div>
      <div class="quick-card">
        <div class="quick-icon" style="background:var(--a50)"><svg width="20" height="20" viewBox="0 0 22 22" fill="none" stroke="#854F0B" stroke-width="1.7"><path d="M4 4h14a2 2 0 012 2v8a2 2 0 01-2 2H4l-3 3V6a2 2 0 012-2z"/></svg></div>
        <div style="flex:1"><div class="quick-title">Chat Langsung</div><div class="quick-sub">Ngobrol dengan tim kami — respons dalam 5 menit</div></div>
        <div style="background:var(--g50);color:var(--g600);font-size:11px;font-weight:700;padding:3px 9px;border-radius:20px;white-space:nowrap">Online</div>
      </div>
    </div>

    <!-- FAQ + RIGHT -->
    <div class="two-col">

      <!-- FAQ -->
      <div>
        <div class="section-label">
          Pertanyaan yang Sering Ditanyakan
          <button class="view-all-link">Lihat semua <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 6h8M7 3l3 3-3 3"/></svg></button>
        </div>
        <div class="faq-list">
          <div class="faq-item open">
            <div class="faq-q" onclick="toggleFaq(this)">
              <span class="faq-q-text">Bagaimana cara menambahkan produk baru di kasir?</span>
              <svg class="faq-chevron" width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5.5l4.5 4.5 4.5-4.5"/></svg>
            </div>
            <div class="faq-a">Buka menu <strong>Produk</strong> di sidebar, klik tombol <strong>Tambah Produk</strong> di pojok kanan atas, lalu isi nama, harga, kategori, dan stok. Setelah disimpan, produk akan langsung muncul di halaman kasir. <a href="#">Lihat panduan lengkap →</a></div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
              <span class="faq-q-text">Mengapa stok tidak berkurang setelah transaksi?</span>
              <svg class="faq-chevron" width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5.5l4.5 4.5 4.5-4.5"/></svg>
            </div>
            <div class="faq-a">Pastikan fitur <strong>Kelola Stok</strong> sudah diaktifkan di halaman Produk pada masing-masing item. Jika sudah aktif, stok akan otomatis berkurang setiap kali transaksi berhasil dikonfirmasi.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
              <span class="faq-q-text">Bagaimana cara mencetak laporan harian?</span>
              <svg class="faq-chevron" width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5.5l4.5 4.5 4.5-4.5"/></svg>
            </div>
            <div class="faq-a">Pergi ke menu <strong>Laporan</strong>, pilih rentang tanggal yang diinginkan, lalu klik tombol <strong>Export PDF</strong> atau <strong>Export Excel</strong>. Laporan akan terunduh otomatis ke perangkat Anda.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
              <span class="faq-q-text">Bisakah satu akun digunakan di banyak perangkat?</span>
              <svg class="faq-chevron" width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5.5l4.5 4.5 4.5-4.5"/></svg>
            </div>
            <div class="faq-a">Ya, akun PointKita dapat diakses dari berbagai perangkat secara bersamaan. Namun, untuk keamanan, setiap sesi kasir membutuhkan PIN terpisah yang dapat dikelola di menu <strong>Karyawan</strong>.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
              <span class="faq-q-text">Bagaimana cara reset PIN kasir?</span>
              <svg class="faq-chevron" width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5.5l4.5 4.5 4.5-4.5"/></svg>
            </div>
            <div class="faq-a">Buka menu <strong>Karyawan</strong>, temukan nama karyawan yang bersangkutan, klik ikon <em>Reset PIN</em> di kolom aksi. PIN baru akan dikirim ke email karyawan tersebut.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
              <span class="faq-q-text">Apakah data saya aman jika internet mati?</span>
              <svg class="faq-chevron" width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5.5l4.5 4.5 4.5-4.5"/></svg>
            </div>
            <div class="faq-a">PointKita menyimpan cache lokal sehingga Anda masih bisa melakukan transaksi saat offline. Data akan tersinkronisasi otomatis ke server saat koneksi internet kembali tersedia.</div>
          </div>
          <div class="faq-item">
            <div class="faq-q" onclick="toggleFaq(this)">
              <span class="faq-q-text">Bagaimana cara menambah program poin untuk pelanggan?</span>
              <svg class="faq-chevron" width="15" height="15" viewBox="0 0 15 15" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M3 5.5l4.5 4.5 4.5-4.5"/></svg>
            </div>
            <div class="faq-a">Menu program loyalitas tersedia di <strong>Pelanggan → Pengaturan Poin</strong>. Anda bisa mengatur berapa rupiah yang setara dengan satu poin, dan berapa poin untuk mendapat reward tertentu.</div>
          </div>
        </div>
      </div>

      <!-- RIGHT -->
      <div class="right-col">

        <!-- CONTACT -->
        <div class="contact-card">
          <div class="contact-card-header">Hubungi Kami</div>
          <a class="contact-item" href="#">
            <div class="contact-icon" style="background:var(--g50)"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.7"><path d="M4 4h12a2 2 0 012 2v8a2 2 0 01-2 2H4l-3 3V6a2 2 0 012-2z"/></svg></div>
            <div class="contact-info"><div class="contact-name">Live Chat</div><div class="contact-sub">Respons dalam &lt; 5 menit</div></div>
            <span class="contact-badge badge-online">● Online</span>
          </a>
          <a class="contact-item" href="#">
            <div class="contact-icon" style="background:#E7F8F0"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#25D366" stroke-width="1.7"><path d="M10 2a8 8 0 100 16A8 8 0 0010 2zM7 8c0 3.3 2.7 6 6 6l1 2-8.5 1.5L4 10l2-1c.3 1 .6 2 1 3z"/></svg></div>
            <div class="contact-info"><div class="contact-name">WhatsApp</div><div class="contact-sub">0811-2233-4455</div></div>
            <span class="contact-badge badge-online">● Online</span>
          </a>
          <a class="contact-item" href="#">
            <div class="contact-icon" style="background:var(--b50)"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#185FA5" stroke-width="1.7"><rect x="2" y="4" width="16" height="13" rx="2"/><path d="M2 7l8 6 8-6"/></svg></div>
            <div class="contact-info"><div class="contact-name">Email Support</div><div class="contact-sub">support@pointkita.id</div></div>
            <span class="contact-badge badge-offline">Biasanya 1 jam</span>
          </a>
        </div>

        <!-- STATUS -->
        <div class="status-card">
          <div class="status-title">Status Sistem</div>
          <div class="status-row"><div class="status-dot" style="background:#639922"></div><span class="status-row-name">Server Utama</span><span class="status-row-val" style="color:var(--g600)">Beroperasi</span></div>
          <div class="status-row"><div class="status-dot" style="background:#639922"></div><span class="status-row-name">Database</span><span class="status-row-val" style="color:var(--g600)">Beroperasi</span></div>
          <div class="status-row"><div class="status-dot" style="background:#639922"></div><span class="status-row-name">API Pembayaran</span><span class="status-row-val" style="color:var(--g600)">Beroperasi</span></div>
          <div class="status-row"><div class="status-dot" style="background:#BA7517"></div><span class="status-row-name">Email Notifikasi</span><span class="status-row-val" style="color:var(--a600)">Lambat</span></div>
          <div class="status-row"><div class="status-dot" style="background:#639922"></div><span class="status-row-name">CDN / Aset</span><span class="status-row-val" style="color:var(--g600)">Beroperasi</span></div>
        </div>

      </div>
    </div>

    <!-- GUIDES -->
    <div class="section-label" style="margin-bottom:14px">
      Panduan Video
      <button class="view-all-link">Lihat semua <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 6h8M7 3l3 3-3 3"/></svg></button>
    </div>
    <div class="guide-grid">
      <div class="guide-card">
        <div class="guide-thumb" style="background:var(--g50)">
          🍳
          <div class="guide-play"><svg width="14" height="14" viewBox="0 0 14 14" fill="white"><path d="M4 2l9 5-9 5V2z"/></svg></div>
        </div>
        <div class="guide-body"><div class="guide-title">Cara Memulai Transaksi di Kasir</div><div class="guide-meta"><span class="guide-cat">Kasir</span>3:24 menit</div></div>
      </div>
      <div class="guide-card">
        <div class="guide-thumb" style="background:var(--b50)">
          📊
          <div class="guide-play"><svg width="14" height="14" viewBox="0 0 14 14" fill="white"><path d="M4 2l9 5-9 5V2z"/></svg></div>
        </div>
        <div class="guide-body"><div class="guide-title">Membaca & Export Laporan Penjualan</div><div class="guide-meta"><span class="guide-cat">Laporan</span>5:10 menit</div></div>
      </div>
      <div class="guide-card">
        <div class="guide-thumb" style="background:var(--a50)">
          🏠
          <div class="guide-play"><svg width="14" height="14" viewBox="0 0 14 14" fill="white"><path d="M4 2l9 5-9 5V2z"/></svg></div>
        </div>
        <div class="guide-body"><div class="guide-title">Setup Awal Toko & Produk</div><div class="guide-meta"><span class="guide-cat">Pengaturan</span>7:02 menit</div></div>
      </div>
      <div class="guide-card">
        <div class="guide-thumb" style="background:var(--r50)">
          👥
          <div class="guide-play"><svg width="14" height="14" viewBox="0 0 14 14" fill="white"><path d="M4 2l9 5-9 5V2z"/></svg></div>
        </div>
        <div class="guide-body"><div class="guide-title">Mengelola Karyawan & Hak Akses</div><div class="guide-meta"><span class="guide-cat">Karyawan</span>4:45 menit</div></div>
      </div>
    </div>

    <!-- VERSION -->
    <div class="version-bar">
      <div class="version-icon"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.7"><rect x="3" y="3" width="6" height="6" rx="1.5"/><rect x="11" y="3" width="6" height="6" rx="1.5"/><rect x="3" y="11" width="6" height="6" rx="1.5"/><rect x="11" y="11" width="6" height="6" rx="1.5"/></svg></div>
      <div class="version-info"><div class="version-name">PointKita v2.4.1</div><div class="version-sub">Diperbarui 28 Maret 2025 · Semua sistem berjalan normal</div></div>
      <span class="version-badge">✓ Terbaru</span>
    </div>

  </div>
</div>

<script>
  function toggleSidebar(){const sb=document.getElementById('sidebar');sb.classList.toggle('collapsed');localStorage.setItem('sb_collapsed',sb.classList.contains('collapsed'))}
  window.addEventListener('load',()=>{if(localStorage.getItem('sb_collapsed')==='true')document.getElementById('sidebar').classList.add('collapsed')})

  function toggleFaq(btn){
    const item=btn.closest('.faq-item');
    const isOpen=item.classList.contains('open');
    document.querySelectorAll('.faq-item').forEach(i=>i.classList.remove('open'));
    if(!isOpen)item.classList.add('open');
  }
</script>
</body>
</html>
@endsection
