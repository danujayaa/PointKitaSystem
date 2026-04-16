@extends('layouts.app')

@section('title','Karyawan — PointKita')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Karyawan — PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/employee.css') }}">
</head>
<body>

<!-- MAIN -->
<div>
  <div class="topbar">
    <span class="topbar-title">Karyawan</span>
    <div class="topbar-right">
      <div class="search-wrap"><svg class="search-icon-abs" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/></svg><input type="text" class="search-input" placeholder="Cari karyawan..."></div>
      <button class="btn btn-primary" onclick="openModal()"><svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah Karyawan</button>
    </div>
  </div>

  <div class="page-content">

    <!-- METRICS -->
    <div class="metrics">
      <div class="metric-card"><div class="metric-icon blue"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#185FA5" stroke-width="1.8"><circle cx="7.5" cy="7" r="3"/><path d="M1 17c0-3 2.9-5.5 6.5-5.5"/><circle cx="14" cy="9" r="3"/><path d="M19 17c0-3-2.2-5.5-5-5.5s-5 2.5-5 5.5"/></svg></div><div><div class="metric-label">Total Karyawan</div><div class="metric-value">8</div><div class="metric-sub">Aktif saat ini</div></div></div>
      <div class="metric-card"><div class="metric-icon green"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.8"><circle cx="10" cy="10" r="3"/><path d="M10 2v2M10 16v2M2 10h2M16 10h2M4.2 4.2l1.4 1.4M14.4 14.4l1.4 1.4M4.2 15.8l1.4-1.4M14.4 5.6l1.4-1.4"/></svg></div><div><div class="metric-label">Shift Aktif</div><div class="metric-value">5</div><div class="metric-sub">Sedang bertugas</div></div></div>
      <div class="metric-card"><div class="metric-icon amber"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#854F0B" stroke-width="1.8"><path d="M3 15l4-5 4 3 4-7"/><path d="M3 17h14"/></svg></div><div><div class="metric-label">Transaksi Hari Ini</div><div class="metric-value">128</div><div class="metric-sub">Semua kasir</div></div></div>
      <div class="metric-card"><div class="metric-icon red"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#A32D2D" stroke-width="1.8"><rect x="3" y="4" width="14" height="13" rx="2"/><path d="M3 8h14M7 4V2M13 4V2"/></svg></div><div><div class="metric-label">Izin Hari Ini</div><div class="metric-value">1</div><div class="metric-sub">Perlu pengganti</div></div></div>
    </div>

    <!-- EMPLOYEE CARDS -->
    <div style="font-size:13px;font-weight:700;color:var(--gray-600);margin-bottom:12px;display:flex;align-items:center;justify-content:space-between"><span>Karyawan Aktif Hari Ini</span><span style="font-size:12px;font-weight:500;color:var(--gray-400)">5 sedang bertugas</span></div>
    <div class="two-col" id="empCards">

      <div class="emp-card" onclick="openModal()">
        <div class="emp-card-top">
          <div style="display:flex;align-items:center;gap:12px">
            <div class="emp-avatar" style="background:#EAF3DE;color:#3B6D11">AR</div>
            <div><div class="emp-name">Andi Ramadhan</div><div class="emp-role-lbl">Kasir Utama</div></div>
          </div>
          <div style="display:flex;align-items:center;gap:6px"><div class="emp-status-dot" style="background:#639922"></div><span style="font-size:11px;color:#3B6D11;font-weight:600">Aktif</span></div>
        </div>
        <div style="display:flex;gap:6px;flex-wrap:wrap"><span class="badge badge-green">Kasir</span><span class="badge badge-blue">Laporan</span></div>
        <div class="emp-stats">
          <div class="emp-stat"><div class="emp-stat-val">42</div><div class="emp-stat-lbl">Transaksi hari ini</div></div>
          <div class="emp-stat"><div class="emp-stat-val">Rp 1.2 Jt</div><div class="emp-stat-lbl">Penjualan</div></div>
        </div>
        <div class="emp-shift"><svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="7" cy="7" r="5.5"/><path d="M7 4v3l2 1.5"/></svg><span>Shift <strong>07:00 – 15:00</strong></span></div>
      </div>

      <div class="emp-card" onclick="openModal()">
        <div class="emp-card-top">
          <div style="display:flex;align-items:center;gap:12px">
            <div class="emp-avatar" style="background:#E6F1FB;color:#185FA5">SW</div>
            <div><div class="emp-name">Sari Widyanti</div><div class="emp-role-lbl">Kasir</div></div>
          </div>
          <div style="display:flex;align-items:center;gap:6px"><div class="emp-status-dot" style="background:#639922"></div><span style="font-size:11px;color:#3B6D11;font-weight:600">Aktif</span></div>
        </div>
        <div style="display:flex;gap:6px;flex-wrap:wrap"><span class="badge badge-green">Kasir</span></div>
        <div class="emp-stats">
          <div class="emp-stat"><div class="emp-stat-val">31</div><div class="emp-stat-lbl">Transaksi hari ini</div></div>
          <div class="emp-stat"><div class="emp-stat-val">Rp 890 Rb</div><div class="emp-stat-lbl">Penjualan</div></div>
        </div>
        <div class="emp-shift"><svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="7" cy="7" r="5.5"/><path d="M7 4v3l2 1.5"/></svg><span>Shift <strong>07:00 – 15:00</strong></span></div>
      </div>

      <div class="emp-card" onclick="openModal()">
        <div class="emp-card-top">
          <div style="display:flex;align-items:center;gap:12px">
            <div class="emp-avatar" style="background:#FAEEDA;color:#854F0B">BH</div>
            <div><div class="emp-name">Bagas Hendra</div><div class="emp-role-lbl">Kasir</div></div>
          </div>
          <div style="display:flex;align-items:center;gap:6px"><div class="emp-status-dot" style="background:#639922"></div><span style="font-size:11px;color:#3B6D11;font-weight:600">Aktif</span></div>
        </div>
        <div style="display:flex;gap:6px;flex-wrap:wrap"><span class="badge badge-green">Kasir</span></div>
        <div class="emp-stats">
          <div class="emp-stat"><div class="emp-stat-val">28</div><div class="emp-stat-lbl">Transaksi hari ini</div></div>
          <div class="emp-stat"><div class="emp-stat-val">Rp 720 Rb</div><div class="emp-stat-lbl">Penjualan</div></div>
        </div>
        <div class="emp-shift"><svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="7" cy="7" r="5.5"/><path d="M7 4v3l2 1.5"/></svg><span>Shift <strong>15:00 – 22:00</strong></span></div>
      </div>

    </div>

    <!-- TABLE -->
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Semua Karyawan</span>
        <div class="filter-tabs">
          <button class="filter-tab active" onclick="setFilter(this)">Semua</button>
          <button class="filter-tab" onclick="setFilter(this)">Aktif</button>
          <button class="filter-tab" onclick="setFilter(this)">Cuti / Izin</button>
        </div>
      </div>
      <div style="overflow-x:auto">
        <table>
          <thead><tr><th>Karyawan</th><th>Role</th><th>Akses</th><th>Shift</th><th>Transaksi Bulan Ini</th><th>Status</th><th>Aksi</th></tr></thead>
          <tbody>
            <tr><td><div style="display:flex;align-items:center;gap:10px"><div class="emp-avatar" style="width:32px;height:32px;font-size:12px;background:#EAF3DE;color:#3B6D11">AR</div><div><div style="font-weight:600">Andi Ramadhan</div><div style="font-size:11.5px;color:var(--gray-400)">andi.r@pointkita.id</div></div></div></td><td>Kasir Utama</td><td><div style="display:flex;gap:4px"><span class="badge badge-green" style="font-size:10.5px;padding:2px 7px">Kasir</span><span class="badge badge-blue" style="font-size:10.5px;padding:2px 7px">Laporan</span></div></td><td><span style="font-size:12.5px">07:00 – 15:00</span></td><td style="font-weight:600">312</td><td><span class="badge badge-green"><span class="badge-dot"></span>Aktif</span></td><td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Reset PIN"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M13 8A5 5 0 113 8"/><path d="M13 4v4h-4"/></svg></button><button class="action-btn danger" title="Nonaktifkan"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="6.5"/><line x1="5.5" y1="5.5" x2="10.5" y2="10.5"/><line x1="10.5" y1="5.5" x2="5.5" y2="10.5"/></svg></button></div></td></tr>
            <tr><td><div style="display:flex;align-items:center;gap:10px"><div class="emp-avatar" style="width:32px;height:32px;font-size:12px;background:#E6F1FB;color:#185FA5">SW</div><div><div style="font-weight:600">Sari Widyanti</div><div style="font-size:11.5px;color:var(--gray-400)">sari.w@pointkita.id</div></div></div></td><td>Kasir</td><td><div style="display:flex;gap:4px"><span class="badge badge-green" style="font-size:10.5px;padding:2px 7px">Kasir</span></div></td><td><span style="font-size:12.5px">07:00 – 15:00</span></td><td style="font-weight:600">264</td><td><span class="badge badge-green"><span class="badge-dot"></span>Aktif</span></td><td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Reset PIN"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M13 8A5 5 0 113 8"/><path d="M13 4v4h-4"/></svg></button><button class="action-btn danger" title="Nonaktifkan"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="6.5"/><line x1="5.5" y1="5.5" x2="10.5" y2="10.5"/><line x1="10.5" y1="5.5" x2="5.5" y2="10.5"/></svg></button></div></td></tr>
            <tr><td><div style="display:flex;align-items:center;gap:10px"><div class="emp-avatar" style="width:32px;height:32px;font-size:12px;background:#FAEEDA;color:#854F0B">BH</div><div><div style="font-weight:600">Bagas Hendra</div><div style="font-size:11.5px;color:var(--gray-400)">bagas.h@pointkita.id</div></div></div></td><td>Kasir</td><td><div style="display:flex;gap:4px"><span class="badge badge-green" style="font-size:10.5px;padding:2px 7px">Kasir</span></div></td><td><span style="font-size:12.5px">15:00 – 22:00</span></td><td style="font-weight:600">198</td><td><span class="badge badge-green"><span class="badge-dot"></span>Aktif</span></td><td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Reset PIN"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M13 8A5 5 0 113 8"/><path d="M13 4v4h-4"/></svg></button><button class="action-btn danger" title="Nonaktifkan"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="6.5"/><line x1="5.5" y1="5.5" x2="10.5" y2="10.5"/><line x1="10.5" y1="5.5" x2="5.5" y2="10.5"/></svg></button></div></td></tr>
            <tr><td><div style="display:flex;align-items:center;gap:10px"><div class="emp-avatar" style="width:32px;height:32px;font-size:12px;background:#FCEBEB;color:#A32D2D">DN</div><div><div style="font-weight:600">Dewi Nuraini</div><div style="font-size:11.5px;color:var(--gray-400)">dewi.n@pointkita.id</div></div></div></td><td>Kasir</td><td><div style="display:flex;gap:4px"><span class="badge badge-green" style="font-size:10.5px;padding:2px 7px">Kasir</span></div></td><td><span style="font-size:12.5px">15:00 – 22:00</span></td><td style="font-weight:600">0</td><td><span class="badge badge-red"><span class="badge-dot"></span>Izin</span></td><td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Reset PIN"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M13 8A5 5 0 113 8"/><path d="M13 4v4h-4"/></svg></button><button class="action-btn danger" title="Nonaktifkan"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="6.5"/><line x1="5.5" y1="5.5" x2="10.5" y2="10.5"/><line x1="10.5" y1="5.5" x2="5.5" y2="10.5"/></svg></button></div></td></tr>
          </tbody>
        </table>
      </div>
      <div class="panel-footer"><span class="pag-info">8 karyawan terdaftar</span><div class="pag-btns"><button class="pag-btn active">1</button><button class="pag-btn">2</button></div></div>
    </div>

  </div>
