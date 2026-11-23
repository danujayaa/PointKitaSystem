<section id="s-lokalisasi" class="hidden space-y-6">
    <div>
        <h2 class="text-base font-bold text-ink-main sm:text-lg">Lokalisasi & Operasional</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">
            Konfigurasi mata uang, zona waktu, dan batas hari bisnis.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="storeCurrency" class="mb-2 block text-sm font-semibold text-ink-main">Mata Uang</label>
            <select id="storeCurrency" name="currency"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                @foreach (['IDR' => 'IDR — Rupiah', 'USD' => 'USD — Dolar AS', 'SGD' => 'SGD — Dolar Singapura', 'MYR' => 'MYR — Ringgit'] as $code => $label)
                    <option value="{{ $code }}" @selected(old('currency', $store?->currency) === $code)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1.5 text-xs text-ink-muted">Digunakan untuk format harga & struk.</p>
        </div>

        <div>
            <label for="storeTimezone" class="mb-2 block text-sm font-semibold text-ink-main">Zona Waktu</label>
            <select id="storeTimezone" name="timezone"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                @foreach (['Asia/Jakarta' => 'WIB (Asia/Jakarta)', 'Asia/Makassar' => 'WITA (Asia/Makassar)', 'Asia/Jayapura' => 'WIT (Asia/Jayapura)'] as $tz => $label)
                    <option value="{{ $tz }}" @selected(old('timezone', $store?->timezone) === $tz)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="sm:col-span-2">
            <label for="storeBusinessCutoff" class="mb-2 block text-sm font-semibold text-ink-main">
                Batas Hari Bisnis
            </label>
            <input id="storeBusinessCutoff" type="time" name="business_date_cutoff"
                value="{{ old('business_date_cutoff', $store?->business_date_cutoff ? \Carbon\Carbon::parse($store->business_date_cutoff)->format('H:i') : '04:00') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100 sm:max-w-48">
            <p class="mt-1.5 text-xs leading-5 text-ink-muted">
                Transaksi sebelum jam ini dianggap milik <strong>hari sebelumnya</strong>.
                Cocok untuk cafe/resto yang tutup lewat tengah malam.
                Default: 04:00.
            </p>
        </div>
    </div>
</section>