<section id="s-fitur" class="hidden space-y-6">
    <div>
        <h2 class="text-base font-bold text-ink-main sm:text-lg">Fitur Toko</h2>
        <p class="mt-1 text-sm leading-6 text-ink-muted">
            Fitur di bawah ini tersedia untuk tipe bisnis Anda. Matikan yang tidak digunakan.
        </p>
    </div>

    @php
        $businessType = $store->businessType;

        $allFeatures = [
            [
                'key'         => 'uses_table',
                'label'       => 'Layanan Dine-in (Meja)',
                'desc'        => 'Pilih meja saat pelanggan duduk. Cocok untuk cafe/resto dengan meja fisik.',
                'bisnisAktif' => (bool) $businessType?->uses_table,
                'storeAktif'  => $store->effectiveUsesTable(),
            ],
            [
                'key'         => 'uses_kitchen',
                'label'       => 'Antrean Dapur (KDS)',
                'desc'        => 'Pesanan otomatis masuk ke dapur/bar untuk diproses.',
                'bisnisAktif' => (bool) $businessType?->uses_kitchen,
                'storeAktif'  => $store->effectiveUsesKitchen(),
            ],
            [
                'key'         => 'uses_modifier',
                'label'       => 'Topping & Opsi Tambahan',
                'desc'        => 'Level pedas, topping, level gula, tingkat es, dll.',
                'bisnisAktif' => (bool) $businessType?->uses_modifier,
                'storeAktif'  => $store->effectiveUsesModifier(),
            ],
            [
                'key'         => 'uses_variant',
                'label'       => 'Varian Produk',
                'desc'        => 'Ukuran S/M/L, warna, rasa — masing-masing punya SKU dan stok sendiri.',
                'bisnisAktif' => (bool) $businessType?->uses_variant,
                'storeAktif'  => $store->effectiveUsesVariant(),
            ],
            [
                'key'         => 'uses_purchase_order',
                'label'       => 'Pembelian & Supplier (PO)',
                'desc'        => 'Catat pembelian ke supplier, penerimaan barang, retur, stock opname.',
                'bisnisAktif' => (bool) $businessType?->uses_purchase_order,
                'storeAktif'  => $store->effectiveUsesPurchaseOrder(),
            ],
        ];

        $visibleFeatures = collect($allFeatures)->where('bisnisAktif', true);
    @endphp

    @if ($visibleFeatures->isEmpty())
        <div class="rounded-xl border border-surface-border bg-surface-container p-6 text-center">
            <span class="material-symbols-outlined text-4xl text-ink-muted">info</span>
            <p class="mt-2 text-sm text-ink-muted">
                Tipe bisnis Anda tidak memiliki fitur opsional yang dapat diatur.
            </p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-surface-border divide-y divide-surface-border">
            @foreach ($visibleFeatures as $feature)
                @php
                    $isActive   = $feature['storeAktif'];
                    $isOverride = $store->{$feature['key']} === false;
                @endphp

                <div class="flex items-center justify-between gap-4 p-4 sm:px-5">
                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-ink-main">{{ $feature['label'] }}</p>
                        <p class="mt-1 text-xs leading-5 text-ink-muted">{{ $feature['desc'] }}</p>

                        @if ($isOverride)
                            <p class="mt-1 text-xs text-amber-700">
                                <span class="material-symbols-outlined align-middle text-[14px]">info</span>
                                Fitur ini dimatikan secara manual.
                            </p>
                        @endif
                    </div>

                    <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                        <input type="hidden" name="{{ $feature['key'] }}" value="0">
                        <input type="checkbox"
                            name="{{ $feature['key'] }}"
                            value="1"
                            {{ $isActive ? 'checked' : '' }}
                            class="peer sr-only">
                        <span class="h-6 w-11 rounded-full bg-slate-300 transition peer-checked:bg-brand-800 peer-focus-visible:ring-2 peer-focus-visible:ring-brand-400 peer-focus-visible:ring-offset-2 after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:shadow after:transition-transform after:content-[''] peer-checked:after:translate-x-5"></span>
                    </label>
                </div>
            @endforeach
        </div>
    @endif

    <div class="rounded-xl border border-amber-200 bg-amber-50 p-4">
        <div class="flex gap-3">
            <span class="material-symbols-outlined shrink-0 text-amber-600">warning</span>
            <div class="text-sm leading-6 text-amber-900">
                <strong>Perhatian:</strong> menonaktifkan fitur tidak menghapus data yang sudah ada.
                Tiket dapur atau meja yang sudah dibuat tetap tersimpan, hanya tidak ada data baru.
            </div>
        </div>
    </div>
</section>
