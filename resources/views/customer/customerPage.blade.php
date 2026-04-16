@extends('layouts.app')

@section('title','Pelanggan - PointKita')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pelanggan — PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/customer.css') }}">
</head>
<body>
<!-- MAIN -->
<div>
  <div class="topbar">
    <span class="topbar-title">Pelanggan</span>
    <div class="topbar-right">
      <div class="search-wrap"><svg class="search-icon-abs" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/></svg><input type="text" class="search-input" placeholder="Cari pelanggan..."></div>
      <button class="btn btn-ghost"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 12h10M8 3v7M5 7l3 3 3-3"/></svg>Export</button>
      <button class="btn btn-primary" onclick="openModal()"><svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah Pelanggan</button>
    </div>
  </div>

  <div class="page-body">
    <div class="page-content">

      <!-- METRICS -->
      <div class="metrics">
        <div class="metric-card"><div class="metric-icon blue"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#185FA5" stroke-width="1.8"><circle cx="10" cy="7" r="3.5"/><path d="M3 17c0-3.3 3.1-6 7-6s7 2.7 7 6"/></svg></div><div><div class="metric-label">Total Pelanggan</div><div class="metric-value">248</div><div class="metric-sub">+12 bulan ini</div></div></div>
        <div class="metric-card"><div class="metric-icon green"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.8"><path d="M10 2l2 6h6l-5 3.5 2 6L10 14l-5 3.5 2-6L2 8h6z"/></svg></div><div><div class="metric-label">Member Aktif</div><div class="metric-value">186</div><div class="metric-sub">75% dari total</div></div></div>
        <div class="metric-card"><div class="metric-icon amber"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#854F0B" stroke-width="1.8"><circle cx="10" cy="10" r="7.5"/><path d="M10 6v4l2.5 2.5"/></svg></div><div><div class="metric-label">Rata-rata Kunjungan</div><div class="metric-value">4.2x</div><div class="metric-sub">Per bulan</div></div></div>
        <div class="metric-card"><div class="metric-icon green"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.8"><path d="M10 3v14M6 7h6a2 2 0 010 4H7a2 2 0 010 4h7"/></svg></div><div><div class="metric-label">Total Transaksi</div><div class="metric-value">Rp 12.4 Jt</div><div class="metric-sub">Dari pelanggan member</div></div></div>
      </div>

      <!-- TABLE -->
      <div class="panel">
        <div class="panel-header">
          <span class="panel-title">Daftar Pelanggan</span>
          <div class="filter-tabs">
            <button class="filter-tab active" onclick="setFilter(this)">Semua</button>
            <button class="filter-tab" onclick="setFilter(this)">Member</button>
            <button class="filter-tab" onclick="setFilter(this)">Reguler</button>
            <button class="filter-tab" onclick="setFilter(this)">Baru</button>
          </div>
        </div>
        <div style="overflow-x:auto">
          <table>
            <thead><tr><th>Pelanggan</th><th>No. HP</th><th>Tipe</th><th>Poin</th><th>Total Belanja</th><th>Kunjungan Terakhir</th><th>Aksi</th></tr></thead>
            <tbody id="custTable">
              <tr onclick="openDrawer('Rina Kusuma','RK','#b50070')"><td><div style="display:flex;align-items:center;gap:10px"><div class="cust-avatar" style="background:#FBEAF5;color:#b50070">RK</div><div><div style="font-weight:600">Rina Kusuma</div><div style="font-size:11.5px;color:var(--gray-400)">rina@gmail.com</div></div></div></td><td>0812-3456-7890</td><td><span class="badge badge-amber">★ Member</span></td><td><div class="points-cell"><span class="star">★</span>1.240</div></td><td style="font-weight:600">Rp 420.000</td><td>Kemarin, 16:30</td><td><div class="action-btns"><button class="action-btn" onclick="openDrawer('Rina Kusuma','RK','#b50070');event.stopPropagation()" title="Detail"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="3"/><path d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z"/></svg></button><button class="action-btn" onclick="openModal();event.stopPropagation()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button></div></td></tr>
              <tr onclick="openDrawer('Budi Santoso','BS','#185FA5')"><td><div style="display:flex;align-items:center;gap:10px"><div class="cust-avatar" style="background:#E6F1FB;color:#185FA5">BS</div><div><div style="font-weight:600">Budi Santoso</div><div style="font-size:11.5px;color:var(--gray-400)">budi.s@email.com</div></div></div></td><td>0857-9876-5432</td><td><span class="badge badge-amber">★ Member</span></td><td><div class="points-cell"><span class="star">★</span>880</div></td><td style="font-weight:600">Rp 315.000</td><td>2 hari lalu</td><td><div class="action-btns"><button class="action-btn" onclick="openDrawer('Budi Santoso','BS','#185FA5');event.stopPropagation()" title="Detail"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="3"/><path d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z"/></svg></button><button class="action-btn" onclick="openModal();event.stopPropagation()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button></div></td></tr>
              <tr onclick="openDrawer('Citra Wulandari','CW','#854F0B')"><td><div style="display:flex;align-items:center;gap:10px"><div class="cust-avatar" style="background:#FAEEDA;color:#854F0B">CW</div><div><div style="font-weight:600">Citra Wulandari</div><div style="font-size:11.5px;color:var(--gray-400)">citra.w@gmail.com</div></div></div></td><td>0878-1122-3344</td><td><span class="badge badge-green">Reguler</span></td><td><div class="points-cell" style="color:var(--gray-400)">—</div></td><td style="font-weight:600">Rp 95.000</td><td>5 hari lalu</td><td><div class="action-btns"><button class="action-btn" onclick="openDrawer('Citra Wulandari','CW','#854F0B');event.stopPropagation()" title="Detail"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="3"/><path d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z"/></svg></button><button class="action-btn" onclick="openModal();event.stopPropagation()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button></div></td></tr>
              <tr onclick="openDrawer('Doni Firmansyah','DF','#3B6D11')"><td><div style="display:flex;align-items:center;gap:10px"><div class="cust-avatar" style="background:#EAF3DE;color:#3B6D11">DF</div><div><div style="font-weight:600">Doni Firmansyah</div><div style="font-size:11.5px;color:var(--gray-400)">doni@email.com</div></div></div></td><td>0821-5566-7788</td><td><span class="badge badge-amber">★ Member</span></td><td><div class="points-cell"><span class="star">★</span>2.100</div></td><td style="font-weight:600">Rp 780.000</td><td>Hari ini, 09:15</td><td><div class="action-btns"><button class="action-btn" onclick="openDrawer('Doni Firmansyah','DF','#3B6D11');event.stopPropagation()" title="Detail"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="3"/><path d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z"/></svg></button><button class="action-btn" onclick="openModal();event.stopPropagation()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button></div></td></tr>
              <tr onclick="openDrawer('Eka Putri','EP','#A32D2D')"><td><div style="display:flex;align-items:center;gap:10px"><div class="cust-avatar" style="background:#FCEBEB;color:#A32D2D">EP</div><div><div style="font-weight:600">Eka Putri</div><div style="font-size:11.5px;color:var(--gray-400)">eka.putri@gmail.com</div></div></div></td><td>0896-3344-5566</td><td><span class="badge badge-gray">Baru</span></td><td><div class="points-cell" style="color:var(--gray-400)">—</div></td><td style="font-weight:600">Rp 32.000</td><td>Hari ini, 11:40</td><td><div class="action-btns"><button class="action-btn" onclick="openDrawer('Eka Putri','EP','#A32D2D');event.stopPropagation()" title="Detail"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="3"/><path d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z"/></svg></button><button class="action-btn" onclick="openModal();event.stopPropagation()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button></div></td></tr>
            </tbody>
          </table>
        </div>
        <div class="panel-footer"><span class="pag-info">Menampilkan 5 dari 248 pelanggan</span><div class="pag-btns"><button class="pag-btn"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2L4 6l4 4"/></svg></button><button class="pag-btn active">1</button><button class="pag-btn">2</button><button class="pag-btn">3</button><button class="pag-btn"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 2l4 4-4 4"/></svg></button></div></div>
      </div>

    </div>
  </div>
