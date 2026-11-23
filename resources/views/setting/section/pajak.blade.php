<section id="s-pajak" class="hidden space-y-6">
    <div>
        <h2 class="text-base font-bold text-ink-main sm:text-lg">Pajak & Biaya</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">
            Konfigurasi pajak dan biaya layanan yang dikenakan pada transaksi.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-surface-border divide-y divide-surface-border">
        {{-- Aktifkan Pajak --}}
        <div class="flex items-center justify-between gap-4 p-4 sm:px-5">
            <div>
                <p class="text-sm font-semibold text-ink-main">Aktifkan Pajak (PPN)</p>
                <p class="mt-1 text-xs leading-5 text-ink-muted">Tambahkan pajak ke setiap transaksi secara otomatis.</p>
            </div>
            <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                <input type="checkbox" name="tax_enabled" value="1"
                    {{ old('tax_enabled', $store?->tax_enabled) ? 'checked' : '' }} class="peer sr-only">
                <span
                    class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"></span>
            </label>
        </div>

        <div class="p-4 sm:px-5">
            <label for="taxRate" class="mb-2 block text-sm font-semibold text-ink-main">Persentase Pajak</label>
            <div class="relative max-w-52">
                <input id="taxRate" type="number" name="tax_rate" min="0" max="100" step="0.01"
                    value="{{ old('tax_rate', $store?->tax_rate) }}"
                    class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 pr-10 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <span class="absolute inset-y-0 right-3 flex items-center text-sm text-ink-muted">%</span>
            </div>
        </div>

        {{-- Pajak di Struk --}}
        <div class="flex items-center justify-between gap-4 p-4 sm:px-5">
            <div>
                <p class="text-sm font-semibold text-ink-main">Tampilkan Pajak di Struk</p>
                <p class="mt-1 text-xs leading-5 text-ink-muted">Cetak nominal pajak secara terpisah pada struk.</p>
            </div>
            <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                <input type="checkbox" name="show_tax_on_receipt" value="1"
                    {{ old('show_tax_on_receipt', $store?->show_tax_on_receipt) ? 'checked' : '' }}
                    class="peer sr-only">
                <span
                    class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"></span>
            </label>
        </div>

        {{-- Aktifkan Biaya Layanan --}}
        <div class="flex items-center justify-between gap-4 p-4 sm:px-5">
            <div>
                <p class="text-sm font-semibold text-ink-main">Aktifkan Biaya Layanan</p>
                <p class="mt-1 text-xs leading-5 text-ink-muted">Tambahkan biaya layanan ke setiap transaksi secara
                    otomatis.</p>
            </div>
            <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                <input type="checkbox" name="service_enabled" value="1"
                    {{ old('service_enabled', $store?->service_enabled) ? 'checked' : '' }} class="peer sr-only">
                <span
                    class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"></span>
            </label>
        </div>

        <div class="p-4 sm:px-5">
            <label for="serviceRate" class="mb-2 block text-sm font-semibold text-ink-main">Persentase Biaya
                Layanan</label>
            <div class="relative max-w-52">
                <input id="serviceRate" type="number" name="service_rate" min="0" max="100" step="0.01"
                    value="{{ old('service_rate', $store?->service_rate) }}"
                    class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 pr-10 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <span class="absolute inset-y-0 right-3 flex items-center text-sm text-ink-muted">%</span>
            </div>
        </div>

        {{-- Biaya layanan di struk --}}
        <div class="flex items-center justify-between gap-4 p-4 sm:px-5">
            <div>
                <p class="text-sm font-semibold text-ink-main">Tampilkan Biaya Layanan di Struk</p>
                <p class="mt-1 text-xs leading-5 text-ink-muted">Cetak nominal biaya layanan secara terpisah pada struk.
                </p>
            </div>
            <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                <input type="checkbox" name="show_service_on_receipt" value="1"
                    {{ old('show_service_on_receipt', $store?->show_service_on_receipt) ? 'checked' : '' }}
                    class="peer sr-only">
                <span
                    class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"></span>
            </label>
        </div>
    </div>
</section>
