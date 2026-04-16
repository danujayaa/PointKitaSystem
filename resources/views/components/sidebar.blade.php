<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sidebar — PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/sidebar.css') }}">
</head>
<body>

<!-- ═══════════════ SIDEBAR ═══════════════ -->
<div class="sidebar" id="sidebar">

  <!-- Logo -->
  <div class="logo-area">
    <div class="logo-wrap">
      <span class="logo-text">PointKita</span>
    </div>
    <button class="toggle-btn" onclick="toggleSidebar()">
      <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8">
        <line x1="1" y1="3.5" x2="13" y2="3.5"/>
        <line x1="1" y1="7" x2="13" y2="7"/>
        <line x1="1" y1="10.5" x2="13" y2="10.5"/>
      </svg>
    </button>
  </div>

  <!-- Nav -->
  <div class="nav-wrap">

    <!-- UTAMA -->
    <div class="nav-section">Utama</div>

    <a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <rect x="2" y="2" width="7" height="7" rx="1.5"/>
          <rect x="11" y="2" width="7" height="7" rx="1.5"/>
          <rect x="2" y="11" width="7" height="7" rx="1.5"/>
          <rect x="11" y="11" width="7" height="7" rx="1.5"/>
        </svg>
      </div>
      <span class="nav-text">Dashboard</span>
      <span class="tooltip">Dashboard</span>
    </a>

    <a href="{{ route('cashier') }}" class="nav-item {{ request()->routeIs('cashier') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <rect x="2" y="4" width="16" height="13" rx="2"/>
          <path d="M2 8h16"/>
          <path d="M6 12h2M10 12h2M14 12h2M6 15h2M10 15h2M14 15h2"/>
        </svg>
      </div>
      <span class="nav-text">Kasir</span>
      <span class="tooltip">Kasir</span>
    </a>

    <a href="{{ route('product') }}" class="nav-item {{ request()->routeIs('product') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <path d="M3 5l1.5-3h11L17 5"/>
          <rect x="2" y="5" width="16" height="12" rx="2"/>
          <path d="M8 5v4a2 2 0 004 0V5"/>
        </svg>
      </div>
      <span class="nav-text">Produk</span>
      <span class="tooltip">Produk</span>
    </a>

    <a href="{{ route('order') }}" class="nav-item {{ request()->routeIs('order') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <path d="M3 3h2l2.5 10h9L19 7H6"/>
          <circle cx="9" cy="17" r="1.5"/>
          <circle cx="16" cy="17" r="1.5"/>
        </svg>
      </div>
      <span class="nav-text">Pesanan</span>
      <span class="nav-badge green">5</span>
      <span class="tooltip">Pesanan</span>
    </a>

    <!-- PENGELOLAAN -->
    <div class="nav-section">Pengelolaan</div>

    <a href="{{ route('stock') }}" class="nav-item {{ request()->routeIs('stock') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <path d="M3 17V8l7-5 7 5v9"/>
          <rect x="7.5" y="11" width="5" height="6" rx="1"/>
        </svg>
      </div>
      <span class="nav-text">Stok & Inventori</span>
      <span class="nav-badge amber">3</span>
      <span class="tooltip">Stok & Inventori</span>
    </a>

    <a href="{{ route('customer') }}" class="nav-item {{ request()->routeIs('customer') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <circle cx="10" cy="7" r="3.5"/>
          <path d="M3 17c0-3.3 3.1-6 7-6s7 2.7 7 6"/>
        </svg>
      </div>
      <span class="nav-text">Pelanggan</span>
      <span class="tooltip">Pelanggan</span>
    </a>

    <a href="{{ route('employee') }}" class="nav-item {{ request()->routeIs('employee') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <circle cx="7.5" cy="7" r="3"/>
          <path d="M1 17c0-3 2.9-5.5 6.5-5.5"/>
          <circle cx="14" cy="9" r="3"/>
          <path d="M19 17c0-3-2.2-5.5-5-5.5s-5 2.5-5 5.5"/>
        </svg>
      </div>
      <span class="nav-text">Karyawan</span>
      <span class="tooltip">Karyawan</span>
    </a>

    <!-- LAINNYA -->
    <div class="nav-section">Lainnya</div>

    <a href="{{ route('setting') }}" class="nav-item {{ request()->routeIs('setting') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <circle cx="10" cy="10" r="2.5"/>
          <path d="M10 2v2M10 16v2M2 10h2M16 10h2M4.2 4.2l1.4 1.4M14.4 14.4l1.4 1.4M4.2 15.8l1.4-1.4M14.4 5.6l1.4-1.4"/>
        </svg>
      </div>
      <span class="nav-text">Pengaturan</span>
      <span class="tooltip">Pengaturan</span>
    </a>

    <a href="{{ route('help') }}" class="nav-item {{ request()->routeIs('help') ? 'active' : '' }}">
      <div class="nav-icon">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7">
          <circle cx="10" cy="10" r="7.5"/>
          <path d="M8 8c0-1.1.9-2 2-2s2 .9 2 2c0 1-.6 1.6-1.3 2-.5.3-.7.6-.7 1v.5"/>
          <circle cx="10" cy="14.5" r=".8" fill="currentColor" stroke="none"/>
        </svg>
      </div>
      <span class="nav-text">Bantuan</span>
      <span class="tooltip">Bantuan</span>
    </a>

  </div>

  <!-- User -->
  <div class="sidebar-bottom">
    <div class="user-card">
      <div class="avatar">DJ</div>
      <div class="user-info">
        <div class="user-name">Danu Jaya</div>
        <div class="user-role">Admin · PointKita</div>
      </div>
    </div>
  </div>

</div>

<script>

  function setActive(el, name) {
    document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
    document.getElementById('pageTitle').textContent = name;
    document.getElementById('previewTitle').textContent = name;
    document.getElementById('previewDesc').textContent = pageDesc[name] || '';
  }

  function toggleSidebar() {
    const sb = document.getElementById('sidebar');
    sb.classList.toggle('collapsed');
    localStorage.setItem('sidebar_collapsed', sb.classList.contains('collapsed'));
  }

  window.addEventListener('load', () => {
    if (localStorage.getItem('sidebar_collapsed') === 'true') {
      document.getElementById('sidebar').classList.add('collapsed');
    }
  });
</script>

</body>
</html>