</div>

<!-- MODAL -->
<div class="overlay" id="modalOverlay" onclick="closeModalOutside(event)">
  <div class="modal">
    <div class="modal-header"><span class="modal-title"><svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="#3B6D11" stroke-width="1.7"><circle cx="7.5" cy="6" r="3"/><path d="M1 16c0-3 2.9-5.5 6.5-5.5"/><circle cx="14" cy="8" r="3"/><path d="M19 16c0-3-2.2-5.5-5-5.5s-5 2.5-5 5.5"/></svg>Tambah Karyawan</span><button class="modal-close" onclick="closeModal()"><svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="1" y1="1" x2="12" y2="12"/><line x1="12" y1="1" x2="1" y2="12"/></svg></button></div>
    <div class="modal-body">
      <div class="form-row"><div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" class="form-input" placeholder="Nama karyawan"></div><div class="form-group"><label class="form-label">No. HP</label><input type="text" class="form-input" placeholder="08xx-xxxx-xxxx"></div></div>
      <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" placeholder="email@pointkita.id"></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Role</label><select class="form-select"><option>Kasir</option><option>Kasir Utama</option><option>Supervisor</option><option>Admin</option></select></div><div class="form-group"><label class="form-label">Shift</label><select class="form-select"><option>07:00 – 15:00</option><option>15:00 – 22:00</option><option>Fleksibel</option></select></div></div>
      <div class="form-group">
        <label class="form-label">Hak Akses Menu</label>
        <div class="access-grid">
          <label class="access-item"><input type="checkbox" checked><span>Dashboard</span></label>
          <label class="access-item"><input type="checkbox" checked><span>Kasir</span></label>
          <label class="access-item"><input type="checkbox"><span>Produk</span></label>
          <label class="access-item"><input type="checkbox"><span>Pesanan</span></label>
          <label class="access-item"><input type="checkbox"><span>Stok & Inventori</span></label>
          <label class="access-item"><input type="checkbox"><span>Laporan</span></label>
        </div>
      </div>
      <div class="form-group"><label class="form-label">PIN Kasir (6 digit)</label><input type="password" class="form-input" placeholder="••••••" maxlength="6"></div>
    </div>
    <div class="modal-footer"><button class="btn-cancel" onclick="closeModal()">Batal</button><button class="btn-primary-modal">Simpan Karyawan</button></div>
  </div>
</div>

<script>
  function toggleSidebar(){const sb=document.getElementById('sidebar');sb.classList.toggle('collapsed');localStorage.setItem('sb_collapsed',sb.classList.contains('collapsed'))}
  window.addEventListener('load',()=>{if(localStorage.getItem('sb_collapsed')==='true')document.getElementById('sidebar').classList.add('collapsed')})
  function setFilter(btn){document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active'));btn.classList.add('active')}
  function openModal(){document.getElementById('modalOverlay').classList.add('open')}
  function closeModal(){document.getElementById('modalOverlay').classList.remove('open')}
  function closeModalOutside(e){if(e.target.id==='modalOverlay')closeModal()}
</script>
</body>
</html>
@endsection
