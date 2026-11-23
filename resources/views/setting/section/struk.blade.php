<section id="s-struk" class="hidden space-y-6">
    <div>
        <h2 class="text-base font-bold text-ink-main sm:text-lg">Template Struk</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">
            Sesuaikan informasi yang tercetak di struk pelanggan.
        </p>
    </div>

    <div class="overflow-hidden rounded-xl border border-surface-border divide-y divide-surface-border">
        @foreach ([
        [
            'name' => 'show_logo_on_receipt',
            'title' => 'Tampilkan Logo',
            'description' => 'Cetak logo toko di bagian atas struk',
            'value' => $store?->show_logo_on_receipt,
        ],
        [
            'name' => 'show_address_on_receipt',
            'title' => 'Tampilkan Alamat',
            'description' => 'Cetak alamat toko di struk',
            'value' => $store?->show_address_on_receipt,
        ],
        [
            'name' => 'show_cashier_on_receipt',
            'title' => 'Tampilkan Nama Kasir',
            'description' => 'Nama karyawan yang memproses transaksi',
            'value' => $store?->show_cashier_on_receipt,
        ],
        [
            'name' => 'digital_receipt_enabled',
            'title' => 'Struk Digital (WhatsApp)',
            'description' => 'Kirim struk ke nomor pelanggan via WhatsApp',
            'value' => $store?->digital_receipt_enabled,
        ],
    ] as $setting)
            <div class="flex items-center justify-between gap-4 p-4 sm:px-5">
                <div>
                    <p class="text-sm font-semibold text-ink-main">{{ $setting['title'] }}</p>
                    <p class="mt-1 text-xs leading-5 text-ink-muted">{{ $setting['description'] }}</p>
                </div>

                <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                    <input type="checkbox" name="{{ $setting['name'] }}" value="1"
                        {{ old($setting['name'], $setting['value']) ? 'checked' : '' }} class="peer sr-only">
                    <span
                        class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"></span>
                </label>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
        <div>
            <label for="receiptPrefix" class="mb-2 block text-sm font-semibold text-ink-main">Prefix Nomor Struk</label>
            <input id="receiptPrefix" type="text" name="receipt_prefix" maxlength="10"
                value="{{ old('receipt_prefix', $store?->receipt_prefix ?? 'INV') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            <p class="mt-1.5 text-xs text-ink-muted">Contoh: <code>INV-20261023-0001</code></p>
        </div>

        <div>
            <label for="orderPrefix" class="mb-2 block text-sm font-semibold text-ink-main">Prefix Nomor Order</label>
            <input id="orderPrefix" type="text" name="order_prefix" maxlength="10"
                value="{{ old('order_prefix', $store?->order_prefix ?? 'ORD') }}"
                class="w-full rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            <p class="mt-1.5 text-xs text-ink-muted">Contoh: <code>ORD-20261023-0001</code></p>
        </div>
    </div>

    <div>
        <label for="receiptFooter" class="mb-2 block text-sm font-semibold text-ink-main">
            Pesan Bawah Struk (opsional)
        </label>
        <textarea id="receiptFooter" name="receipt_footer" rows="3" maxlength="120"
            placeholder="Contoh: Terima kasih sudah berkunjung!"
            class="w-full resize-y rounded-lg border border-surface-border bg-surface px-3.5 py-3 text-sm text-ink-main outline-none transition placeholder:text-ink-muted focus:border-brand-500 focus:ring-2 focus:ring-brand-100">{{ old('receipt_footer', $store?->receipt_footer) }}</textarea>
        <p class="mt-1.5 text-xs text-ink-muted">Maksimal 120 karakter.</p>
    </div>
</section>
