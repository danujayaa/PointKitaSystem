@extends('layouts.app')

@section('title','Kasir')

@section('content')
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Kasir — PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/cashier.css') }}">
</head>
<body>

<!-- KASIR MAIN -->
<div class="main-kasir">

  <!-- LEFT: PRODUK -->
  <div class="kasir-left">
    <div class="kasir-topbar">
      <span class="kasir-title">Kasir</span>
      <div class="search-wrap">
        <svg class="search-icon-abs" width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="7" cy="7" r="4.5"/><line x1="10.5" y1="10.5" x2="14" y2="14"/></svg>
        <input type="text" class="search-input" placeholder="Cari produk...">
      </div>
      <div class="cat-tabs">
        <button class="cat-tab active" onclick="setTab(this)">Semua</button>
        <button class="cat-tab" onclick="setTab(this)">Makanan</button>
        <button class="cat-tab" onclick="setTab(this)">Minuman</button>
        <button class="cat-tab" onclick="setTab(this)">Snack</button>
      </div>
    </div>
    <div class="product-area">
      <div class="product-grid" id="prodGrid">
        <!-- js rendered -->
      </div>
    </div>
  </div>

  <!-- RIGHT: CART -->
  <div class="kasir-right">
    <div class="cart-header">
      <div class="cart-title">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2 2h2.5l2.2 10h10.3l2.2-7H7"/><circle cx="9" cy="19" r="1.5" fill="currentColor" stroke="none"/><circle cx="17" cy="19" r="1.5" fill="currentColor" stroke="none"/></svg>
        Pesanan
        <span class="cart-count" id="cartCount">0</span>
      </div>
      <button class="btn-clear" onclick="clearCart()">Hapus Semua</button>
    </div>

    <div class="cart-items" id="cartItems">
      <div class="cart-empty">
        <svg width="48" height="48" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6h6l5 22h20l5-14H17"/><circle cx="21" cy="41" r="3"/><circle cx="37" cy="41" r="3"/></svg>
        <p>Belum ada item ditambahkan</p>
      </div>
    </div>

    <div class="cart-footer">
      <div class="summary-row"><span>Subtotal</span><span id="subtotal">Rp 0</span></div>
      <div class="summary-row"><span>Pajak (10%)</span><span id="taxVal">Rp 0</span></div>
      <div class="summary-row"><span>Diskon</span><span style="color:var(--g600)">— Rp 0</span></div>
      <div class="summary-row total"><span>Total</span><span id="totalVal">Rp 0</span></div>
      <button class="btn-bayar" id="btnBayar" onclick="openPayment()" disabled>
        <svg width="15" height="15" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="14" height="10" rx="2"/><path d="M2 9h14"/><path d="M6 13h2"/></svg>
        Proses Pembayaran
      </button>
    </div>
  </div>
</div>

<!-- PAYMENT MODAL -->
<div class="overlay" id="payOverlay" onclick="closePayOutside(event)">
  <div class="modal" id="payModal">
    <div class="modal-header">
      <span class="modal-title">Proses Pembayaran</span>
      <button class="modal-close" onclick="closePayment()"><svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor" stroke-width="1.8"><line x1="1" y1="1" x2="12" y2="12"/><line x1="12" y1="1" x2="1" y2="12"/></svg></button>
    </div>
    <div class="modal-body" id="payBody"></div>
    <div class="modal-footer" id="payFooter">
      <button class="btn-batal" onclick="closePayment()">Batal</button>
      <button class="btn-konfirmasi" onclick="konfirmasi()">Konfirmasi Bayar</button>
    </div>
  </div>
</div>

