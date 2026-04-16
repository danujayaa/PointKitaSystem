@extends('layouts.app')

@section('title','Produk')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Produk</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/product.css') }}">
</head>
<body>

<div class="app">

  <!-- SIDEBAR -->
  <aside class="sidebar" id="sidebar">
    <div class="sidebar-header">
      <span class="sidebar-label">Kategori</span>
      <button class="icon-btn" onclick="addCategory()" title="Tambah kategori">
        <svg width="14" height="14" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8">
          <line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/>
        </svg>
      </button>
    </div>
    <nav class="cat-list" id="catList">
      <div class="cat-item active" onclick="setActive(this)"><span class="cat-dot"></span> Semua</div>
      <div class="cat-item" onclick="setActive(this)"><span class="cat-dot"></span> Makanan</div>
      <div class="cat-item" onclick="setActive(this)"><span class="cat-dot"></span> Minuman</div>
      <div class="cat-item" onclick="setActive(this)"><span class="cat-dot"></span> Snack</div>
      <div class="cat-item" onclick="setActive(this)"><span class="cat-dot"></span> Dessert</div>
    </nav>
  </aside>

  <!-- MAIN -->
  <div class="main">

    <!-- TOPBAR -->
    <header class="topbar">
      <button class="toggle-btn" onclick="toggleSidebar()" title="Toggle sidebar">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
          <line x1="2" y1="4" x2="14" y2="4"/>
          <line x1="2" y1="8" x2="14" y2="8"/>
          <line x1="2" y1="12" x2="14" y2="12"/>
        </svg>
      </button>
      <h1 class="page-title">Produk</h1>
      <div class="topbar-right">
        <div class="search-wrap">
          <svg class="search-icon" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
            <circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/>
          </svg>
          <input type="text" class="search-input" placeholder="Cari produk...">
        </div>
        <button class="cart-btn" onclick="openCart()" title="Keranjang">
          <svg width="20" height="20" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.6">
            <path d="M2 2h2.5l2.2 10h10.3l2.2-7H7"/>
            <circle cx="9" cy="19" r="1.5" fill="currentColor" stroke="none"/>
            <circle cx="17" cy="19" r="1.5" fill="currentColor" stroke="none"/>
          </svg>
          <span class="cart-badge hidden" id="cartBadge">0</span>
        </button>
      </div>
    </header>

    <!-- PRODUCT GRID -->
    <div class="product-area">
      <div class="product-grid">

        <!-- Baris 1 -->
        <div class="product-card" onclick="addToCart('Es Jeruk',5000,'🍊')">
          <div class="prod-img"><span>🍊</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Es Jeruk</div>
            <div class="prod-price">Rp 5.000</div>
            <button class="btn-add-cart" onclick="addToCart('Es Jeruk',5000,'🍊');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Nasi Goreng',18000,'🍳')">
          <div class="prod-img"><span>🍳</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Nasi Goreng</div>
            <div class="prod-price">Rp 18.000</div>
            <button class="btn-add-cart" onclick="addToCart('Nasi Goreng',18000,'🍳');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Teh Manis',4000,'🍵')">
          <div class="prod-img"><span>🍵</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Teh Manis</div>
            <div class="prod-price">Rp 4.000</div>
            <button class="btn-add-cart" onclick="addToCart('Teh Manis',4000,'🍵');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Ayam Bakar',22000,'🍗')">
          <div class="prod-img"><span>🍗</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Ayam Bakar</div>
            <div class="prod-price">Rp 22.000</div>
            <button class="btn-add-cart" onclick="addToCart('Ayam Bakar',22000,'🍗');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <!-- Baris 2 -->
        <div class="product-card" onclick="addToCart('Pisang Goreng',8000,'🍌')">
          <div class="prod-img"><span>🍌</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Pisang Goreng</div>
            <div class="prod-price">Rp 8.000</div>
            <button class="btn-add-cart" onclick="addToCart('Pisang Goreng',8000,'🍌');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Es Teh',5000,'🧋')">
          <div class="prod-img"><span>🧋</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Es Teh</div>
            <div class="prod-price">Rp 5.000</div>
            <button class="btn-add-cart" onclick="addToCart('Es Teh',5000,'🧋');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Mie Goreng',15000,'🍜')">
          <div class="prod-img"><span>🍜</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Mie Goreng</div>
            <div class="prod-price">Rp 15.000</div>
            <button class="btn-add-cart" onclick="addToCart('Mie Goreng',15000,'🍜');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Kerupuk',3000,'🥠')">
          <div class="prod-img"><span>🥠</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Kerupuk</div>
            <div class="prod-price">Rp 3.000</div>
            <button class="btn-add-cart" onclick="addToCart('Kerupuk',3000,'🥠');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <!-- Baris 3 -->
        <div class="product-card" onclick="addToCart('Soto Ayam',20000,'🍲')">
          <div class="prod-img"><span>🍲</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Soto Ayam</div>
            <div class="prod-price">Rp 20.000</div>
            <button class="btn-add-cart" onclick="addToCart('Soto Ayam',20000,'🍲');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Es Kelapa',9000,'🥥')">
          <div class="prod-img"><span>🥥</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Es Kelapa</div>
            <div class="prod-price">Rp 9.000</div>
            <button class="btn-add-cart" onclick="addToCart('Es Kelapa',9000,'🥥');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Puding',7000,'🍮')">
          <div class="prod-img"><span>🍮</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Puding</div>
            <div class="prod-price">Rp 7.000</div>
            <button class="btn-add-cart" onclick="addToCart('Puding',7000,'🍮');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Martabak',25000,'🥞')">
          <div class="prod-img"><span>🥞</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Martabak</div>
            <div class="prod-price">Rp 25.000</div>
            <button class="btn-add-cart" onclick="addToCart('Martabak',25000,'🥞');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <!-- Baris 4 -->
        <div class="product-card" onclick="addToCart('Bakso',12000,'🍢')">
          <div class="prod-img"><span>🍢</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Bakso</div>
            <div class="prod-price">Rp 12.000</div>
            <button class="btn-add-cart" onclick="addToCart('Bakso',12000,'🍢');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Kopi Hitam',6000,'☕')">
          <div class="prod-img"><span>☕</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Kopi Hitam</div>
            <div class="prod-price">Rp 6.000</div>
            <button class="btn-add-cart" onclick="addToCart('Kopi Hitam',6000,'☕');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Onde-onde',5000,'🟡')">
          <div class="prod-img"><span>🍡</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Onde-onde</div>
            <div class="prod-price">Rp 5.000</div>
            <button class="btn-add-cart" onclick="addToCart('Onde-onde',5000,'🍡');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

        <div class="product-card" onclick="addToCart('Jus Alpukat',13000,'🥑')">
          <div class="prod-img"><span>🥑</span>
            <button class="menu-btn" onclick="toggleDropdown(event,this)">&#8942;</button>
            <div class="dropdown-menu">
              <div onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M11 2l3 3-9 9H2v-3L11 2z"/></svg>Edit</div>
              <div class="del" onclick="event.stopPropagation()"><svg width="12" height="12" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6"><polyline points="3,5 13,5"/><path d="M5 5V3h6v2M4 5l1 9h6l1-9"/></svg>Hapus</div>
            </div>
          </div>
          <div class="prod-info">
            <div class="prod-name">Jus Alpukat</div>
            <div class="prod-price">Rp 13.000</div>
            <button class="btn-add-cart" onclick="addToCart('Jus Alpukat',13000,'🥑');event.stopPropagation()">
              <svg width="12" height="12" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="7" y1="1" x2="7" y2="13"/><line x1="1" y1="7" x2="13" y2="7"/></svg>Tambah
            </button>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>

