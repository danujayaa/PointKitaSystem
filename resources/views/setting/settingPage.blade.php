@extends('layouts.app')

@section('title','Pengaturan - PointKita')

@section('content')

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pengaturan — PointKita</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/setting.css') }}">
</head>
<body>

<!-- MAIN -->
<div>
  <div class="topbar">
    <span class="topbar-title">Pengaturan</span>
    <div class="topbar-right">
      <button class="btn btn-ghost">
        <svg width="13" height="13" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M13 8A5 5 0 113 8"/><path d="M13 4v4h-4"/></svg>
        Reset Default
      </button>
      <button class="btn btn-primary" onclick="showSave()">
        <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9v3h10V9M7 2v7M4 6l3 3 3-3"/></svg>
        Simpan Perubahan
      </button>
    </div>
  </div>

  <div class="settings-body">

    <!-- LEFT NAV -->
    <div class="settings-nav">
      <div class="snav-section">Bisnis</div>
      <div class="snav-item active" onclick="showSection('toko',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M2 14V7l6-4 6 4v7"/><rect x="5.5" y="9" width="5" height="5" rx="1"/></svg></div>Informasi Toko</div>
      <div class="snav-item" onclick="showSection('profil',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="8" cy="5.5" r="2.5"/><path d="M3 13c0-2.8 2.2-5 5-5s5 2.2 5 5"/></svg></div>Profil Saya</div>
      <div class="snav-item" onclick="showSection('pajak',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="2" y="2" width="12" height="13" rx="2"/><path d="M5 6h6M5 9h6M5 12h3"/></svg></div>Pajak & Biaya</div>
      <div class="snav-item" onclick="showSection('bayar',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="1.5" y="4" width="13" height="9" rx="2"/><path d="M1.5 7h13"/><path d="M5 10.5h2"/></svg></div>Metode Pembayaran</div>
      <div class="snav-section">Sistem</div>
      <div class="snav-item" onclick="showSection('notif',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M8 1.5a5 5 0 015 5v2.5l1.5 2H1.5L3 9V6.5a5 5 0 015-5z"/><path d="M6.5 13a1.5 1.5 0 003 0"/></svg></div>Notifikasi<span class="snav-badge">2</span></div>
      <div class="snav-item" onclick="showSection('keamanan',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M8 1L3 3.5v4C3 10.5 5.2 13 8 14c2.8-1 5-3.5 5-6.5v-4L8 1z"/></svg></div>Keamanan</div>
      <div class="snav-item" onclick="showSection('tampilan',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="8" cy="8" r="6.5"/><circle cx="8" cy="8" r="2.5"/></svg></div>Tampilan</div>
      <div class="snav-item" onclick="showSection('struk',this)"><div class="snav-icon"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M3 1h10v14l-2-1.5-2 1.5-2-1.5-2 1.5-2-1.5V1z"/><path d="M5.5 5h5M5.5 8h5M5.5 11h3"/></svg></div>Template Struk</div>
    </div>

    <!-- CONTENT -->
    <div class="settings-content">

      <!-- TOKO -->
      <div id="s-toko" class="section">
        <div class="section-head">
          <div class="section-title">Informasi Toko</div>
          <div class="section-sub">Data ini akan muncul di struk dan laporan bisnis Anda.</div>
        </div>
        <div class="avatar-upload">
          <div class="avatar-lg">DJ</div>
          <div class="avatar-upload-btns">
            <button class="btn btn-ghost">Unggah Logo</button>
            <button class="btn" style="background:none;border:none;font-size:12px;color:var(--r600);cursor:pointer;padding:4px 0;font-weight:600">Hapus Logo</button>
          </div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Nama Toko</label><input type="text" class="form-input" value="Warung Danu Jaya"><div class="form-hint">Nama ini akan tercetak di struk.</div></div>
          <div class="form-group"><label class="form-label">Jenis Usaha</label><select class="form-select"><option selected>Warung Makan</option><option>Kafe</option><option>Minimarket</option><option>Lainnya</option></select></div>
        </div>
        <div class="form-group"><label class="form-label">Alamat Toko</label><textarea class="form-textarea" placeholder="Jl. Contoh No. 1, Kota...">Jl. Merdeka No. 12, Ungaran, Jawa Tengah</textarea></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">No. Telepon</label><input type="text" class="form-input" value="0812-3456-7890"></div>
          <div class="form-group"><label class="form-label">Email Toko</label><input type="email" class="form-input" value="toko@danujaya.id"></div>
        </div>
        <div class="form-group"><label class="form-label">Website / Media Sosial (opsional)</label><input type="text" class="form-input" placeholder="https://..."></div>
      </div>

      <!-- PROFIL (hidden) -->
      <div id="s-profil" class="section" style="display:none">
        <div class="section-head"><div class="section-title">Profil Saya</div><div class="section-sub">Informasi akun pribadi Anda sebagai admin.</div></div>
        <div class="avatar-upload">
          <div class="avatar-lg" style="font-size:20px">DJ</div>
          <div class="avatar-upload-btns"><button class="btn btn-ghost">Ubah Foto</button></div>
        </div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Nama Lengkap</label><input type="text" class="form-input" value="Danu Jaya"></div>
          <div class="form-group"><label class="form-label">Role</label><input type="text" class="form-input" value="Admin" disabled style="background:var(--gray-50);color:var(--gray-400)"></div>
        </div>
        <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" value="danu@pointkita.id"></div>
        <div class="form-group"><label class="form-label">No. HP</label><input type="text" class="form-input" value="0812-3456-7890"></div>
        <div class="section-divider"></div>
        <div class="section-head"><div class="section-title" style="font-size:14px">Ubah Kata Sandi</div></div>
        <div class="form-group"><label class="form-label">Kata Sandi Lama</label><input type="password" class="form-input" placeholder="••••••••"></div>
        <div class="form-row">
          <div class="form-group"><label class="form-label">Kata Sandi Baru</label><input type="password" class="form-input" placeholder="••••••••"></div>
          <div class="form-group"><label class="form-label">Konfirmasi Kata Sandi</label><input type="password" class="form-input" placeholder="••••••••"></div>
        </div>
      </div>

      <!-- PAJAK (hidden) -->
      <div id="s-pajak" class="section" style="display:none">
        <div class="section-head"><div class="section-title">Pajak & Biaya</div><div class="section-sub">Konfigurasi pajak dan biaya layanan yang dikenakan pada transaksi.</div></div>
        <div class="setting-card">
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)">
            <div class="toggle-info"><div class="toggle-name">Aktifkan Pajak (PPN)</div><div class="toggle-desc">Tambahkan pajak ke setiap transaksi secara otomatis</div></div>
            <label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label>
          </div>
          <div style="padding:16px 20px;border-bottom:1px solid var(--border)">
            <div class="form-label" style="margin-bottom:8px">Persentase Pajak</div>
            <div class="input-prefix-wrap" style="max-width:200px"><input type="number" class="form-input" value="10"><span class="input-suffix">%</span></div>
          </div>
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)">
            <div class="toggle-info"><div class="toggle-name">Tampilkan Pajak di Struk</div><div class="toggle-desc">Cetak nominal pajak secara terpisah pada struk</div></div>
            <label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label>
          </div>
          <div class="toggle-wrap" style="padding:16px 20px">
            <div class="toggle-info"><div class="toggle-name">Biaya Layanan</div><div class="toggle-desc">Tambahkan biaya layanan tambahan per transaksi</div></div>
            <label class="switch"><input type="checkbox"><span class="switch-slider"></span></label>
          </div>
        </div>
      </div>

      <!-- BAYAR (hidden) -->
      <div id="s-bayar" class="section" style="display:none">
        <div class="section-head"><div class="section-title">Metode Pembayaran</div><div class="section-sub">Pilih metode yang tersedia di kasir Anda.</div></div>
        <div class="method-grid">
          <div class="method-card active" onclick="toggleMethod(this)"><div class="method-card-top"><span class="method-emoji">💵</span><div class="method-check"><svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="white" stroke-width="2"><path d="M2 5l2 2 4-3"/></svg></div></div><div class="method-name">Tunai</div><div class="method-sub">Pembayaran langsung</div></div>
          <div class="method-card active" onclick="toggleMethod(this)"><div class="method-card-top"><span class="method-emoji">📱</span><div class="method-check"><svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="white" stroke-width="2"><path d="M2 5l2 2 4-3"/></svg></div></div><div class="method-name">QRIS</div><div class="method-sub">Scan QR code</div></div>
          <div class="method-card" onclick="toggleMethod(this)"><div class="method-card-top"><span class="method-emoji">🏦</span><div class="method-check"></div></div><div class="method-name">Transfer Bank</div><div class="method-sub">BCA, BRI, Mandiri</div></div>
          <div class="method-card" onclick="toggleMethod(this)"><div class="method-card-top"><span class="method-emoji">💳</span><div class="method-check"></div></div><div class="method-name">Kartu Debit/Kredit</div><div class="method-sub">Mesin EDC</div></div>
          <div class="method-card" onclick="toggleMethod(this)"><div class="method-card-top"><span class="method-emoji">📲</span><div class="method-check"></div></div><div class="method-name">GoPay / OVO</div><div class="method-sub">Dompet digital</div></div>
          <div class="method-card" onclick="toggleMethod(this)"><div class="method-card-top"><span class="method-emoji">🧾</span><div class="method-check"></div></div><div class="method-name">Bon / Piutang</div><div class="method-sub">Catat tagihan pelanggan</div></div>
        </div>
      </div>

      <!-- NOTIF (hidden) -->
      <div id="s-notif" class="section" style="display:none">
        <div class="section-head"><div class="section-title">Notifikasi</div><div class="section-sub">Atur notifikasi apa yang ingin Anda terima.</div></div>
        <div class="setting-card">
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Stok Hampir Habis</div><div class="toggle-desc">Notifikasi saat stok item di bawah batas minimum</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Laporan Harian</div><div class="toggle-desc">Kirim ringkasan penjualan setiap hari pukul 22:00</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Login Baru</div><div class="toggle-desc">Notifikasi saat ada login dari perangkat baru</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Transaksi Batal</div><div class="toggle-desc">Notifikasi saat kasir membatalkan transaksi</div></div><label class="switch"><input type="checkbox"><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px"><div class="toggle-info"><div class="toggle-name">Notifikasi Email</div><div class="toggle-desc">Kirim semua notifikasi ke email toko</div></div><label class="switch"><input type="checkbox"><span class="switch-slider"></span></label></div>
        </div>
      </div>

      <!-- KEAMANAN (hidden) -->
      <div id="s-keamanan" class="section" style="display:none">
        <div class="section-head"><div class="section-title">Keamanan</div><div class="section-sub">Lindungi akun dan data bisnis Anda.</div></div>
        <div class="setting-card">
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Autentikasi Dua Faktor (2FA)</div><div class="toggle-desc">Keamanan tambahan saat login ke akun Anda</div></div><label class="switch"><input type="checkbox"><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">PIN Kasir Wajib</div><div class="toggle-desc">Kasir harus memasukkan PIN untuk membuka sesi</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px"><div class="toggle-info"><div class="toggle-name">Auto Logout</div><div class="toggle-desc">Keluar otomatis setelah tidak aktif 30 menit</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
        </div>
        <div class="section-divider"></div>
        <div class="danger-zone">
          <div class="danger-title">Zona Berbahaya</div>
          <div class="danger-desc">Tindakan ini tidak dapat dibatalkan. Pastikan Anda sudah mencadangkan semua data sebelum melanjutkan.</div>
          <div style="display:flex;gap:10px;flex-wrap:wrap">
            <button class="btn btn-danger">Reset Semua Data Transaksi</button>
            <button class="btn btn-danger">Hapus Akun & Semua Data</button>
          </div>
        </div>
      </div>

      <!-- TAMPILAN (hidden) -->
      <div id="s-tampilan" class="section" style="display:none">
        <div class="section-head"><div class="section-title">Tampilan</div><div class="section-sub">Sesuaikan tampilan aplikasi kasir Anda.</div></div>
        <div class="setting-card">
          <div class="setting-row"><div class="setting-icon" style="background:var(--g50)"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#3B6D11" stroke-width="1.7"><circle cx="8" cy="8" r="6.5"/><path d="M8 4v4l2.5 2.5"/></svg></div><div class="setting-label"><div class="setting-name">Zona Waktu</div><div class="setting-desc">Digunakan untuk cap waktu transaksi</div></div><div class="setting-action"><select class="form-select" style="width:200px"><option selected>WIB (UTC+7)</option><option>WITA (UTC+8)</option><option>WIT (UTC+9)</option></select></div></div>
          <div class="setting-row"><div class="setting-icon" style="background:var(--b50)"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#185FA5" stroke-width="1.7"><path d="M3 4h10M3 8h10M3 12h6"/></svg></div><div class="setting-label"><div class="setting-name">Format Tanggal</div><div class="setting-desc">Tampilan tanggal di laporan dan struk</div></div><div class="setting-action"><select class="form-select" style="width:200px"><option selected>DD/MM/YYYY</option><option>MM/DD/YYYY</option><option>YYYY-MM-DD</option></select></div></div>
          <div class="setting-row"><div class="setting-icon" style="background:var(--a50)"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="#854F0B" stroke-width="1.7"><path d="M10 2v14M10 4H5a2 2 0 000 4h5M10 8H6a2 2 0 000 4h4"/></svg></div><div class="setting-label"><div class="setting-name">Format Mata Uang</div><div class="setting-desc">Mata uang yang digunakan di semua transaksi</div></div><div class="setting-action"><select class="form-select" style="width:200px"><option selected>Rupiah (Rp)</option><option>USD ($)</option></select></div></div>
          <div class="setting-row" style="border-bottom:none"><div class="setting-icon" style="background:var(--gray-100)"><svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="var(--gray-600)" stroke-width="1.7"><path d="M8 3v10M5 9l3 3 3-3"/></svg></div><div class="setting-label"><div class="setting-name">Jumlah Produk per Halaman</div><div class="setting-desc">Kasir: baris produk yang ditampilkan</div></div><div class="setting-action"><select class="form-select" style="width:200px"><option>8 produk</option><option selected>12 produk</option><option>16 produk</option><option>20 produk</option></select></div></div>
        </div>
      </div>

      <!-- STRUK (hidden) -->
      <div id="s-struk" class="section" style="display:none">
        <div class="section-head"><div class="section-title">Template Struk</div><div class="section-sub">Sesuaikan informasi yang tercetak di struk pelanggan.</div></div>
        <div class="setting-card">
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Tampilkan Logo</div><div class="toggle-desc">Cetak logo toko di bagian atas struk</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Tampilkan Alamat</div><div class="toggle-desc">Cetak alamat toko di struk</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px;border-bottom:1px solid var(--border)"><div class="toggle-info"><div class="toggle-name">Tampilkan Nama Kasir</div><div class="toggle-desc">Nama karyawan yang memproses transaksi</div></div><label class="switch"><input type="checkbox" checked><span class="switch-slider"></span></label></div>
          <div class="toggle-wrap" style="padding:16px 20px"><div class="toggle-info"><div class="toggle-name">Struk Digital (WhatsApp)</div><div class="toggle-desc">Kirim struk ke nomor pelanggan via WhatsApp</div></div><label class="switch"><input type="checkbox"><span class="switch-slider"></span></label></div>
        </div>
        <div class="form-group" style="margin-top:16px"><label class="form-label">Pesan Bawah Struk (opsional)</label><textarea class="form-textarea" placeholder="Contoh: Terima kasih sudah berkunjung!">Terima kasih sudah berkunjung! Sampai jumpa kembali 😊</textarea><div class="form-hint">Maksimal 120 karakter.</div></div>
      </div>

      <!-- SAVE BAR -->
      <div class="save-bar" id="saveBar" style="display:none">
        <span class="save-hint">Anda memiliki perubahan yang belum disimpan</span>
        <div style="display:flex;gap:10px">
          <button class="btn btn-ghost" onclick="hideSave()">Batalkan</button>
          <button class="btn btn-primary" onclick="hideSave()">
            <svg width="13" height="13" viewBox="0 0 14 14" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 9v3h10V9M7 2v7M4 6l3 3 3-3"/></svg>
            Simpan
          </button>
        </div>
      </div>

    </div>
  </div>
