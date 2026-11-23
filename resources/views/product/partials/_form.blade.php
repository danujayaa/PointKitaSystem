@php
    $isEdit = isset($product) && $product;
    $item = $isEdit ? $product : null;
    $action = $isEdit ? route('product.update', $item->id) : route('product.store');

    $oldBom = old('inventory_items');
    if ($oldBom === null) {
        $oldBom =
            $isEdit && $item->bomItems
                ? $item->bomItems
                    ->map(
                        fn($b) => [
                            'inventory_item_id' => $b->id,
                            'quantity' => (float) $b->pivot->quantity,
                        ],
                    )
                    ->all()
                : [];
    }

    $oldVariants = old('variants');
    if ($oldVariants === null) {
        $oldVariants =
            $isEdit && $item->variants
                ? $item->variants
                    ->map(
                        fn($v) => [
                            'id' => $v->id,
                            'name' => $v->name,
                            'sku' => $v->sku,
                            'price_adjustment' => (float) $v->price_adjustment,
                        ],
                    )
                    ->all()
                : [];
    }

    $assignedModifierIds = old('modifier_group_ids', $assigned_modifier_group_ids ?? []);
    $assignedModifierIds = array_map('strval', (array) $assignedModifierIds);

    $priceDisplay = old('price');
    if ($priceDisplay === null) {
        $priceValue = (float) ($item->price ?? 0);
        $priceDisplay = $priceValue ? number_format($priceValue, 0, ',', '.') : '';
    }

    $imageUrl = null;
    if ($isEdit && $item->image_url) {
        $imageUrl = '/storage/' . ltrim($item->image_url, '/');
    }
@endphp

