@extends('layouts.app')

@section('title','Stok & Inventori — PointKita')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Stok & Inventori — PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/stock.css') }}">
</head>
<body>

<!-- MAIN -->
<div>
  <div class="topbar">
    <span class="topbar-title">Stok & Inventori</span>
    <div class="topbar-right">
      <div class="search-wrap">
        <svg class="search-icon-abs" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/></svg>
        <input type="text" class="search-input" placeholder="Cari item...">
      </div>
      <button class="btn btn-ghost">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 12h10M8 3v7M5 7l3 3 3-3"/></svg>
        Export
      </button>
      <button class="btn btn-primary" onclick="openModal()">
        <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>
        Tambah Item
      </button>
    </div>
  </div>

  <div class="page-content">

    <!-- METRICS -->
    <div class="metrics">
      <div class="metric-card">
        <div class="metric-icon green"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.8"><path d="M3 17V8l7-5 7 5v9"/><rect x="7.5" y="11" width="5" height="6" rx="1"/></svg></div>
        <div><div class="metric-label">Total Item</div><div class="metric-value">48</div><div class="metric-sub">Semua kategori</div></div>
      </div>
      <div class="metric-card">
        <div class="metric-icon green"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.8"><path d="M3 10l5 5 9-9"/></svg></div>
        <div><div class="metric-label">Stok Aman</div><div class="metric-value">39</div><div class="metric-sub">Di atas batas minimum</div></div>
      </div>
      <div class="metric-card">
        <div class="metric-icon amber"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#854F0B" stroke-width="1.8"><path d="M10 3L2 17h16L10 3z"/><path d="M10 9v4M10 15v.5"/></svg></div>
        <div><div class="metric-label">Stok Menipis</div><div class="metric-value" style="color:var(--a600)">6</div><div class="metric-sub">Perlu restock segera</div></div>
      </div>
      <div class="metric-card">
        <div class="metric-icon red"><svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#A32D2D" stroke-width="1.8"><circle cx="10" cy="10" r="7.5"/><line x1="7" y1="7" x2="13" y2="13"/><line x1="13" y1="7" x2="7" y2="13"/></svg></div>
        <div><div class="metric-label">Stok Habis</div><div class="metric-value" style="color:var(--r600)">3</div><div class="metric-sub">Tidak tersedia</div></div>
      </div>
    </div>

    <!-- ALERT -->
    <div class="alert-bar">
      <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 3L2 17h16L10 3z"/><path d="M10 9v4M10 15v.5"/></svg>
      <div class="alert-text"><strong>3 item</strong> stok habis dan <strong>6 item</strong> hampir habis. Segera lakukan restok untuk menghindari kehabisan saat jam ramai.</div>
      <button class="alert-btn">Lihat Item</button>
    </div>

    <!-- TABLE -->
    <div class="panel">
      <div class="panel-header">
        <span class="panel-title">Daftar Inventori</span>
        <div class="filter-tabs">
          <button class="filter-tab active" onclick="setFilter(this)">Semua</button>
          <button class="filter-tab" onclick="setFilter(this)">Makanan</button>
          <button class="filter-tab" onclick="setFilter(this)">Minuman</button>
          <button class="filter-tab" onclick="setFilter(this)">Bahan Baku</button>
        </div>
        <button class="btn btn-ghost" style="font-size:12.5px;padding:7px 12px">
          <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2 4h12M4 8h8M6 12h4"/></svg>
          Filter
        </button>
      </div>
      <div style="overflow-x:auto">
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th>Kategori</th>
              <th>Satuan</th>
              <th>Stok Saat Ini</th>
              <th>Min. Stok</th>
              <th>Harga Beli</th>
              <th>Status</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><div style="display:flex;align-items:center;gap:10px"><div style="width:32px;height:32px;border-radius:8px;background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:16px">🍳</div><div><div style="font-weight:600">Telur Ayam</div><div style="font-size:11.5px;color:var(--gray-400)">#ITM-001</div></div></div></td>
              <td><span class="badge badge-amber">Bahan Baku</span></td>
              <td>Butir</td>
              <td><div class="stock-wrap"><div class="stock-bar-bg"><div class="stock-bar-fill bar-ok" style="width:80%"></div></div><span class="stock-num">80</span></div></td>
              <td style="color:var(--gray-400)">20</td>
              <td>Rp 2.000</td>
              <td><span class="badge badge-green"><span class="badge-dot"></span>Aman</span></td>
              <td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Restock"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 3v10M4 9l4 4 4-4"/></svg></button><button class="action-btn danger" title="Hapus"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg></button></div></td>
            </tr>
            <tr>
              <td><div style="display:flex;align-items:center;gap:10px"><div style="width:32px;height:32px;border-radius:8px;background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:16px">🍚</div><div><div style="font-weight:600">Beras</div><div style="font-size:11.5px;color:var(--gray-400)">#ITM-002</div></div></div></td>
              <td><span class="badge badge-amber">Bahan Baku</span></td>
              <td>Kg</td>
              <td><div class="stock-wrap"><div class="stock-bar-bg"><div class="stock-bar-fill bar-low" style="width:15%"></div></div><span class="stock-num" style="color:var(--a600)">3</span></div></td>
              <td style="color:var(--gray-400)">10</td>
              <td>Rp 12.000</td>
              <td><span class="badge badge-amber"><span class="badge-dot"></span>Menipis</span></td>
              <td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Restock"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 3v10M4 9l4 4 4-4"/></svg></button><button class="action-btn danger" title="Hapus"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg></button></div></td>
            </tr>
            <tr>
              <td><div style="display:flex;align-items:center;gap:10px"><div style="width:32px;height:32px;border-radius:8px;background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:16px">🍊</div><div><div style="font-weight:600">Jeruk Segar</div><div style="font-size:11.5px;color:var(--gray-400)">#ITM-003</div></div></div></td>
              <td><span class="badge badge-blue">Minuman</span></td>
              <td>Kg</td>
              <td><div class="stock-wrap"><div class="stock-bar-bg"><div class="stock-bar-fill bar-empty" style="width:2%"></div></div><span class="stock-num" style="color:var(--r600)">0</span></div></td>
              <td style="color:var(--gray-400)">5</td>
              <td>Rp 8.000</td>
              <td><span class="badge badge-red"><span class="badge-dot"></span>Habis</span></td>
              <td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Restock"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 3v10M4 9l4 4 4-4"/></svg></button><button class="action-btn danger" title="Hapus"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg></button></div></td>
            </tr>
            <tr>
              <td><div style="display:flex;align-items:center;gap:10px"><div style="width:32px;height:32px;border-radius:8px;background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:16px">🧄</div><div><div style="font-weight:600">Bawang Putih</div><div style="font-size:11.5px;color:var(--gray-400)">#ITM-004</div></div></div></td>
              <td><span class="badge badge-amber">Bahan Baku</span></td>
              <td>Kg</td>
              <td><div class="stock-wrap"><div class="stock-bar-bg"><div class="stock-bar-fill bar-ok" style="width:60%"></div></div><span class="stock-num">12</span></div></td>
              <td style="color:var(--gray-400)">5</td>
              <td>Rp 18.000</td>
              <td><span class="badge badge-green"><span class="badge-dot"></span>Aman</span></td>
              <td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Restock"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 3v10M4 9l4 4 4-4"/></svg></button><button class="action-btn danger" title="Hapus"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg></button></div></td>
            </tr>
            <tr>
              <td><div style="display:flex;align-items:center;gap:10px"><div style="width:32px;height:32px;border-radius:8px;background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:16px">🧋</div><div><div style="font-weight:600">Teh Celup</div><div style="font-size:11.5px;color:var(--gray-400)">#ITM-005</div></div></div></td>
              <td><span class="badge badge-blue">Minuman</span></td>
              <td>Kotak</td>
              <td><div class="stock-wrap"><div class="stock-bar-bg"><div class="stock-bar-fill bar-low" style="width:20%"></div></div><span class="stock-num" style="color:var(--a600)">4</span></div></td>
              <td style="color:var(--gray-400)">10</td>
              <td>Rp 15.000</td>
              <td><span class="badge badge-amber"><span class="badge-dot"></span>Menipis</span></td>
              <td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Restock"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 3v10M4 9l4 4 4-4"/></svg></button><button class="action-btn danger" title="Hapus"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg></button></div></td>
            </tr>
            <tr>
              <td><div style="display:flex;align-items:center;gap:10px"><div style="width:32px;height:32px;border-radius:8px;background:var(--gray-100);display:flex;align-items:center;justify-content:center;font-size:16px">🫙</div><div><div style="font-weight:600">Minyak Goreng</div><div style="font-size:11.5px;color:var(--gray-400)">#ITM-006</div></div></div></td>
              <td><span class="badge badge-amber">Bahan Baku</span></td>
              <td>Liter</td>
              <td><div class="stock-wrap"><div class="stock-bar-bg"><div class="stock-bar-fill bar-ok" style="width:90%"></div></div><span class="stock-num">18</span></div></td>
              <td style="color:var(--gray-400)">5</td>
              <td>Rp 14.000</td>
              <td><span class="badge badge-green"><span class="badge-dot"></span>Aman</span></td>
              <td><div class="action-btns"><button class="action-btn" onclick="openModal()" title="Edit"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg></button><button class="action-btn" title="Restock"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M8 3v10M4 9l4 4 4-4"/></svg></button><button class="action-btn danger" title="Hapus"><svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg></button></div></td>
            </tr>
          </tbody>
        </table>
      </div>
      <div class="panel-footer">
        <span class="pag-info">Menampilkan 6 dari 48 item</span>
        <div class="pag-btns">
          <button class="pag-btn"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2L4 6l4 4"/></svg></button>
          <button class="pag-btn active">1</button>
          <button class="pag-btn">2</button>
          <button class="pag-btn">3</button>
          <button class="pag-btn"><svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 2l4 4-4 4"/></svg></button>
        </div>
      </div>
    </div>

  </div>