<!-- MODAL KERANJANG -->
<div class="overlay" id="overlay" onclick="closeCartOutside(event)">
  <div class="modal">
    <div class="modal-header">
      <div class="modal-title">
        <svg width="16" height="16" viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.6">
          <path d="M2 2h2.5l2.2 10h10.3l2.2-7H7"/>
          <circle cx="9" cy="19" r="1.5" fill="currentColor" stroke="none"/>
          <circle cx="17" cy="19" r="1.5" fill="currentColor" stroke="none"/>
        </svg>
        Keranjang Belanja
      </div>
      <button class="modal-close" onclick="closeCart()">
        <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.8">
          <line x1="1" y1="1" x2="12" y2="12"/><line x1="12" y1="1" x2="1" y2="12"/>
        </svg>
      </button>
    </div>
    <div class="modal-body" id="cartBody"></div>
    <div class="modal-footer" id="cartFooter">
      <div class="total-row">
        <span class="total-label">Total Pembayaran</span>
        <span class="total-val" id="cartTotal">Rp 0</span>
      </div>
      <button class="btn-checkout">
        <svg width="15" height="15" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M3 9l4 4 8-8"/>
        </svg>
        Bayar Sekarang
      </button>
    </div>
  </div>
</div>

<script>
  // Kategori aktif
  function setActive(el) {
    document.querySelectorAll('.cat-item').forEach(i => i.classList.remove('active'));
    el.classList.add('active');
  }

  // Tambah kategori baru
  function addCategory() {
    const name = prompt('Nama kategori baru:');
    if (!name || !name.trim()) return;
    const list = document.getElementById('catList');
    const div = document.createElement('div');
    div.className = 'cat-item';
    div.innerHTML = '<span class="cat-dot"></span> ' + name.trim();
    div.setAttribute('onclick', 'setActive(this)');
    list.appendChild(div);
  }

  // Toggle sidebar
  function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('collapsed');
  }

  // Dropdown menu kartu produk
  function toggleDropdown(e, btn) {
    e.stopPropagation();
    const menu = btn.nextElementSibling;
    const isOpen = menu.style.display === 'block';
    closeAllDropdowns();
    menu.style.display = isOpen ? 'none' : 'block';
  }
  function closeAllDropdowns() {
    document.querySelectorAll('.dropdown-menu').forEach(d => d.style.display = 'none');
  }
  document.addEventListener('click', closeAllDropdowns);

  // Cart
  let cart = {};

  function fmt(n) {
    return 'Rp ' + n.toLocaleString('id-ID');
  }

  function addToCart(name, price, emoji) {
    if (!cart[name]) cart[name] = { name, price, emoji, qty: 0 };
    cart[name].qty++;
    updateBadge();
  }

  function changeQty(name, delta) {
    if (!cart[name]) return;
    cart[name].qty += delta;
    if (cart[name].qty <= 0) delete cart[name];
    updateBadge();
    openCart();
  }

  function updateBadge() {
    const total = Object.values(cart).reduce((a, b) => a + b.qty, 0);
    const badge = document.getElementById('cartBadge');
    badge.textContent = total;
    badge.classList.toggle('hidden', total === 0);
  }

  function openCart() {
    const body = document.getElementById('cartBody');
    const footer = document.getElementById('cartFooter');
    const items = Object.values(cart).filter(i => i.qty > 0);

    if (items.length === 0) {
      body.innerHTML = `
        <div class="cart-empty">
          <svg viewBox="0 0 22 22" fill="none" stroke="currentColor" stroke-width="1.4">
            <path d="M2 2h2.5l2.2 10h10.3l2.2-7H7"/>
            <circle cx="9" cy="19" r="1.5"/><circle cx="17" cy="19" r="1.5"/>
          </svg>
          <p>Keranjang masih kosong</p>
        </div>`;
      footer.style.display = 'none';
    } else {
      let total = 0;
      body.innerHTML = items.map(i => {
        total += i.price * i.qty;
        const safeName = i.name.replace(/'/g, "\\'");
        return `
          <div class="cart-item">
            <div class="item-emoji">${i.emoji}</div>
            <div class="item-info">
              <div class="item-name">${i.name}</div>
              <div class="item-price">${fmt(i.price)}</div>
            </div>
            <div class="item-qty">
              <button class="qty-btn" onclick="changeQty('${safeName}',-1)">&#8722;</button>
              <span class="qty-num">${i.qty}</span>
              <button class="qty-btn" onclick="changeQty('${safeName}',1)">&#43;</button>
            </div>
          </div>`;
      }).join('');
      document.getElementById('cartTotal').textContent = fmt(total);
      footer.style.display = 'block';
    }
    document.getElementById('overlay').classList.add('open');
  }

  function closeCart() {
    document.getElementById('overlay').classList.remove('open');
  }

  function closeCartOutside(e) {
    if (e.target === document.getElementById('overlay')) closeCart();
  }
</script>

</body>
</html>
@endsection