<div class="flex min-h-0 flex-1 flex-col" data-modal-size="5xl" data-init="product-form" data-inventory-items='@json($inventory_items)'
    data-modifier-groups='@json($modifier_groups)'>

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-4 py-4 sm:px-6">
        <div class="flex min-w-0 items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-800">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7">
                    <path d="M3 7h18l-2 13H5L3 7z" />
                    <path d="M8 7a4 4 0 018 0" />
                </svg>
            </span>
            <h2 class="text-base font-semibold text-ink-main">
                {{ $isEdit ? 'Edit Produk' : 'Tambah Produk' }}
            </h2>
        </div>

        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    {{-- FORM --}}
    <form data-async-form data-confirm="{{ $isEdit ? 'Simpan perubahan produk ini?' : 'Tambahkan produk ini?' }}"
        method="POST" action="{{ $action }}" enctype="multipart/form-data" class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-6">
            @if ($errors->any())
                <div class="mb-4 rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2 lg:gap-7">

                {{-- ==================== KIRI ==================== --}}
                <div class="min-w-0 space-y-4">

                    {{-- Nama Produk --}}
                    <div>
                        <label for="field_name" class="mb-1.5 block text-sm font-medium text-ink-main">
                            Nama Produk
                        </label>
                        <input type="text" name="name" id="field_name"
                            value="{{ old('name', $item->name ?? '') }}" placeholder="Contoh: Nasi Goreng Spesial"
                            autocomplete="off"
                            class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    </div>

                    {{-- Jenis Produk (readonly) --}}
                    <div>
                        <label class="mb-1.5 block text-sm font-medium text-ink-main">Jenis Produk</label>

                        <div
                            class="flex items-center gap-2 rounded-lg border border-surface-border bg-surface-ivory px-3 py-2.5 text-sm text-ink-main">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <path d="M3 7h18l-2 13H5L3 7z" />
                                <path d="M8 7a4 4 0 018 0" />
                            </svg>
                            <span>{{ $kind_label }}</span>
                        </div>

                        <small class="mt-1.5 block text-xs leading-relaxed text-ink-subtle">
                            Jenis produk mengikuti tipe bisnis toko Anda dan tidak dapat diubah.
                        </small>

                        <input type="hidden" name="product_kind" id="field_product_kind"
                            value="{{ old('product_kind', $fixed_kind) }}">
                    </div>

                    {{-- Kategori & Satuan --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="field_category_id" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Kategori
                            </label>
                            <select name="category_id" id="field_category_id"
                                class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                <option value="">Pilih Kategori</option>
                                @foreach ($categories as $c)
                                    <option value="{{ $c->id }}" @selected((string) old('category_id', $item->category_id ?? '') === (string) $c->id)>
                                        {{ $c->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="field_unit_id" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Satuan
                            </label>
                            <select name="unit_id" id="field_unit_id"
                                class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                <option value="">Pilih Satuan</option>
                                @foreach ($units as $u)
                                    <option value="{{ $u->id }}" @selected((string) old('unit_id', $item->unit_id ?? '') === (string) $u->id)>
                                        {{ $u->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- VARIAN --}}
                    @if ($uses_variant)
                        <div id="variantSection" class="overflow-hidden rounded-2xl border border-surface-border bg-white">

                            {{-- Header --}}
                            <div class="flex flex-col gap-3 border-b border-surface-border bg-surface-ivory/60 p-4 sm:flex-row sm:items-center sm:justify-between">
                                <div class="flex items-start gap-3">
                                    <div>
                                        <h3 class="text-sm font-bold text-ink-main">Pilihan Ukuran / Rasa</h3>
                                        <p class="mt-1 max-w-xl text-xs leading-relaxed text-ink-muted">
                                            Tambahkan variasi produk seperti Regular, Large, Hot, atau Ice.
                                            Setiap pilihan dapat memiliki harga tambahan.
                                        </p>
                                    </div>
                                </div>

                                <button type="button" data-action="add-variant"
                                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-brand-900">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2">
                                        <path d="M12 5v14M5 12h14" />
                                    </svg>
                                    Tambah Pilihan
                                </button>
                            </div>

                            {{-- Variant List --}}
                            <div class="space-y-3 p-4">
                                <div id="variantList" class="space-y-3">
                                    @foreach ($oldVariants as $i => $v)
                                        <div class="variant-row relative rounded-xl border border-surface-border bg-white p-4 transition hover:border-brand-200">

                                            <input type="hidden" name="variants[{{ $i }}][id]"
                                                value="{{ $v['id'] ?? '' }}">

                                            <div class="mb-4 flex items-center justify-between">
                                                <span class="inline-flex items-center gap-2 text-xs font-semibold text-ink-muted">
                                                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-surface-subtle text-ink-muted">
                                                        {{ $loop->iteration }}
                                                    </span>
                                                    Pilihan produk
                                                </span>

                                                <button type="button" data-action="remove-variant"
                                                    title="Hapus pilihan"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-subtle transition hover:bg-red-50 hover:text-red-600">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
                                                    </svg>
                                                </button>
                                            </div>

                                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                                <div>
                                                    <label class="mb-1.5 block text-xs font-semibold text-ink-muted">
                                                        Nama pilihan <span class="text-red-500">*</span>
                                                    </label>
                                                    <input type="text" name="variants[{{ $i }}][name]"
                                                        value="{{ $v['name'] ?? '' }}"
                                                        placeholder="Contoh: Regular, Large"
                                                        class="variant-name w-full rounded-xl border border-surface-border bg-surface-ivory/40 px-3 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-100">
                                                </div>

                                                <div>
                                                    <label class="mb-1.5 block text-xs font-semibold text-ink-muted">
                                                        Kode SKU <span class="font-normal text-ink-subtle">(opsional)</span>
                                                    </label>
                                                    <input type="text" name="variants[{{ $i }}][sku]"
                                                        value="{{ $v['sku'] ?? '' }}"
                                                        placeholder="Contoh: RGL-01"
                                                        class="w-full rounded-xl border border-surface-border bg-surface-ivory/40 px-3 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-100">
                                                </div>

                                                <div>
                                                    <label class="mb-1.5 block text-xs font-semibold text-ink-muted">
                                                        Tambahan harga
                                                    </label>
                                                    <div class="relative">
                                                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-ink-subtle">Rp</span>
                                                        <input type="number"
                                                            name="variants[{{ $i }}][price_adjustment]"
                                                            value="{{ (float) ($v['price_adjustment'] ?? 0) }}"
                                                            min="0" step="100" placeholder="0"
                                                            class="w-full rounded-xl border border-surface-border bg-surface-ivory/40 py-2.5 pl-9 pr-3 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-100">
                                                    </div>
                                                    <p class="mt-1.5 text-[11px] text-ink-subtle">
                                                        Isi 0 jika tidak ada tambahan harga.
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>

                                {{-- Empty State --}}
                                <div id="variantEmpty"
                                    class="{{ count($oldVariants) ? 'hidden' : 'flex' }} flex-col items-center justify-center rounded-xl border border-dashed border-surface-border bg-surface-ivory/40 px-4 py-8 text-center">

                                    <p class="text-sm font-semibold text-ink-main">Belum ada pilihan produk</p>
                                    <p class="mt-1 text-xs text-ink-muted">
                                        Tambahkan ukuran, rasa, atau variasi lainnya.
                                    </p>

                                    <button type="button" data-action="add-variant"
                                        class="mt-4 text-xs font-semibold text-brand-800 hover:text-brand-900">
                                        Tambah pilihan pertama
                                    </button>
                                </div>
                            </div>

                            {{-- Template Variant --}}
                            <template id="variant-row-template">
                                <div class="variant-row relative rounded-xl border border-surface-border bg-white p-4 transition hover:border-brand-200">

                                    <input type="hidden" name="variants[__INDEX__][id]" value="">

                                    <div class="mb-4 flex items-center justify-between">
                                        <span class="inline-flex items-center gap-2 text-xs font-semibold text-ink-muted">
                                            <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-surface-subtle text-ink-muted">
                                                +
                                            </span>
                                            Pilihan produk
                                        </span>

                                        <button type="button" data-action="remove-variant"
                                            title="Hapus pilihan"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-subtle transition hover:bg-red-50 hover:text-red-600">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
                                            </svg>
                                        </button>
                                    </div>

                                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                        <div>
                                            <label class="mb-1.5 block text-xs font-semibold text-ink-muted">
                                                Nama pilihan <span class="text-red-500">*</span>
                                            </label>
                                            <input type="text" name="variants[__INDEX__][name]"
                                                placeholder="Contoh: Regular, Large"
                                                class="variant-name w-full rounded-xl border border-surface-border bg-surface-ivory/40 px-3 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-100">
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-xs font-semibold text-ink-muted">
                                                Kode SKU <span class="font-normal text-ink-subtle">(opsional)</span>
                                            </label>
                                            <input type="text" name="variants[__INDEX__][sku]"
                                                placeholder="Contoh: RGL-01"
                                                class="w-full rounded-xl border border-surface-border bg-surface-ivory/40 px-3 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-100">
                                        </div>

                                        <div>
                                            <label class="mb-1.5 block text-xs font-semibold text-ink-muted">
                                                Tambahan harga
                                            </label>
                                            <div class="relative">
                                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-xs font-semibold text-ink-subtle">Rp</span>
                                                <input type="number" name="variants[__INDEX__][price_adjustment]"
                                                    value="0" min="0" step="100" placeholder="0"
                                                    class="w-full rounded-xl border border-surface-border bg-surface-ivory/40 py-2.5 pl-9 pr-3 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:bg-white focus:ring-2 focus:ring-brand-100">
                                            </div>
                                            <p class="mt-1.5 text-[11px] text-ink-subtle">
                                                Isi 0 jika tidak ada tambahan harga.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    @endif

                    {{-- MODIFIER --}}
                    @if ($uses_modifier)
                        <div id="modifierSection" class="overflow-hidden rounded-2xl border border-surface-border bg-white">

                            {{-- Header --}}
                            <div class="flex items-start gap-3 border-b border-surface-border bg-surface-ivory/60 p-4">
                                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path d="M12 3v18M3 12h18" />
                                        <circle cx="12" cy="12" r="8" />
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="text-sm font-bold text-ink-main">Tambahan Produk</h3>
                                    <p class="mt-1 text-xs leading-relaxed text-ink-muted">
                                        Pilih grup tambahan yang tersedia untuk produk ini, seperti level pedas,
                                        extra topping, atau level gula.
                                    </p>
                                </div>
                            </div>

                            <div class="space-y-3 p-4">
                                @forelse ($modifier_groups as $group)
                                    @php
                                        $checked = in_array((string) $group['id'], $assignedModifierIds, true);

                                        $hint = '';
                                        if ($group['min_selection'] === 0 && $group['max_selection'] === 1) {
                                            $hint = 'Boleh pilih 1 atau tidak sama sekali';
                                        } elseif ($group['min_selection'] === 1 && $group['max_selection'] === 1) {
                                            $hint = 'Wajib pilih 1';
                                        } elseif ($group['max_selection'] > 1) {
                                            $hint = 'Pilih ' .
                                                ($group['min_selection'] === 0 ? '0' : $group['min_selection']) .
                                                '–' . $group['max_selection'] . ' opsi';
                                        }
                                    @endphp

                                    <label class="modifier-group-row group flex cursor-pointer items-start gap-3 rounded-xl border p-4 transition
                                        {{ $checked
                                            ? 'border-brand-400 bg-brand-50/60 shadow-sm'
                                            : 'border-surface-border bg-white hover:border-brand-200 hover:bg-surface-ivory/50' }}">

                                        <input type="checkbox" name="modifier_group_ids[]"
                                            value="{{ $group['id'] }}" @checked($checked)
                                            class="mt-1 h-4 w-4 shrink-0 accent-brand-800">

                                        <div class="min-w-0 flex-1">
                                            {{-- Group Header --}}
                                            <div class="flex flex-wrap items-center justify-between gap-2">
                                                <div class="flex flex-wrap items-center gap-2">
                                                    <span class="text-sm font-bold text-ink-main">
                                                        {{ $group['name'] }}
                                                    </span>

                                                    @if ($group['is_required'])
                                                        <span class="rounded-md bg-red-50 px-2 py-1 text-[10px] font-bold text-red-700">
                                                            Wajib
                                                        </span>
                                                    @else
                                                        <span class="rounded-md bg-surface-subtle px-2 py-1 text-[10px] font-semibold text-ink-muted">
                                                            Opsional
                                                        </span>
                                                    @endif
                                                </div>

                                                <span class="text-[11px] font-medium text-ink-subtle">
                                                    {{ count($group['options'] ?? []) }} opsi
                                                </span>
                                            </div>

                                            @if ($hint)
                                                <p class="mt-1 text-xs text-ink-muted">
                                                    {{ $hint }}
                                                </p>
                                            @endif

                                            {{-- Options --}}
                                            @if (!empty($group['options']))
                                                <div class="mt-3 flex flex-wrap gap-2">
                                                    @foreach ($group['options'] as $opt)
                                                        <span class="inline-flex items-center gap-2 rounded-lg border border-surface-border bg-white px-2.5 py-1.5 text-xs text-ink-muted">
                                                            <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>

                                                            <span class="font-medium text-ink-main">
                                                                {{ $opt['name'] }}
                                                            </span>

                                                            @if ($opt['price'] > 0)
                                                                <span class="border-l border-surface-border pl-2 font-semibold text-brand-800">
                                                                    Rp {{ number_format($opt['price'], 0, ',', '.') }}
                                                                </span>
                                                            @else
                                                                <span class="text-[10px] text-ink-subtle">
                                                                    Gratis
                                                                </span>
                                                            @endif
                                                        </span>
                                                    @endforeach
                                                </div>
                                            @else
                                                <p class="mt-3 rounded-lg bg-surface-ivory px-3 py-2 text-xs text-ink-subtle">
                                                    Belum ada opsi tambahan pada grup ini.
                                                </p>
                                            @endif
                                        </div>
                                    </label>
                                @empty
                                    <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-surface-border bg-surface-ivory/40 px-4 py-8 text-center">
                                        <p class="text-sm font-semibold text-ink-main">
                                            Belum ada grup tambahan
                                        </p>
                                        <p class="mt-1 max-w-xs text-xs leading-relaxed text-ink-muted">
                                            Buat grup tambahan terlebih dahulu melalui menu
                                            <strong>Tambahan</strong>, lalu pilih grup tersebut di sini.
                                        </p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endif

                    {{-- GAMBAR --}}
                    <div class="relative flex min-h-36 cursor-pointer items-center justify-center rounded-xl border border-dashed border-surface-border bg-surface-ivory/60 p-4 transition hover:border-brand-400 hover:bg-brand-50/40"
                        id="imageUploadArea">
                        <input type="file" id="field_image_url" name="image_url"
                            accept="image/jpeg,image/png,image/webp" hidden>

                        <div id="imagePreviewWrapper"
                            class="{{ $imageUrl ? '' : 'hidden' }} relative w-full rounded-xl border border-surface-border bg-surface-subtle p-3">
                            <img id="imagePreview" src="{{ $imageUrl ?? '' }}"
                                class="mx-auto max-h-48 max-w-full rounded-lg object-contain" alt="Preview produk"
                                style="{{ $imageUrl ? '' : 'display:none' }}">

                            <button type="button" id="removeImage"
                                class="absolute right-2 top-2 inline-flex h-8 w-8 items-center justify-center rounded-full bg-white text-red-600 shadow-md transition hover:bg-red-50"
                                aria-label="Hapus gambar">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                    stroke="currentColor" stroke-width="1.7" stroke-linecap="round">
                                    <line x1="1" y1="1" x2="11" y2="11" />
                                    <line x1="11" y1="1" x2="1" y2="11" />
                                </svg>
                            </button>
                        </div>

                        <div class="image-upload-content flex items-center gap-3 {{ $imageUrl ? 'hidden' : '' }}">
                            <div
                                class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.6">
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <path d="M21 15l-5-5L5 21" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-ink-main">Upload gambar produk</div>
                                <div class="mt-1 text-xs leading-relaxed text-ink-muted">
                                    Klik untuk memilih atau tarik gambar ke sini
                                </div>
                                <div class="mt-1.5 text-[11px] text-ink-subtle">JPG, PNG, WEBP · Maks. 2MB</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ==================== KANAN ==================== --}}
                <div class="min-w-0 space-y-4">

                    {{-- Harga & Min Stok --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="field_price"
                                class="mb-1.5 block text-sm font-medium text-ink-main">Harga</label>
                            <div
                                class="flex overflow-hidden rounded-lg border border-surface-border bg-white focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100">
                                <span
                                    class="inline-flex items-center border-r border-surface-border bg-surface-ivory px-3 text-sm font-medium text-ink-muted">Rp</span>
                                <input type="text" id="field_price" name="price" inputmode="numeric"
                                    autocomplete="off" value="{{ $priceDisplay }}" data-number-format
                                    placeholder="0"
                                    class="min-w-0 flex-1 border-0 bg-transparent px-3 py-2.5 text-sm text-ink-main outline-none focus:ring-0">
                            </div>
                        </div>

                        <div id="minStockGroup">
                            <label for="field_min_stock" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Minimum Stok
                            </label>
                            <input type="number" id="field_min_stock" name="min_stock"
                                value="{{ old('min_stock', $item->min_stock ?? '') }}" placeholder="0"
                                min="0" step="1" autocomplete="off"
                                class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100" required>
                            <small class="mt-1.5 block text-xs leading-relaxed text-ink-subtle">
                                Peringatan muncul ketika stok mencapai batas minimum ini.
                            </small>
                        </div>
                    </div>

                    {{-- SKU & Barcode --}}
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label for="field_sku" class="mb-1.5 block text-sm font-medium text-ink-main">SKU</label>
                            <input type="text" id="field_sku" name="sku"
                                value="{{ old('sku', $item->sku ?? '') }}" placeholder="Opsional" autocomplete="off"
                                class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        </div>
                        <div>
                            <label for="field_barcode"
                                class="mb-1.5 block text-sm font-medium text-ink-main">Barcode</label>
                            <input type="text" id="field_barcode" name="barcode"
                                value="{{ old('barcode', $item->barcode ?? '') }}" placeholder="Opsional"
                                autocomplete="off"
                                class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        </div>
                    </div>

                    {{-- Kelola Inventory toggle --}}
                    <div
                        class="flex items-center justify-between gap-3 rounded-xl border border-surface-border bg-surface-ivory/60 p-3 sm:p-4">
                        <div class="flex min-w-0 items-center gap-3">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800">
                                <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="1.6">
                                    <path
                                        d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z" />
                                    <path d="M3.27 6.96L12 12.01l8.73-5.05" />
                                    <path d="M12 22.08V12" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold text-ink-main">Kelola Inventory</div>
                                <div class="mt-1 text-xs leading-relaxed text-ink-muted">
                                    Produk menggunakan bahan atau stok inventory
                                </div>
                            </div>
                        </div>

                        <label class="relative inline-flex shrink-0 cursor-pointer items-center">
                            <input type="checkbox" id="field_track_stock" name="track_stock" value="1"
                                @checked(old('track_stock', $item->track_stock ?? $fixed_kind !== 'service')) class="peer sr-only">
                            <span
                                class="relative h-6 w-11 rounded-full bg-gray-300 transition after:absolute after:left-1 after:top-1 after:h-4 after:w-4 after:rounded-full after:bg-white after:shadow-sm after:transition-transform peer-checked:bg-brand-800 peer-checked:after:translate-x-5"></span>
                        </label>
                    </div>

                    {{-- Komposisi (BOM) --}}
                    <div id="compositionSection"
                        class="{{ ($item->track_stock ?? $fixed_kind !== 'service') && $fixed_kind === 'menu' ? '' : 'hidden' }} rounded-xl border border-surface-border p-3 sm:p-4">
                        <div class="mb-4">
                            <div class="text-sm font-semibold text-ink-main">Komposisi Produk</div>
                            <div class="mt-1 text-xs leading-relaxed text-ink-muted">
                                Tentukan inventory yang digunakan untuk satu porsi produk.
                            </div>
                        </div>

                        <div id="compositionList" class="space-y-3">
                            @foreach ($oldBom as $i => $bom)
                                @php
                                    $bomItem = collect($inventory_items)->firstWhere('id', $bom['inventory_item_id']);
                                @endphp
                                <div
                                    class="composition-row grid grid-cols-1 items-start gap-3 rounded-lg border border-surface-border bg-white p-3 sm:grid-cols-[minmax(0,1fr)_120px_40px]">
                                    <div class="min-w-0">
                                        <label class="mb-1.5 block text-xs font-medium text-ink-muted">Bahan /
                                            Inventory</label>
                                        <select name="inventory_items[{{ $i }}][inventory_item_id]"
                                            class="inventory-select w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                            <option value="">Pilih Inventory</option>
                                            @foreach ($inventory_items as $inv)
                                                <option value="{{ $inv['id'] }}"
                                                    data-unit="{{ $inv['unit_name'] ?? '' }}"
                                                    @selected((string) $bom['inventory_item_id'] === (string) $inv['id'])>
                                                    {{ $inv['name'] }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <div class="mt-2 text-xs text-ink-muted">
                                            Satuan: <span
                                                class="unit-name font-medium text-ink">{{ $bomItem['unit_name'] ?? '-' }}</span>
                                        </div>
                                    </div>

                                    <div class="min-w-0">
                                        <label class="mb-1.5 block text-xs font-medium text-ink-muted">Jumlah</label>
                                        <input type="number" name="inventory_items[{{ $i }}][quantity]"
                                            value="{{ $bom['quantity'] ?? '' }}" min="0" step="any"
                                            placeholder="Jumlah"
                                            class="composition-quantity w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                    </div>

                                    <div class="flex justify-end sm:pt-6">
                                        <button type="button" data-action="remove-composition"
                                            class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <div id="compositionEmpty"
                            class="{{ count($oldBom) ? 'hidden' : 'flex' }} flex-col items-center justify-center gap-2 rounded-lg border border-dashed border-surface-border px-3 py-6 text-center text-ink-subtle">
                            <svg width="22" height="22" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.5">
                                <path d="M12 5v14" />
                                <path d="M5 12h14" />
                            </svg>
                            <span class="text-xs">Belum ada inventory.</span>
                        </div>

                        <button type="button" data-action="add-composition"
                            class="mt-3 inline-flex min-h-10 w-full items-center justify-center gap-2 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-sm font-medium text-brand-800 transition hover:bg-brand-100">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8">
                                <line x1="12" y1="5" x2="12" y2="19" />
                                <line x1="5" y1="12" x2="19" y2="12" />
                            </svg>
                            Tambah Inventory
                        </button>

                        <template id="composition-row-template">
                            <div
                                class="composition-row grid grid-cols-1 items-start gap-3 rounded-lg border border-surface-border bg-white p-3 sm:grid-cols-[minmax(0,1fr)_120px_40px]">
                                <div class="min-w-0">
                                    <label class="mb-1.5 block text-xs font-medium text-ink-muted">Bahan /
                                        Inventory</label>
                                    <select name="inventory_items[__INDEX__][inventory_item_id]"
                                        class="inventory-select w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                        <option value="">Pilih Inventory</option>
                                        @foreach ($inventory_items as $inv)
                                            <option value="{{ $inv['id'] }}"
                                                data-unit="{{ $inv['unit_name'] ?? '' }}">
                                                {{ $inv['name'] }}
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="mt-2 text-xs text-ink-muted">
                                        Satuan: <span class="unit-name font-medium text-ink">-</span>
                                    </div>
                                </div>

                                <div class="min-w-0">
                                    <label class="mb-1.5 block text-xs font-medium text-ink-muted">Jumlah</label>
                                    <input type="number" name="inventory_items[__INDEX__][quantity]" min="0"
                                        step="any" placeholder="Jumlah"
                                        class="composition-quantity w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                </div>

                                <div class="flex justify-end sm:pt-6">
                                    <button type="button" data-action="remove-composition"
                                        class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>

                    {{-- Waktu Persiapan --}}
                    <div id="preparationTimeGroup" class="{{ $fixed_kind === 'menu' ? '' : 'hidden' }}">
                        <label for="field_preparation_time" class="mb-1.5 block text-sm font-medium text-ink-main">
                            Waktu Persiapan (menit)
                        </label>
                        <input type="number" id="field_preparation_time" name="preparation_time"
                            value="{{ old('preparation_time', $item->preparation_time ?? '') }}" placeholder="0"
                            min="0" step="1"
                            class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    </div>

                    {{-- Deskripsi --}}
                    <div>
                        <label for="field_description" class="mb-1.5 block text-sm font-medium text-ink-main">
                            Deskripsi
                        </label>
                        <textarea id="field_description" name="description" rows="4"
                            placeholder="Tambahkan deskripsi produk (opsional)"
                            class="w-full resize-y rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100">{{ old('description', $item->description ?? '') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <div
            class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-white px-4 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" onclick="closeAsyncModal()"
                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-5 py-2.5 text-sm font-medium text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main">
                Batal
            </button>
            <button type="submit"
                class="inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-200">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