<script>
const products = [
  {id:1,name:'Nasi Goreng',price:18000,cat:'Makanan',emoji:'🍳',stock:15},
  {id:2,name:'Ayam Bakar',price:22000,cat:'Makanan',emoji:'🍗',stock:8},
  {id:3,name:'Soto Ayam',price:20000,cat:'Makanan',emoji:'🍲',stock:12},
  {id:4,name:'Mie Goreng',price:15000,cat:'Makanan',emoji:'🍜',stock:20},
  {id:5,name:'Martabak',price:25000,cat:'Makanan',emoji:'🥞',stock:6},
  {id:6,name:'Bakso',price:12000,cat:'Makanan',emoji:'🍢',stock:18},
  {id:7,name:'Es Jeruk',price:5000,cat:'Minuman',emoji:'🍊',stock:30},
  {id:8,name:'Teh Manis',price:4000,cat:'Minuman',emoji:'🍵',stock:30},
  {id:9,name:'Es Teh',price:5000,cat:'Minuman',emoji:'🧋',stock:25},
  {id:10,name:'Kopi Hitam',price:6000,cat:'Minuman',emoji:'☕',stock:22},
  {id:11,name:'Es Kelapa',price:9000,cat:'Minuman',emoji:'🥥',stock:10},
  {id:12,name:'Jus Alpukat',price:13000,cat:'Minuman',emoji:'🥑',stock:8},
  {id:13,name:'Pisang Goreng',price:8000,cat:'Snack',emoji:'🍌',stock:20},
  {id:14,name:'Kerupuk',price:3000,cat:'Snack',emoji:'🥠',stock:50},
  {id:15,name:'Onde-onde',price:5000,cat:'Snack',emoji:'🍡',stock:15},
  {id:16,name:'Puding',price:7000,cat:'Snack',emoji:'🍮',stock:12},
];

let cart={};
let selMethod='cash';

function fmt(n){return'Rp '+n.toLocaleString('id-ID')}

function renderProducts(){
  const grid=document.getElementById('prodGrid');
  grid.innerHTML=products.map(p=>`
    <div class="prod-card${p.stock===0?' out':''}" onclick="addToCart(${p.id})">
      <div class="prod-thumb">${p.emoji}</div>
      <div class="prod-info">
        <div class="prod-name">${p.name}</div>
        <div class="prod-price">${fmt(p.price)}</div>
        <div class="prod-stock">Stok: ${p.stock}</div>
      </div>
    </div>`).join('');
}

function addToCart(id){
  const p=products.find(x=>x.id===id);
  if(!cart[id])cart[id]={...p,qty:0};
  if(cart[id].qty>=p.stock)return;
  cart[id].qty++;
  renderCart();
}

function changeQty(id,d){
  if(!cart[id])return;
  cart[id].qty+=d;
  if(cart[id].qty<=0)delete cart[id];
  renderCart();
}

function clearCart(){cart={};renderCart();}

function renderCart(){
  const items=Object.values(cart).filter(i=>i.qty>0);
  const cont=document.getElementById('cartItems');
  document.getElementById('cartCount').textContent=items.reduce((a,i)=>a+i.qty,0);
  if(!items.length){
    cont.innerHTML=`<div class="cart-empty"><svg width="48" height="48" viewBox="0 0 48 48" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6h6l5 22h20l5-14H17"/><circle cx="21" cy="41" r="3"/><circle cx="37" cy="41" r="3"/></svg><p>Belum ada item</p></div>`;
    document.getElementById('btnBayar').disabled=true;
    updateTotals(0);return;
  }
  cont.innerHTML=items.map(i=>`
    <div class="cart-item">
      <div class="cart-emoji">${i.emoji}</div>
      <div class="cart-item-info">
        <div class="cart-item-name">${i.name}</div>
        <div class="cart-item-price">${fmt(i.price)} × ${i.qty}</div>
      </div>
      <div class="qty-ctrl">
        <button class="qty-btn" onclick="changeQty(${i.id},-1)">−</button>
        <span class="qty-val">${i.qty}</span>
        <button class="qty-btn" onclick="changeQty(${i.id},1)">+</button>
      </div>
    </div>`).join('');
  const sub=items.reduce((a,i)=>a+i.price*i.qty,0);
  updateTotals(sub);
  document.getElementById('btnBayar').disabled=false;
}

function updateTotals(sub){
  const tax=Math.round(sub*.1);
  document.getElementById('subtotal').textContent=fmt(sub);
  document.getElementById('taxVal').textContent=fmt(tax);
  document.getElementById('totalVal').textContent=fmt(sub+tax);
}

function getTotal(){
  const sub=Object.values(cart).filter(i=>i.qty>0).reduce((a,i)=>a+i.price*i.qty,0);
  return sub+Math.round(sub*.1);
}