</div>

<!-- MODAL TAMBAH ITEM -->
<div class="overlay" id="modalOverlay" onclick="closeModalOutside(event)">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">
        <svg width="16" height="16" viewBox="0 0 18 18" fill="none" stroke="#3B6D11" stroke-width="1.7"><path d="M2 16V9l7-5 7 5v7"/><rect x="6" y="10" width="6" height="6" rx="1"/></svg>
        Tambah Item Inventori
      </span>
      <button class="modal-close" onclick="closeModal()"><svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="1" y1="1" x2="12" y2="12"/><line x1="12" y1="1" x2="1" y2="12"/></svg></button>
    </div>
    <div class="modal-body">
      <div class="form-group">
        <label class="form-label">Nama Item</label>
        <input type="text" class="form-input" placeholder="Contoh: Beras Premium">
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select class="form-select"><option>Bahan Baku</option><option>Makanan</option><option>Minuman</option><option>Lainnya</option></select>
        </div>
        <div class="form-group">
          <label class="form-label">Satuan</label>
          <select class="form-select"><option>Kg</option><option>Liter</option><option>Butir</option><option>Kotak</option><option>Pcs</option></select>
        </div>
      </div>
      <div class="form-row">
        <div class="form-group">
          <label class="form-label">Stok Awal</label>
          <input type="number" class="form-input" placeholder="0">
        </div>
        <div class="form-group">
          <label class="form-label">Minimum Stok</label>
          <input type="number" class="form-input" placeholder="5">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Harga Beli per Satuan</label>
        <input type="number" class="form-input" placeholder="Rp 0">
      </div>
      <div class="form-group">
        <label class="form-label">Supplier (opsional)</label>
        <input type="text" class="form-input" placeholder="Nama supplier">
      </div>
    </div>
    <div class="modal-footer">
      <button class="btn-cancel" onclick="closeModal()">Batal</button>
      <button class="btn-primary-modal">Simpan Item</button>
    </div>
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
