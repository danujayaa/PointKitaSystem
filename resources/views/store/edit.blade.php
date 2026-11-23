@extends('layouts.app')
@section('title', 'Edit Toko')

@section('content')
<div class="page-content" style="max-width:680px">

  {{-- Breadcrumb --}}
  <div style="display:flex;align-items:center;gap:8px;font-size:13px;color:var(--gray-400);margin-bottom:20px">
    <a href="{{ route('store.index') }}" style="color:var(--gray-400);text-decoration:none">Toko Saya</a>
    <svg width="12" height="12" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 2l4 4-4 4"/></svg>
    <span style="color:var(--gray-900);font-weight:600">Edit: {{ $store->name }}</span>
  </div>

  <form method="POST" action="{{ route('store.update', $store) }}">
    @csrf @method('PUT')

    {{-- INFO TOKO --}}
    <div class="panel" style="margin-bottom:16px">
      <div class="panel-header">
        <span class="panel-title">Informasi Toko</span>
      </div>
      <div style="padding:20px 22px">

        <div class="form-group">
          <label class="form-label">Nama Toko <span style="color:var(--r400)">*</span></label>
          <input type="text" name="name" class="form-input"
                 value="{{ old('name', $store->name) }}" required>
          @error('name') <span class="field-error">{{ $message }}</span> @enderror
        </div>

        <div class="form-group">
          <label class="form-label">Jenis Usaha</label>
          <select name="business_type" class="form-select">
            <option value="">— Pilih jenis usaha —</option>
            @foreach([
              'Warung Makan', 'Kafe / Coffee Shop', 'Restoran',
              'Minimarket / Toko', 'Bakery / Pastry', 'Food Truck',
              'Catering', 'Laundry', 'Salon / Barbershop', 'Lainnya'
            ] as $type)
              <option value="{{ $type }}"
                {{ old('business_type', $store->business_type) === $type ? 'selected' : '' }}>
                {{ $type }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label class="form-label">Alamat</label>
          <textarea name="address" class="form-textarea">{{ old('address', $store->address) }}</textarea>
        </div>

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">No. Telepon</label>
            <input type="text" name="phone" class="form-input"
                   value="{{ old('phone', $store->phone) }}" placeholder="08xx-xxxx-xxxx">
            @error('phone') <span class="field-error">{{ $message }}</span> @enderror
          </div>
          <div class="form-group">
            <label class="form-label">Email Toko</label>
            <input type="email" name="email" class="form-input"
                   value="{{ old('email', $store->email) }}" placeholder="toko@contoh.com">
            @error('email') <span class="field-error">{{ $message }}</span> @enderror
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Website / Media Sosial</label>
          <input type="text" name="website" class="form-input"
                 value="{{ old('website', $store->website) }}" placeholder="https://...">
          @error('website') <span class="field-error">{{ $message }}</span> @enderror
        </div>

      </div>
    </div>

    {{-- PENGATURAN TRANSAKSI --}}
    <div class="panel" style="margin-bottom:16px">
      <div class="panel-header">
        <span class="panel-title">Pengaturan Transaksi</span>
      </div>
      <div style="padding:20px 22px">

        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Zona Waktu</label>
            <select name="timezone" class="form-select">
              <option value="Asia/Jakarta"  {{ old('timezone', $store->timezone) === 'Asia/Jakarta'  ? 'selected' : '' }}>WIB — Asia/Jakarta</option>
              <option value="Asia/Makassar" {{ old('timezone', $store->timezone) === 'Asia/Makassar' ? 'selected' : '' }}>WITA — Asia/Makassar</option>
              <option value="Asia/Jayapura" {{ old('timezone', $store->timezone) === 'Asia/Jayapura' ? 'selected' : '' }}>WIT — Asia/Jayapura</option>
            </select>
          </div>
          <div class="form-group">
            <label class="form-label">Mata Uang</label>
            <select name="currency" class="form-select">
              <option value="IDR" {{ old('currency', $store->currency) === 'IDR' ? 'selected' : '' }}>IDR — Rupiah (Rp)</option>
              <option value="USD" {{ old('currency', $store->currency) === 'USD' ? 'selected' : '' }}>USD — Dollar ($)</option>
            </select>
          </div>
        </div>

        <div style="background:var(--gray-50);border-radius:var(--rad-lg);padding:16px 18px;margin-bottom:16px">
          <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
            <div>
              <div style="font-size:13.5px;font-weight:600">Aktifkan Pajak (PPN)</div>
              <div style="font-size:12px;color:var(--gray-400);margin-top:2px">Tambah pajak otomatis ke setiap transaksi</div>
            </div>
            <label class="switch">
              <input type="checkbox" name="tax_enabled" id="taxToggle" value="1"
                     {{ old('tax_enabled', $store->tax_enabled) ? 'checked' : '' }}>
              <span class="switch-slider"></span>
            </label>
          </div>
          <div id="taxRateField"
               style="opacity:{{ old('tax_enabled', $store->tax_enabled) ? '1' : '0.4' }};
                      pointer-events:{{ old('tax_enabled', $store->tax_enabled) ? 'auto' : 'none' }}">
            <label class="form-label">Persentase Pajak</label>
            <div style="position:relative;max-width:160px">
              <input type="number" name="tax_rate" class="form-input"
                     value="{{ old('tax_rate', $store->tax_rate) }}" min="0" max="100" step="0.01">
              <span style="position:absolute;right:13px;top:50%;transform:translateY(-50%);
                           font-size:13px;font-weight:600;color:var(--gray-400)">%</span>
            </div>
          </div>
        </div>

        <div class="form-group">
          <label class="form-label">Biaya Layanan (%)</label>
          <div style="position:relative;max-width:160px">
            <input type="number" name="service_rate" class="form-input"
                   value="{{ old('service_rate', $store->service_rate) }}"
                   min="0" max="100" step="0.01">
            <span style="position:absolute;right:13px;top:50%;transform:translateY(-50%);
                         font-size:13px;font-weight:600;color:var(--gray-400)">%</span>
          </div>
        </div>

      </div>
    </div>

    {{-- STRUK --}}
    <div class="panel" style="margin-bottom:24px">
      <div class="panel-header"><span class="panel-title">Pesan Struk</span></div>
      <div style="padding:20px 22px">
        <div class="form-group" style="margin-bottom:0">
          <label class="form-label">Pesan di bawah struk</label>
          <textarea name="receipt_footer" class="form-textarea" maxlength="300">{{ old('receipt_footer', $store->receipt_footer) }}</textarea>
          <div class="form-hint">Maksimal 300 karakter.</div>
        </div>
      </div>
    </div>

    {{-- Tombol --}}
    <div style="display:flex;gap:12px">
      <a href="{{ route('store.index') }}" class="btn btn-ghost" style="flex:1;justify-content:center">
        Batal
      </a>
      <button type="submit" class="btn btn-primary" style="flex:2">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M3 9v5h10V9M8 2v9M5 6l3-3 3 3"/>
        </svg>
        Simpan Perubahan
      </button>
    </div>

  </form>
</div>

<script>
  document.getElementById('taxToggle').addEventListener('change', function () {
    document.getElementById('taxRateField').style.opacity = this.checked ? '1' : '0.4';
    document.getElementById('taxRateField').style.pointerEvents = this.checked ? 'auto' : 'none';
  });
</script>
@endsection
