@extends('layouts.app')

@section('title','Pesanan')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pesanan</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/order.css') }}">
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <h1 class="page-title">Pesanan</h1>
  <div class="topbar-right">
    <div class="search-wrap">
      <svg class="search-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
        <circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/>
      </svg>
      <input type="text" class="search-input" placeholder="Cari no. pesanan..." id="searchInput" oninput="filterTable()">
    </div>
    <button class="btn-export">
      <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
        <path d="M3 12h10M8 3v7M5 7l3 3 3-3"/>
      </svg>
      Export
    </button>
  </div>
</div>

<!-- CONTENT -->
<div class="content">

  <!-- METRIC CARDS -->
  <div class="metrics">
    <div class="metric-card">
      <div class="metric-icon green">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.7">
          <path d="M3 10l5 5 9-9"/>
        </svg>
      </div>
      <div class="metric-body">
        <div class="metric-label">Selesai Hari Ini</div>
        <div class="metric-value">24</div>
        <div class="metric-sub">+3 dari kemarin</div>
      </div>
    </div>
    <div class="metric-card">
      <div class="metric-icon amber">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#854F0B" stroke-width="1.7">
          <circle cx="10" cy="10" r="8"/>
          <path d="M10 6v4l2.5 2.5"/>
        </svg>
      </div>
      <div class="metric-body">
        <div class="metric-label">Sedang Diproses</div>
        <div class="metric-value">5</div>
        <div class="metric-sub">Perlu perhatian</div>
      </div>
    </div>
    <div class="metric-card">
      <div class="metric-icon blue">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#185FA5" stroke-width="1.7">
          <rect x="3" y="5" width="14" height="12" rx="2"/>
          <path d="M3 9h14M7 5V3M13 5V3"/>
        </svg>
      </div>
      <div class="metric-body">
        <div class="metric-label">Total Pesanan</div>
        <div class="metric-value">31</div>
        <div class="metric-sub">Hari ini</div>
      </div>
    </div>
    <div class="metric-card">
      <div class="metric-icon green">
        <svg width="18" height="18" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.7">
          <path d="M10 3v14M6 7h6a2 2 0 010 4H7a2 2 0 010 4h7"/>
        </svg>
      </div>
      <div class="metric-body">
        <div class="metric-label">Pendapatan Hari Ini</div>
        <div class="metric-value">Rp 847k</div>
        <div class="metric-sub">+12% dari kemarin</div>
      </div>
    </div>
  </div>

  <!-- TABLE PANEL -->
  <div class="panel">
    <div class="panel-header">
      <span class="panel-title">Daftar Pesanan</span>

      <div class="filter-tabs" id="filterTabs">
        <button class="filter-tab active" onclick="setFilter('semua', this)">Semua</button>
        <button class="filter-tab" onclick="setFilter('selesai', this)">Selesai</button>
        <button class="filter-tab" onclick="setFilter('proses', this)">Diproses</button>
        <button class="filter-tab" onclick="setFilter('pending', this)">Pending</button>
        <button class="filter-tab" onclick="setFilter('batal', this)">Dibatalkan</button>
      </div>

      <button class="date-filter">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
          <rect x="2" y="3" width="12" height="11" rx="2"/>
          <path d="M2 7h12M6 3V1M10 3V1"/>
        </svg>
        Hari Ini
      </button>
    </div>

    <div class="table-wrap">
      <table id="orderTable">
        <thead>
          <tr>
            <th>No. Pesanan</th>
            <th>Item</th>
            <th>Metode Bayar</th>
            <th>Total</th>
            <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody id="tableBody"></tbody>
      </table>
    </div>

    <div class="panel-footer">
      <span class="pag-info" id="pagInfo">Menampilkan 1–10 dari 31 pesanan</span>
      <div class="pag-btns">
        <button class="pag-btn">
          <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M8 2L4 6l4 4"/></svg>
        </button>
        <button class="pag-btn active">1</button>
        <button class="pag-btn">2</button>
        <button class="pag-btn">3</button>
        <button class="pag-btn">
          <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 2l4 4-4 4"/></svg>
        </button>
      </div>
    </div>
  </div>

</div>