</div>

<!-- DRAWER -->
<div class="drawer-overlay" id="drawerOverlay" onclick="closeDrawer()"></div>
<div class="drawer" id="drawer">
  <div class="drawer-header">
    <span class="drawer-title">Detail Pelanggan</span>
    <button class="drawer-close" onclick="closeDrawer()"><svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="1" y1="1" x2="12" y2="12"/><line x1="12" y1="1" x2="1" y2="12"/></svg></button>
  </div>
  <div class="drawer-body" id="drawerBody"></div>
  <div class="drawer-footer">
    <button class="btn-full btn-full-ghost" style="flex:1">Hubungi</button>
    <button class="btn-full btn-full-primary" style="flex:1">Tambah Poin</button>
  </div>
</div>

<!-- MODAL TAMBAH -->
<div class="overlay" id="modalOverlay" onclick="closeModalOutside(event)">
  <div class="modal">
    <div class="modal-header"><span class="modal-title"><svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="#3B6D11" stroke-width="1.7"><circle cx="9" cy="6" r="3.5"/><path d="M3 16c0-3.3 2.7-6 6-6s6 2.7 6 6"/></svg>Tambah Pelanggan</span><button class="modal-close" onclick="closeModal()"><svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="1" y1="1" x2="12" y2="12"/><line x1="12" y1="1" x2="1" y2="12"/></svg></button></div>
    <div class="modal-body">
      <div class="form-row"><div class="form-group"><label class="form-label">Nama Depan</label><input type="text" class="form-input" placeholder="Nama depan"></div><div class="form-group"><label class="form-label">Nama Belakang</label><input type="text" class="form-input" placeholder="Nama belakang"></div></div>
      <div class="form-group"><label class="form-label">No. HP</label><input type="text" class="form-input" placeholder="08xx-xxxx-xxxx"></div>
      <div class="form-group"><label class="form-label">Email (opsional)</label><input type="email" class="form-input" placeholder="email@contoh.com"></div>
      <div class="form-row"><div class="form-group"><label class="form-label">Tipe</label><select class="form-select"><option>Reguler</option><option>Member</option></select></div><div class="form-group"><label class="form-label">Poin Awal</label><input type="number" class="form-input" placeholder="0"></div></div>
    </div>
    <div class="modal-footer"><button class="btn-cancel" onclick="closeModal()">Batal</button><button class="btn-primary-modal">Simpan</button></div>
  </div>
