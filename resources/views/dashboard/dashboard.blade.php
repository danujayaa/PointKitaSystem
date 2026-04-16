@extends('layouts.app')

@section('title','Dashboard — PointKita')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard - PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
</head>
<body>

<!-- TOPBAR -->
<div class="topbar">
  <div class="topbar-left">
    <span class="topbar-greeting">Selamat datang kembali 👋</span>
    <span class="topbar-name">Danu Jaya</span>
  </div>
  <div class="topbar-right">
    <div class="topbar-date">
      <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
        <rect x="2" y="3" width="12" height="11" rx="2"/><path d="M2 7h12M6 3V1M10 3V1"/>
      </svg>
      <span id="todayDate">—</span>
    </div>
    <!-- <button class="notif-btn">
      <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6">
        <path d="M10 2a6 6 0 00-6 6v3l-1.5 2.5h15L16 11V8a6 6 0 00-6-6z"/>
        <path d="M8 16a2 2 0 004 0"/>
      </svg>
      <span class="notif-dot"></span>
    </button>
    <div class="avatar">DJ</div> -->
  </div>
</div>

<!-- CONTENT -->
<div class="content">

  <!-- METRIC CARDS -->
  <div class="metrics">

    <div class="metric-card income">
      <div class="metric-top">
        <div class="metric-icon green">
          <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="#3B6D11" stroke-width="1.8">
            <path d="M10 3v14M6 7h6a2 2 0 010 4H7a2 2 0 010 4h7"/>
          </svg>
        </div>
        <span class="badge green">
          <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 7L5 3l3 4"/></svg>
          +20%
        </span>
      </div>
      <div>
        <div class="metric-label">Pemasukan Bulan Ini</div>
        <div class="metric-value">Rp 25 Juta</div>
        <div class="metric-sub">↑ Rp 4.2 juta dari bulan lalu</div>
      </div>
    </div>

    <div class="metric-card expense">
      <div class="metric-top">
        <div class="metric-icon red">
          <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="#A32D2D" stroke-width="1.8">
            <path d="M3 10h14M10 4l-4 6h8l-4-6zM10 16v-6"/>
          </svg>
        </div>
        <span class="badge red">
          <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 3L5 7l3-4"/></svg>
          -20%
        </span>
      </div>
      <div>
        <div class="metric-label">Pengeluaran Bulan Ini</div>
        <div class="metric-value">Rp 10 Juta</div>
        <div class="metric-sub">↓ Rp 2.5 juta dari bulan lalu</div>
      </div>
    </div>

    <div class="metric-card balance">
      <div class="metric-top">
        <div class="metric-icon blue">
          <svg width="17" height="17" viewBox="0 0 20 20" fill="none" stroke="#185FA5" stroke-width="1.8">
            <circle cx="10" cy="10" r="7.5"/><path d="M10 6v4l2.5 2.5"/>
          </svg>
        </div>
        <span class="badge neutral">0%</span>
      </div>
      <div>
        <div class="metric-label">Saldo Akhir</div>
        <div class="metric-value">Rp 15 Juta</div>
        <div class="metric-sub">Stabil dari bulan lalu</div>
      </div>
    </div>

  </div>

  <!-- CHART + TABEL -->
  <div class="two-col">

    <div style="display:flex;flex-direction:column;gap:18px;">

      <!-- CHART -->
      <div class="chart-card">
        <div class="card-header">
          <div>
            <div class="card-title">Grafik Pemasukan & Pengeluaran</div>
            <div class="card-sub">Perbandingan 7 hari terakhir</div>
          </div>
          <div class="chart-tabs">
            <button class="chart-tab active" onclick="switchChart('week',this)">Minggu</button>
            <button class="chart-tab" onclick="switchChart('month',this)">Bulan</button>
          </div>
        </div>
        <div class="chart-wrap">
          <canvas id="mainChart"></canvas>
        </div>
      </div>

      <!-- TABEL TRANSAKSI -->
      <div class="table-card">
        <div class="table-header-row">
          <span class="card-title" style="margin-right:auto">Transaksi Terbaru</span>
          <div class="search-wrap">
            <svg class="search-icon-abs" width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
              <circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/>
            </svg>
            <input type="text" class="search-input" placeholder="Cari transaksi...">
          </div>
        </div>
        <div style="overflow-x:auto">
          <table>
            <thead>
              <tr>
                <th>Produk</th>
                <th>Kategori</th>
                <th>Harga</th>
                <th>Qty</th>
                <th>Total</th>
                <th>Waktu</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><span style="font-weight:600">🍜 Mie Pedas</span></td>
                <td><span class="cat-pill cat-food">Makanan</span></td>
                <td>Rp 10.000</td>
                <td>2</td>
                <td style="font-weight:600">Rp 20.000</td>
                <td style="color:var(--gray-400);font-size:12px">09:14</td>
              </tr>
              <tr>
                <td><span style="font-weight:600">🍊 Es Jeruk</span></td>
                <td><span class="cat-pill cat-drink">Minuman</span></td>
                <td>Rp 5.000</td>
                <td>2</td>
                <td style="font-weight:600">Rp 10.000</td>
                <td style="color:var(--gray-400);font-size:12px">09:20</td>
              </tr>
              <tr>
                <td><span style="font-weight:600">🍗 Ayam Bakar</span></td>
                <td><span class="cat-pill cat-food">Makanan</span></td>
                <td>Rp 22.000</td>
                <td>1</td>
                <td style="font-weight:600">Rp 22.000</td>
                <td style="color:var(--gray-400);font-size:12px">10:05</td>
              </tr>
              <tr>
                <td><span style="font-weight:600">🧋 Es Teh</span></td>
                <td><span class="cat-pill cat-drink">Minuman</span></td>
                <td>Rp 5.000</td>
                <td>3</td>
                <td style="font-weight:600">Rp 15.000</td>
                <td style="color:var(--gray-400);font-size:12px">10:30</td>
              </tr>
              <tr>
                <td><span style="font-weight:600">🍲 Soto Ayam</span></td>
                <td><span class="cat-pill cat-food">Makanan</span></td>
                <td>Rp 20.000</td>
                <td>1</td>
                <td style="font-weight:600">Rp 20.000</td>
                <td style="color:var(--gray-400);font-size:12px">11:15</td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="table-footer">
          <span class="table-footer-info">5 transaksi ditampilkan</span>
          <button class="view-all">
            Lihat semua
            <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 6h8M7 3l3 3-3 3"/></svg>
          </button>
        </div>
      </div>

    </div>

    <!-- RIGHT COL -->
    <div class="right-col">

      <!-- CALENDAR -->
      <div class="calendar-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;">
          <span style="font-size:14px;font-weight:600">Kalender</span>
          <span style="font-size:12px;color:var(--gray-400)" id="calMonth">—</span>
        </div>
        <div id="calendar"></div>
      </div>

      <!-- PRODUK TERLARIS -->
      <div class="top-card">
        <div class="top-card-header">
          <span class="top-card-title">Produk Terlaris</span>
          <span style="font-size:12px;color:var(--gray-400)">Bulan ini</span>
        </div>

        <div class="product-item">
          <div class="product-rank gold">1</div>
          <div class="product-emoji">🍜</div>
          <div class="product-info">
            <div class="product-name">Mie Pedas</div>
            <div class="product-bar-wrap">
              <div class="product-bar-bg"><div class="product-bar-fill" style="width:100%"></div></div>
            </div>
            <div class="product-sold">120 terjual</div>
          </div>
          <div class="product-right">
            <span class="product-price">Rp 20.000</span>
            <div class="trend up">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 7L5 3l3 4"/></svg>
              +12%
            </div>
          </div>
        </div>

        <div class="product-item">
          <div class="product-rank silver">2</div>
          <div class="product-emoji">🍊</div>
          <div class="product-info">
            <div class="product-name">Es Jeruk</div>
            <div class="product-bar-wrap">
              <div class="product-bar-bg"><div class="product-bar-fill" style="width:79%;background:var(--blue-400)"></div></div>
            </div>
            <div class="product-sold">95 terjual</div>
          </div>
          <div class="product-right">
            <span class="product-price">Rp 10.000</span>
            <div class="trend down">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 3L5 7l3-4"/></svg>
              -5%
            </div>
          </div>
        </div>

        <div class="product-item">
          <div class="product-rank bronze">3</div>
          <div class="product-emoji">🍗</div>
          <div class="product-info">
            <div class="product-name">Ayam Bakar</div>
            <div class="product-bar-wrap">
              <div class="product-bar-bg"><div class="product-bar-fill" style="width:58%;background:var(--amber-400)"></div></div>
            </div>
            <div class="product-sold">70 terjual</div>
          </div>
          <div class="product-right">
            <span class="product-price">Rp 22.000</span>
            <div class="trend up">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 7L5 3l3 4"/></svg>
              +7%
            </div>
          </div>
        </div>

        <div class="product-item">
          <div class="product-rank" style="background:var(--gray-100);color:var(--gray-400)">4</div>
          <div class="product-emoji">🧋</div>
          <div class="product-info">
            <div class="product-name">Es Teh</div>
            <div class="product-bar-wrap">
              <div class="product-bar-bg"><div class="product-bar-fill" style="width:42%;background:var(--gray-200)"></div></div>
            </div>
            <div class="product-sold">51 terjual</div>
          </div>
          <div class="product-right">
            <span class="product-price">Rp 5.000</span>
            <div class="trend up">
              <svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 7L5 3l3 4"/></svg>
              +3%
            </div>
          </div>
        </div>

      </div>

    </div>
  </div>

