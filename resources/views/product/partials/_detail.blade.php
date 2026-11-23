@php
    $isService = $product->product_kind === 'service';
    $isMenu = $product->product_kind === 'menu';
    $isRetail = $product->product_kind === 'retail';
    $tracksInventory = !$isService && $product->track_stock;

    $imageUrl = $product->image_url ? '/storage/' . ltrim($product->image_url, '/') : null;

    $variantList = $usesVariant ? $product->variants ?? collect() : collect();
    $modifierList = $usesModifier ? $product->modifierGroups ?? collect() : collect();

    $formatNumber = fn($v, $dec = 0) => number_format((float) $v, $dec, ',', '.');
@endphp

<div class="flex h-full flex-col" data-drawer-size="md">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-surface-border px-5 py-4">
        <div class="min-w-0">
            <h2 class="break-words text-base font-bold text-ink-main">{{ $product->name }}</h2>
            <p class="mt-1 text-xs text-ink-muted">{{ $product->category?->name ?? 'Tanpa Kategori' }}</p>
        </div>
        <button type="button" onclick="closeAsyncDrawer()"
            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <div class="min-h-0 flex-1 space-y-5 overflow-y-auto p-5">

        {{-- GAMBAR + HARGA --}}
        <section class="overflow-hidden rounded-xl border border-surface-border bg-white">
            <div class="relative mx-auto aspect-[4/3] w-full max-w-[320px] overflow-hidden rounded-xl bg-white">
                @if ($imageUrl)
                    <img src="{{ $imageUrl }}" alt="{{ $product->name }}" class="h-full w-full object-contain p-2"
                        onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')">
                    <div class="hidden flex h-full w-full flex-col items-center justify-center gap-2 text-ink-subtle">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.4">
                            <rect x="3" y="3" width="18" height="18" rx="3" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="m21 15-5-5L5 21" />
                        </svg>
                        <span class="text-xs">Gambar tidak tersedia</span>
                    </div>
                @else
                    <div class="flex h-full w-full flex-col items-center justify-center gap-2 text-ink-subtle">
                        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.4">
                            <rect x="3" y="3" width="18" height="18" rx="3" />
                            <circle cx="8.5" cy="8.5" r="1.5" />
                            <path d="m21 15-5-5L5 21" />
                        </svg>
                        <span class="text-xs">Belum ada gambar</span>
                    </div>
                @endif
            </div>

            <div class="p-4 sm:p-5">
                <div class="flex flex-wrap items-center gap-2">
                    <span
                        class="inline-flex rounded-md px-2.5 py-1 text-xs font-semibold
                        {{ $isService ? 'bg-blue-50 text-blue-700' : 'bg-brand-50 text-brand-800' }}">
                        {{ $isService ? 'Jasa' : ($isMenu ? 'Menu' : 'Retail') }}
                    </span>
                    <span
                        class="inline-flex rounded-md px-2.5 py-1 text-xs font-medium
                        {{ $tracksInventory ? 'bg-brand-50 text-brand-800' : 'bg-surface-subtle text-ink-muted' }}">
                        {{ $tracksInventory ? 'Inventory aktif' : 'Tanpa inventory' }}
                    </span>
                </div>
                <h3 class="mt-2 break-words text-base font-bold text-ink-main">{{ $product->name }}</h3>
                <p class="mt-1 text-base font-bold tracking-tight text-brand-800 sm:text-lg">
                    Rp {{ $formatNumber($product->price) }}
                </p>
            </div>
        </section>

        {{-- INFORMASI PRODUK --}}
        <section>
            <div class="mb-3">
                <h3 class="text-sm font-semibold text-ink-main">Informasi Produk</h3>
            </div>
            <div class="divide-y divide-surface-border rounded-xl border border-surface-border bg-white px-3 sm:px-4">
                <div class="flex items-start justify-between gap-4 py-3">
                    <span class="shrink-0 text-xs text-ink-muted sm:text-sm">Kategori</span>
                    <span class="min-w-0 break-words text-right text-xs font-medium text-ink-main sm:text-sm">
                        {{ $product->category?->name ?? '—' }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-4 py-3">
                    <span class="shrink-0 text-xs text-ink-muted sm:text-sm">Satuan</span>
                    <span class="min-w-0 break-words text-right text-xs font-medium text-ink-main sm:text-sm">
                        {{ $product->unit?->name ?? '—' }}
                    </span>
                </div>
                @if (!$isService)
                    <div class="flex items-start justify-between gap-4 py-3">
                        <span class="shrink-0 text-xs text-ink-muted sm:text-sm">Minimum Stok</span>
                        <span class="min-w-0 break-words text-right text-xs font-medium text-ink-main sm:text-sm">
                            {{ $formatNumber($product->min_stock) }}
                        </span>
                    </div>
                @endif
                @if ($isMenu && $product->preparation_time > 0)
                    <div class="flex items-start justify-between gap-4 py-3">
                        <span class="shrink-0 text-xs text-ink-muted sm:text-sm">Waktu Persiapan</span>
                        <span class="min-w-0 break-words text-right text-xs font-medium text-ink-main sm:text-sm">
                            {{ $product->preparation_time }} menit
                        </span>
                    </div>
                @endif
            </div>
        </section>

        {{-- STOK & INVENTORY --}}
        <section>
            <div class="mb-3">
                <h3 class="text-sm font-semibold text-ink-main">Stok & Inventory</h3>
            </div>

            @if ($isService)
                <div class="rounded-lg border border-surface-border bg-white p-4">
                    <p class="text-xs leading-relaxed text-ink-muted">
                        Produk jasa tidak menggunakan stok inventory.
                    </p>
                </div>
            @elseif (!$product->track_stock)
                <div class="rounded-lg border border-surface-border bg-white p-4">
                    <p class="text-xs leading-relaxed text-ink-muted">
                        Pengelolaan inventory tidak diaktifkan untuk produk ini.
                    </p>
                </div>
            @elseif ($isRetail)
                <div class="divide-y divide-surface-border rounded-lg border border-surface-border bg-white">
                    <div class="flex items-start justify-between gap-4 px-4 py-3">
                        <span class="text-xs text-ink-muted sm:text-sm">Stok Tersedia</span>
                        <span class="font-medium text-right text-xs text-ink-main sm:text-sm">
                            {{ $formatNumber($product->inventoryItem?->stock ?? 0) }}
                            {{ $product->inventoryItem?->unit?->name }}
                        </span>
                    </div>
                    <div class="flex items-start justify-between gap-4 px-4 py-3">
                        <span class="text-xs text-ink-muted sm:text-sm">Minimum Stok</span>
                        <span class="font-medium text-right text-xs text-ink-main sm:text-sm">
                            {{ $formatNumber($product->min_stock) }} {{ $product->unit?->name }}
                        </span>
                    </div>
                </div>
            @elseif ($isMenu)
                <div class="divide-y divide-surface-border rounded-lg border border-surface-border bg-white">
                    <div class="flex items-start justify-between gap-4 px-4 py-3">
                        <span class="text-xs text-ink-muted sm:text-sm">Stok Bisa Dibuat</span>
                        <span class="font-medium text-right text-xs text-ink-main sm:text-sm">
                            {{ $formatNumber($calculatedStock) }}
                        </span>
                    </div>
                </div>

                @php $bom = $product->bomItems ?? collect(); @endphp

                <div class="mt-3 mb-2">
                    <h4 class="text-sm font-semibold text-ink-main">Komposisi Bahan</h4>
                    <p class="mt-1 text-xs leading-relaxed text-ink-muted">Bahan baku untuk satu porsi produk.</p>
                </div>

                @if ($bom->count())
                    <div
                        class="divide-y divide-surface-border overflow-hidden rounded-lg border border-surface-border bg-white">
                        @foreach ($bom as $item)
                            <div class="flex items-start justify-between gap-3 px-3 py-3">
                                <div class="min-w-0">
                                    <p class="break-words text-sm font-medium text-ink-main">{{ $item->name }}</p>
                                    @if ($item->pivot->waste_percentage > 0)
                                        <p class="mt-0.5 text-xs text-ink-subtle">
                                            Waste {{ $item->pivot->waste_percentage }}%
                                        </p>
                                    @endif
                                </div>
                                <span
                                    class="shrink-0 rounded-md bg-brand-50 px-2 py-1 text-xs font-semibold text-brand-800">
                                    {{ $formatNumber($item->pivot->quantity) }} {{ $item->unit?->name }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="rounded-lg border border-dashed border-surface-border bg-white px-4 py-6 text-center">
                        <p class="text-sm font-medium text-ink-main">Belum ada komposisi</p>
                        <p class="mt-1 text-xs text-ink-muted">Tambahkan bahan baku melalui Edit Produk.</p>
                    </div>
                @endif
            @endif
        </section>

        {{-- VARIAN PRODUK --}}
        @if ($variantList->count())
            <section>
                <div class="mb-3 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-ink-main">
                            Pilihan Varian
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-ink-muted">
                            Pelanggan dapat memilih salah satu varian produk.
                        </p>
                    </div>

                    <span
                        class="shrink-0 rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-800">
                        {{ $variantList->count() }} Varian
                    </span>
                </div>

                <div class="overflow-hidden rounded-xl border border-surface-border bg-white">
                    @foreach ($variantList as $v)
                        <div
                            class="flex items-center justify-between gap-3 px-3 py-3 transition hover:bg-surface-ivory/60
                    {{ !$loop->last ? 'border-b border-surface-border' : '' }}">

                            <div class="flex min-w-0 items-center gap-3">
                                <span
                                    class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M4 7h16M4 12h16M4 17h16" />
                                    </svg>
                                </span>

                                <div class="min-w-0">
                                    <p class="break-words text-sm font-semibold text-ink-main">
                                        {{ $v->name }}
                                    </p>

                                    @if ($v->sku)
                                        <p class="mt-0.5 text-[11px] text-ink-muted">
                                            Kode: {{ $v->sku }}
                                        </p>
                                    @else
                                        <p class="mt-0.5 text-[11px] text-ink-subtle">
                                            Varian produk
                                        </p>
                                    @endif
                                </div>
                            </div>

                            <div class="shrink-0 text-right">
                                @if ($v->price_adjustment > 0)
                                    <span
                                        class="inline-flex items-center rounded-lg bg-brand-50 px-2.5 py-1.5 text-xs font-bold tabular-nums text-brand-800">
                                        Rp {{ $formatNumber($v->price_adjustment) }}
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center rounded-lg bg-surface-subtle px-2.5 py-1.5 text-xs font-medium text-ink-muted">
                                        Tanpa tambahan
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif


        {{-- MODIFIER / TAMBAHAN --}}
        @if ($modifierList->count())
            <section>
                <div class="mb-3 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-bold text-ink-main">
                            Tambahan
                        </h3>
                        <p class="mt-1 text-xs leading-relaxed text-ink-muted">
                            Pilihan tambahan yang tersedia untuk produk ini.
                        </p>
                    </div>

                    <span
                        class="shrink-0 rounded-full bg-brand-50 px-2.5 py-1 text-[11px] font-semibold text-brand-800">
                        {{ $modifierList->count() }} Grup
                    </span>
                </div>

                <div class="space-y-3">
                    @foreach ($modifierList as $group)
                        @php
                            $hint = $group->is_required
                                ? 'Wajib pilih ' .
                                    ($group->min_selection === $group->max_selection
                                        ? $group->min_selection
                                        : $group->min_selection . '–' . $group->max_selection)
                                : ($group->max_selection > 1
                                    ? 'Boleh pilih 0–' . $group->max_selection
                                    : 'Boleh dipilih atau tidak');
                        @endphp

                        <div class="overflow-hidden rounded-xl border border-surface-border bg-white">

                            {{-- HEADER GRUP --}}
                            <div class="border-b border-surface-border bg-surface-ivory/50 px-3 py-3">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h4 class="text-sm font-bold text-ink-main">
                                                {{ $group->name }}
                                            </h4>

                                            @if ($group->is_required)
                                                <span
                                                    class="inline-flex items-center gap-1 rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-700">
                                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                                    Wajib
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center rounded-full bg-surface-subtle px-2 py-0.5 text-[10px] font-semibold text-ink-muted">
                                                    Opsional
                                                </span>
                                            @endif
                                        </div>

                                        <p class="mt-1.5 text-xs text-ink-muted">
                                            {{ $hint }}
                                        </p>
                                    </div>

                                    <span
                                        class="shrink-0 rounded-lg border border-surface-border bg-white px-2 py-1 text-[10px] font-semibold text-ink-muted">
                                        {{ $group->options->count() }} Opsi
                                    </span>
                                </div>
                            </div>

                            {{-- DAFTAR OPSI --}}
                            <div class="p-3">
                                @forelse ($group->options as $opt)
                                    <div
                                        class="flex items-center justify-between gap-3 py-2
                                {{ !$loop->last ? 'border-b border-dashed border-surface-border' : '' }}">

                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <span
                                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-surface-ivory text-ink-muted">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 5v14m-7-7h14" />
                                                </svg>
                                            </span>

                                            <span class="break-words text-xs font-medium text-ink-main">
                                                {{ $opt->name }}
                                            </span>
                                        </div>

                                        <span
                                            class="shrink-0 text-xs font-bold tabular-nums
                                    {{ $opt->price > 0 ? 'text-brand-800' : 'text-ink-muted' }}">
                                            {{ $opt->price > 0 ? 'Rp ' . $formatNumber($opt->price) : 'Rp 0' }}
                                        </span>
                                    </div>
                                @empty
                                    <div
                                        class="rounded-lg border border-dashed border-surface-border px-3 py-4 text-center">
                                        <p class="text-xs text-ink-muted">
                                            Belum ada opsi untuk grup ini.
                                        </p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- IDENTITAS --}}
        <section>
            <div class="mb-3">
                <h3 class="text-sm font-semibold text-ink-main">Identitas Produk</h3>
            </div>
            <div class="divide-y divide-surface-border rounded-xl border border-surface-border bg-white px-3 sm:px-4">
                <div class="flex items-start justify-between gap-4 py-3">
                    <span class="shrink-0 text-xs text-ink-muted sm:text-sm">SKU</span>
                    <span class="min-w-0 break-words text-right text-xs font-medium text-ink-main sm:text-sm">
                        {{ $product->sku ?? '—' }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-4 py-3">
                    <span class="shrink-0 text-xs text-ink-muted sm:text-sm">Barcode</span>
                    <span class="min-w-0 break-words text-right text-xs font-medium text-ink-main sm:text-sm">
                        {{ $product->barcode ?? '—' }}
                    </span>
                </div>
            </div>
        </section>

        {{-- DESKRIPSI --}}
        <section>
            <div class="mb-3">
                <h3 class="text-sm font-semibold text-ink-main">Deskripsi</h3>
            </div>
            <div class="rounded-xl border border-surface-border bg-white p-4">
                <p class="break-words text-sm leading-relaxed text-ink-muted">
                    {{ $product->description ?: 'Tidak ada deskripsi produk.' }}
                </p>
            </div>
        </section>
    </div>

    {{-- FOOTER AKSI --}}
    @if ($canManageProduct)
        <div class="flex shrink-0 gap-2 border-t border-surface-border bg-white p-4">
            <form method="POST" action="{{ route('product.destroy', $product->id) }}" data-async-form
                data-confirm="Hapus produk {{ $product->name }}? Tindakan ini tidak bisa dibatalkan."
                class="min-w-0 flex-1">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                    <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                        stroke-width="1.6">
                        <path d="M3 5h14M7 5V3h6v2M5 5l1 12h8l1-12" />
                        <path d="M8 8v6M12 8v6" />
                    </svg>
                    Hapus
                </button>
            </form>

            <button type="button" data-action="open-edit-product" data-id="{{ $product->id }}"
                class="inline-flex min-h-11 min-w-0 flex-1 items-center justify-center gap-2 rounded-lg bg-brand-800 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-900">
                <svg width="16" height="16" viewBox="0 0 20 20" fill="none" stroke="currentColor"
                    stroke-width="1.6">
                    <path d="M13 3l4 4-10 10H3v-4L13 3z" />
                </svg>
                Edit Produk
            </button>
        </div>
    @endif
</div>