function openPayment(){
  selMethod='cash';
  const total=getTotal();
  document.getElementById('payBody').innerHTML=`
    <div class="pay-total-box">
      <div class="pay-total-lbl">Total Pembayaran</div>
      <div class="pay-total-val">${fmt(total)}</div>
    </div>
    <p style="font-size:12.5px;font-weight:600;color:var(--gray-600);margin-bottom:10px">Metode Pembayaran</p>
    <div class="method-grid">
      <button class="method-btn selected" id="m-cash" onclick="selectMethod('cash')"><span class="m-icon">💵</span><span class="m-lbl">Tunai</span></button>
      <button class="method-btn" id="m-qris" onclick="selectMethod('qris')"><span class="m-icon">📱</span><span class="m-lbl">QRIS</span></button>
      <button class="method-btn" id="m-transfer" onclick="selectMethod('transfer')"><span class="m-icon">🏦</span><span class="m-lbl">Transfer</span></button>
    </div>
    <div id="cashSection">
      <div class="cash-input-wrap">
        <div class="cash-input-lbl">Uang yang diterima</div>
        <input type="number" class="cash-input" id="cashInput" placeholder="0" oninput="calcChange(${total})">
      </div>
      <div class="kembalian-row">
        <span style="color:var(--gray-600)">Kembalian</span>
        <span class="kembalian-val" id="changeVal">—</span>
      </div>
    </div>`;
  document.getElementById('payOverlay').classList.add('open');
}

function selectMethod(m){
  selMethod=m;
  ['cash','qris','transfer'].forEach(k=>{
    document.getElementById('m-'+k).classList.toggle('selected',k===m);
  });
  document.getElementById('cashSection').style.display=m==='cash'?'block':'none';
}

function calcChange(total){
  const cash=parseInt(document.getElementById('cashInput').value)||0;
  const change=cash-total;
  const el=document.getElementById('changeVal');
  el.textContent=change>=0?fmt(change):'Kurang '+fmt(Math.abs(change));
  el.style.color=change>=0?'var(--g600)':'var(--r600)';
}

function konfirmasi(){
  const total=getTotal();
  if(selMethod==='cash'){
    const cash=parseInt(document.getElementById('cashInput').value)||0;
    if(cash<total){alert('Uang kurang!');return;}
    const change=cash-total;
    document.getElementById('payBody').innerHTML=`
      <div class="success-screen">
        <div class="success-icon"><svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="#3B6D11" stroke-width="2.5"><path d="M5 14l6 6 12-10"/></svg></div>
        <div class="success-title">Pembayaran Berhasil!</div>
        <div class="success-sub">Kembalian untuk pelanggan</div>
        <div class="success-change">${fmt(change)}</div>
        <div class="success-sub" style="margin-top:4px">Total: ${fmt(total)}</div>
      </div>`;
    document.getElementById('payFooter').innerHTML=`<button class="btn-konfirmasi" style="flex:1" onclick="finishTx()">Selesai & Cetak Struk</button>`;
  } else {
    document.getElementById('payBody').innerHTML=`
      <div class="success-screen">
        <div class="success-icon"><svg width="28" height="28" viewBox="0 0 28 28" fill="none" stroke="#3B6D11" stroke-width="2.5"><path d="M5 14l6 6 12-10"/></svg></div>
        <div class="success-title">Pembayaran Berhasil!</div>
        <div class="success-sub">${selMethod==='qris'?'QRIS':'Transfer Bank'} · ${fmt(total)}</div>
      </div>`;
    document.getElementById('payFooter').innerHTML=`<button class="btn-konfirmasi" style="flex:1" onclick="finishTx()">Selesai & Cetak Struk</button>`;
  }
}

function finishTx(){cart={};renderCart();closePayment();}
function closePayment(){document.getElementById('payOverlay').classList.remove('open')}
function closePayOutside(e){if(e.target.id==='payOverlay')closePayment()}
function setTab(btn){document.querySelectorAll('.cat-tab').forEach(t=>t.classList.remove('active'));btn.classList.add('active')}

function toggleSidebar(){
  const sb=document.getElementById('sidebar');sb.classList.toggle('collapsed');
  localStorage.setItem('sb_collapsed',sb.classList.contains('collapsed'));
}
window.addEventListener('load',()=>{
  if(localStorage.getItem('sb_collapsed')==='true')document.getElementById('sidebar').classList.add('collapsed');
  renderProducts();
});
</script>
</body>
</html>
@endsection