</div>

<script>
  // Today date
  const now = new Date();
  const opts = { weekday:'long', year:'numeric', month:'long', day:'numeric' };
  document.getElementById('todayDate').textContent = now.toLocaleDateString('id-ID', opts);
  document.getElementById('calMonth').textContent = now.toLocaleDateString('id-ID', { month:'long', year:'numeric' });

  // Flatpickr
  flatpickr("#calendar", {
    inline: true,
    defaultDate: "today",
    monthSelectorType: "static",
  });

  // Chart.js data
  const chartData = {
    week: {
      labels: ['Sen','Sel','Rab','Kam','Jum','Sab','Min'],
      income:  [320, 410, 380, 500, 460, 620, 580],
      expense: [180, 220, 200, 260, 210, 300, 270],
    },
    month: {
      labels: ['Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'],
      income:  [8,10,12,9,14,16,13,18,15,21,19,25],
      expense: [5, 6, 7, 5, 8, 9, 7,10, 8,11,10,10],
    }
  };

  const ctx = document.getElementById('mainChart').getContext('2d');
  const chart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: chartData.week.labels,
      datasets: [
        {
          label: 'Pemasukan',
          data: chartData.week.income,
          backgroundColor: '#639922',
          borderRadius: 6,
          borderSkipped: false,
          barPercentage: 0.55,
        },
        {
          label: 'Pengeluaran',
          data: chartData.week.expense,
          backgroundColor: '#E2E0D8',
          borderRadius: 6,
          borderSkipped: false,
          barPercentage: 0.55,
        },
      ]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'top',
          align: 'end',
          labels: {
            boxWidth: 10, boxHeight: 10,
            borderRadius: 3,
            useBorderRadius: true,
            font: { family: 'Poppins', size: 11, weight: '500' },
            color: '#888780',
            padding: 14,
          }
        },
        tooltip: {
          backgroundColor: '#1E1E1C',
          titleFont: { family: 'Poppins', size: 11, weight: '600' },
          bodyFont:  { family: 'Poppins', size: 11 },
          padding: 10, cornerRadius: 8,
          callbacks: {
            label: ctx => ' Rp ' + ctx.raw.toLocaleString('id-ID') + (ctx.datasetIndex === 0 ? ' rb' : ' rb'),
          }
        }
      },
      scales: {
        x: {
          grid: { display: false },
          ticks: { font: { family: 'Poppins', size: 11 }, color: '#888780' },
          border: { display: false },
        },
        y: {
          grid: { color: '#F0EEE8', drawTicks: false },
          ticks: { font: { family: 'Poppins', size: 11 }, color: '#888780', padding: 8,
            callback: v => 'Rp ' + v + 'rb',
          },
          border: { display: false },
        }
      }
    }
  });

  function switchChart(period, btn) {
    document.querySelectorAll('.chart-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
    const d = chartData[period];
    chart.data.labels = d.labels;
    chart.data.datasets[0].data = d.income;
    chart.data.datasets[1].data = d.expense;
    chart.update();
  }
</script>

</body>
</html>

@endsection