<!-- DETAIL DRAWER -->
<div class="drawer-overlay" id="drawerOverlay" onclick="closeDrawer()"></div>
<div class="drawer" id="drawer">
  <div class="drawer-header">
    <div>
      <div class="drawer-title" id="drawerTitle">Detail Pesanan</div>
      <div class="drawer-sub" id="drawerSub">—</div>
    </div>
    <button class="drawer-close" onclick="closeDrawer()">
      <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.8">
        <line x1="1" y1="1" x2="12" y2="12"/><line x1="12" y1="1" x2="1" y2="12"/>
      </svg>
    </button>
  </div>
  <div class="drawer-body" id="drawerBody"></div>
  <div class="drawer-footer">
    <button class="btn-print">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
        <path d="M4 6V2h8v4M4 12H2V7h12v5h-2M4 10h8v4H4v-4z"/>
      </svg>
      Cetak Struk
    </button>
    <button class="btn-cancel">
      <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
        <circle cx="8" cy="8" r="6.5"/>
        <line x1="5.5" y1="5.5" x2="10.5" y2="10.5"/>
        <line x1="10.5" y1="5.5" x2="5.5" y2="10.5"/>
      </svg>
      Batalkan
    </button>
  </div>
</div>

<script>
  // ── DATA DUMMY ──
  const orders = [
    { id:'#ORD-001', time:'08:12', items:[{e:'🍳',n:'Nasi Goreng',q:1,p:18000},{e:'🍵',n:'Teh Manis',q:2,p:4000}], method:'cash',     status:'selesai', kasir:'Budi' },
    { id:'#ORD-002', time:'08:35', items:[{e:'🍗',n:'Ayam Bakar',q:2,p:22000},{e:'🧋',n:'Es Teh',q:2,p:5000}],   method:'qris',     status:'selesai', kasir:'Ani' },
    { id:'#ORD-003', time:'08:57', items:[{e:'🍜',n:'Mie Goreng',q:1,p:15000},{e:'🍊',n:'Es Jeruk',q:1,p:5000}], method:'transfer', status:'proses',  kasir:'Budi' },
    { id:'#ORD-004', time:'09:10', items:[{e:'🍲',n:'Soto Ayam',q:1,p:20000}],                                    method:'cash',     status:'selesai', kasir:'Ani' },
    { id:'#ORD-005', time:'09:22', items:[{e:'🥞',n:'Martabak',q:1,p:25000},{e:'☕',n:'Kopi Hitam',q:1,p:6000}],  method:'qris',     status:'selesai', kasir:'Rudi' },
    { id:'#ORD-006', time:'09:45', items:[{e:'🍌',n:'Pisang Goreng',q:3,p:8000},{e:'🍵',n:'Teh Manis',q:1,p:4000}],method:'cash',   status:'batal',   kasir:'Budi' },
    { id:'#ORD-007', time:'10:01', items:[{e:'🥥',n:'Es Kelapa',q:2,p:9000},{e:'🥠',n:'Kerupuk',q:2,p:3000}],    method:'cash',     status:'selesai', kasir:'Ani' },
    { id:'#ORD-008', time:'10:18', items:[{e:'🍮',n:'Puding',q:2,p:7000},{e:'☕',n:'Kopi Hitam',q:2,p:6000}],     method:'qris',     status:'proses',  kasir:'Rudi' },
    { id:'#ORD-009', time:'10:33', items:[{e:'🍢',n:'Bakso',q:1,p:12000},{e:'🧋',n:'Es Teh',q:1,p:5000}],         method:'transfer', status:'pending', kasir:'Budi' },
    { id:'#ORD-010', time:'10:50', items:[{e:'🍳',n:'Nasi Goreng',q:2,p:18000},{e:'🥑',n:'Jus Alpukat',q:1,p:13000}],method:'qris', status:'selesai', kasir:'Ani' },
  ];

  let activeFilter = 'semua';

  function fmt(n) { return 'Rp ' + n.toLocaleString('id-ID'); }

  function getTotal(items) {
    return items.reduce((a, i) => a + i.p * i.q, 0);
  }

  function methodBadge(m) {
    const map = {
      cash:     { cls:'method-cash',     icon:'💵', label:'Tunai' },
      qris:     { cls:'method-qris',     icon:'📱', label:'QRIS' },
      transfer: { cls:'method-transfer', icon:'🏦', label:'Transfer' },
    };
    const d = map[m] || { cls:'method-cash', icon:'💵', label:m };
    return `<span class="method-badge ${d.cls}">${d.icon} ${d.label}</span>`;
  }

  function statusBadge(s) {
    const map = {
      selesai: { cls:'status-selesai', label:'Selesai' },
      proses:  { cls:'status-proses',  label:'Diproses' },
      pending: { cls:'status-pending', label:'Pending' },
      batal:   { cls:'status-batal',   label:'Dibatalkan' },
    };
    const d = map[s] || { cls:'status-pending', label:s };
    return `<span class="status-badge ${d.cls}"><span class="status-dot"></span>${d.label}</span>`;
  }

  function renderTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    const body = document.getElementById('tableBody');

    const filtered = orders.filter(o => {
      const matchFilter = activeFilter === 'semua' || o.status === activeFilter;
      const matchSearch = o.id.toLowerCase().includes(q);
      return matchFilter && matchSearch;
    });

    if (filtered.length === 0) {
      body.innerHTML = `<tr><td colspan="6" style="text-align:center;padding:40px;color:var(--gray-400);">Tidak ada pesanan ditemukan</td></tr>`;
      return;
    }

    body.innerHTML = filtered.map(o => {
      const total = getTotal(o.items);
      const preview = o.items[0].n + (o.items.length > 1 ? `` : '');
      const more = o.items.length > 1 ? `<span class="items-more">+${o.items.length - 1}</span>` : '';
      return `
        <tr onclick="openDrawer('${o.id}')" data-id="${o.id}">
          <td>
            <div class="order-id">${o.id}</div>
            <div class="order-time">${o.time} · ${o.kasir}</div>
          </td>
          <td>
            <span class="items-preview">${preview}</span>${more}
          </td>
          <td>${methodBadge(o.method)}</td>
          <td><span class="total-val">${fmt(total)}</span></td>
          <td>${statusBadge(o.status)}</td>
          <td onclick="event.stopPropagation()">
            <div class="action-btns">
              <button class="action-btn" title="Lihat detail" onclick="openDrawer('${o.id}')">
                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><circle cx="8" cy="8" r="3"/><path d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z"/></svg>
              </button>
              <button class="action-btn" title="Cetak struk">
                <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M4 6V2h8v4M4 12H2V7h12v5h-2M4 10h8v4H4v-4z"/></svg>
              </button>
            </div>
          </td>
        </tr>`;
    }).join('');

    document.getElementById('pagInfo').textContent = `Menampilkan ${filtered.length} dari ${orders.length} pesanan`;
  }

  function setFilter(filter, btn) {
    activeFilter = filter;
    document.querySelectorAll('.filter-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    renderTable();
  }

  function filterTable() { renderTable(); }

  // ── DRAWER ──
  function openDrawer(id) {
    const o = orders.find(x => x.id === id);
    if (!o) return;

    // highlight row
    document.querySelectorAll('tbody tr').forEach(r => r.classList.remove('selected'));
    const row = document.querySelector(`tr[data-id="${id}"]`);
    if (row) row.classList.add('selected');

    const total = getTotal(o.items);
    const pajak = Math.round(total * 0.1);

    document.getElementById('drawerTitle').textContent = o.id;
    document.getElementById('drawerSub').textContent = `${o.time} WIB · Kasir: ${o.kasir}`;

    document.getElementById('drawerBody').innerHTML = `
      <div class="drawer-section">
        <div class="drawer-section-title">Info Pesanan</div>
        <div class="info-grid">
          <div class="info-item">
            <div class="info-label">Status</div>
            <div class="info-val">${statusBadge(o.status)}</div>
          </div>
          <div class="info-item">
            <div class="info-label">Metode Bayar</div>
            <div class="info-val">${methodBadge(o.method)}</div>
          </div>
          <div class="info-item">
            <div class="info-label">Kasir</div>
            <div class="info-val">${o.kasir}</div>
          </div>
          <div class="info-item">
            <div class="info-label">Waktu</div>
            <div class="info-val">${o.time} WIB</div>
          </div>
        </div>
      </div>

      <div class="drawer-section">
        <div class="drawer-section-title">Item Pesanan</div>
        ${o.items.map(i => `
          <div class="item-row">
            <div class="item-emoji-sm">${i.e}</div>
            <div class="item-row-info">
              <div class="item-row-name">${i.n}</div>
              <div class="item-row-qty">${i.q}x @ ${fmt(i.p)}</div>
            </div>
            <div class="item-row-price">${fmt(i.p * i.q)}</div>
          </div>`).join('')}
      </div>

      <div class="drawer-section">
        <div class="drawer-section-title">Ringkasan Pembayaran</div>
        <div class="summary-row">
          <span class="lbl">Subtotal</span>
          <span class="val">${fmt(total)}</span>
        </div>
        <div class="summary-row">
          <span class="lbl">Pajak (10%)</span>
          <span class="val">${fmt(pajak)}</span>
        </div>
        <div class="summary-row">
          <span class="lbl">Diskon</span>
          <span class="val" style="color:var(--green-600)">— Rp 0</span>
        </div>
        <div class="summary-row total">
          <span class="lbl">Total</span>
          <span class="val">${fmt(total + pajak)}</span>
        </div>
      </div>
    `;

    document.getElementById('drawerOverlay').classList.add('open');
    document.getElementById('drawer').classList.add('open');
  }

  function closeDrawer() {
    document.getElementById('drawerOverlay').classList.remove('open');
    document.getElementById('drawer').classList.remove('open');
    document.querySelectorAll('tbody tr').forEach(r => r.classList.remove('selected'));
  }

  // init
  renderTable();
</script>

</body>
</html>

@endsection