</div>

<script>
  function toggleSidebar(){const sb=document.getElementById('sidebar');sb.classList.toggle('collapsed');localStorage.setItem('sb_collapsed',sb.classList.contains('collapsed'))}
  window.addEventListener('load',()=>{if(localStorage.getItem('sb_collapsed')==='true')document.getElementById('sidebar').classList.add('collapsed')})
  function setFilter(btn){document.querySelectorAll('.filter-tab').forEach(t=>t.classList.remove('active'));btn.classList.add('active')}
  function openModal(){document.getElementById('modalOverlay').classList.add('open')}
  function closeModal(){document.getElementById('modalOverlay').classList.remove('open')}
  function closeModalOutside(e){if(e.target.id==='modalOverlay')closeModal()}

  function openDrawer(name,initials,color){
    document.querySelectorAll('tbody tr').forEach(r=>r.classList.remove('selected'));
    document.getElementById('drawerBody').innerHTML=`
      <div class="cust-profile">
        <div class="cust-avatar-lg" style="background:${color}22;color:${color}">${initials}</div>
        <div class="cust-profile-name">${name}</div>
        <div class="cust-profile-sub">Member sejak Januari 2024</div>
      </div>
      <div class="points-card">
        <div class="points-val">★ 1.240</div>
        <div class="points-lbl">Poin Loyalitas</div>
      </div>
      <div class="info-grid">
        <div class="info-item"><div class="info-lbl">No. HP</div><div class="info-val">0812-3456-7890</div></div>
        <div class="info-item"><div class="info-lbl">Email</div><div class="info-val" style="font-size:12px">user@gmail.com</div></div>
        <div class="info-item"><div class="info-lbl">Total Belanja</div><div class="info-val">Rp 420.000</div></div>
        <div class="info-item"><div class="info-lbl">Kunjungan</div><div class="info-val">18x</div></div>
      </div>
      <div class="section-title">Riwayat Transaksi</div>
      <div>
        <div class="tx-item"><div class="tx-icon">🍳</div><div class="tx-info"><div class="tx-name">Nasi Goreng, Es Teh</div><div class="tx-date">Kemarin · 16:30</div></div><div class="tx-amt">Rp 23.000</div></div>
        <div class="tx-item"><div class="tx-icon">🍗</div><div class="tx-info"><div class="tx-name">Ayam Bakar, Teh Manis</div><div class="tx-date">3 hari lalu · 12:15</div></div><div class="tx-amt">Rp 26.000</div></div>
        <div class="tx-item"><div class="tx-icon">🥞</div><div class="tx-info"><div class="tx-name">Martabak, Kopi Hitam</div><div class="tx-date">5 hari lalu · 19:00</div></div><div class="tx-amt">Rp 31.000</div></div>
      </div>`;
    document.getElementById('drawerOverlay').classList.add('open');
    document.getElementById('drawer').classList.add('open');
  }
  function closeDrawer(){document.getElementById('drawerOverlay').classList.remove('open');document.getElementById('drawer').classList.remove('open')}
</script>
</body>
</html>
@endsection