</div>

<script>
  function toggleSidebar(){const sb=document.getElementById('sidebar');sb.classList.toggle('collapsed');localStorage.setItem('sb_collapsed',sb.classList.contains('collapsed'))}
  window.addEventListener('load',()=>{if(localStorage.getItem('sb_collapsed')==='true')document.getElementById('sidebar').classList.add('collapsed')})

  function showSection(id,btn){
    ['toko','profil','pajak','bayar','notif','keamanan','tampilan','struk'].forEach(s=>{
      document.getElementById('s-'+s).style.display='none';
    });
    document.getElementById('s-'+id).style.display='block';
    document.querySelectorAll('.snav-item').forEach(i=>i.classList.remove('active'));
    btn.classList.add('active');
  }

  function toggleMethod(card){
    card.classList.toggle('active');
    const check=card.querySelector('.method-check');
    if(card.classList.contains('active')){
      check.innerHTML='<svg width="10" height="10" viewBox="0 0 10 10" fill="none" stroke="white" stroke-width="2"><path d="M2 5l2 2 4-3"/></svg>';
      check.style.background='var(--g400)';check.style.borderColor='var(--g400)';
    }else{
      check.innerHTML='';check.style.background='';check.style.borderColor='';
    }
  }

  function showSave(){document.getElementById('saveBar').style.display='flex'}
  function hideSave(){document.getElementById('saveBar').style.display='none'}

  document.querySelectorAll('.form-input,.form-select,.form-textarea,.switch input').forEach(el=>{
    el.addEventListener('change',showSave);
    if(el.tagName==='INPUT'||el.tagName==='TEXTAREA')el.addEventListener('input',showSave);
  });
</script>
</body>
</html>
@endsection
