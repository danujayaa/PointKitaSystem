@php
    $isEdit = isset($inventory) && $inventory;
    $item = $isEdit ? $inventory : null;
    $action = $isEdit ? route('inventory.update', $item->id) : route('inventory.store');
@endphp

<div class="flex min-h-0 flex-1 flex-col">
    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M3 20V10l9-7 9 7v10" />
                    <path d="M9 20v-7h6v7" />
                </svg>
            </div>
            <div>
                <h2 class="text-base font-bold text-ink-main">
                    {{ $isEdit ? 'Edit Item Inventori' : 'Tambah Item Inventori' }}
                </h2>
                <p class="mt-0.5 text-xs text-ink-muted">Lengkapi informasi item inventori.</p>
            </div>
        </div>

        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted transition hover:bg-surface-subtle hover:text-ink-main"
            aria-label="Tutup modal">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    {{-- FORM --}}
    <form data-async-form data-confirm="{{ $isEdit ? 'Simpan perubahan item ini?' : 'Tambahkan item inventori ini?' }}"
        method="POST" action="{{ $action }}" class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="min-h-0 flex-1 space-y-5 overflow-y-auto p-5 sm:p-6">
            @if ($errors->any())
                <div class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
                    <ul class="list-inside list-disc">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- NAMA --}}
            <div>
                <label for="field_name" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Nama Item <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" id="field_name" required
                    value="{{ old('name', $item->name ?? '') }}"
                    class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                    placeholder="Contoh: Beras Premium">
            </div>

            {{-- KATEGORI & SATUAN --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="field_category_id" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Kategori <span class="text-red-600">*</span>
                    </label>
                    <select name="category_id" id="field_category_id" required
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $c)
                            <option value="{{ $c->id }}" @selected(old('category_id', $item->category_id ?? null) === $c->id)>
                                {{ $c->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="field_unit_id" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Satuan <span class="text-red-600">*</span>
                    </label>
                    <select name="unit_id" id="field_unit_id" required
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        <option value="">Pilih Satuan</option>
                        @foreach ($units as $u)
                            <option value="{{ $u->id }}" @selected(old('unit_id', $item->unit_id ?? null) === $u->id)>
                                {{ $u->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- SKU & BARCODE --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="field_sku" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        SKU <span class="font-normal text-ink-subtle">(opsional)</span>
                    </label>
                    <input type="text" name="sku" id="field_sku" value="{{ old('sku', $item->sku ?? '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="Contoh: BRS-001">
                </div>
                <div>
                    <label for="field_barcode" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Barcode <span class="font-normal text-ink-subtle">(opsional)</span>
                    </label>
                    <input type="text" name="barcode" id="field_barcode"
                        value="{{ old('barcode', $item->barcode ?? '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="Scan atau ketik barcode">
                </div>
            </div>

            {{-- STOK & MIN STOK --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="field_stock" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Stok Awal
                    </label>
                    @php
                        $stockVal = old('stock', $item->stock ?? 0);
                        $stockVal = (float) $stockVal === 0.0 ? '' : (string) (float) $stockVal;
                    @endphp
                    <input type="text" id="field_stock" name="stock" inputmode="decimal"
                        value="{{ $stockVal }}" @if ($isEdit) readonly @endif placeholder="0"
                        class="w-full rounded-lg border px-3 py-2.5 text-sm outline-none transition
                            {{ $isEdit
                                ? 'border-surface-border bg-surface-subtle text-ink-subtle cursor-not-allowed'
                                : 'border-surface-border bg-white text-ink-main focus:border-brand-500 focus:ring-2 focus:ring-brand-100' }}" />
                    <p id="stockHelp" class="mt-1.5 text-xs leading-5 text-ink-subtle">
                        @if ($isEdit)
                            Stok tidak dapat diubah dari form edit. Gunakan menu Kelola Stok.
                        @else
                            Stok awal saat item dibuat. Untuk perubahan berikutnya gunakan menu Kelola Stok.
                        @endif
                    </p>
                </div>

                <div>
                    <label for="field_min_stock" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Minimum Stok
                    </label>
                    <input type="text" name="min_stock" id="field_min_stock" inputmode="decimal"
                        value="{{ old('min_stock', (float) ($item->min_stock ?? 0) ?: '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="5">
                </div>
            </div>

            {{-- REORDER --}}
            @if (!empty($form_fields['reorder']))
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="field_reorder_point" class="mb-1.5 block text-sm font-semibold text-ink-main">
                            Titik Reorder
                        </label>
                        <input type="text" name="reorder_point" id="field_reorder_point" inputmode="decimal"
                            value="{{ old('reorder_point', (float) ($item->reorder_point ?? 0) ?: '') }}"
                            class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                            placeholder="0">
                        <p class="mt-1.5 text-xs text-ink-subtle">
                            Batas minimal sebelum otomatis pesan ke supplier.
                        </p>
                    </div>
                    <div>
                        <label for="field_reorder_quantity" class="mb-1.5 block text-sm font-semibold text-ink-main">
                            Jumlah Reorder
                        </label>
                        <input type="text" name="reorder_quantity" id="field_reorder_quantity"
                            inputmode="decimal"
                            value="{{ old('reorder_quantity', (float) ($item->reorder_quantity ?? 0) ?: '') }}"
                            class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                            placeholder="0">
                        <p class="mt-1.5 text-xs text-ink-subtle">
                            Jumlah standar saat restock.
                        </p>
                    </div>
                </div>
            @endif

            {{-- HARGA BELI & METODE --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="field_cost_price" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Harga Beli per Satuan
                    </label>
                    <div class="relative">
                        <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-ink-muted">Rp</span>
                        @php
                            $cost = (float) old('cost_price', $item->cost_price ?? 0);
                            $costDisplay = $cost === 0.0 ? '' : number_format($cost, 0, ',', '');
                        @endphp
                        <input type="text" name="cost_price" id="field_cost_price" inputmode="numeric"
                            value="{{ $costDisplay }}" data-number-format
                            class="w-full rounded-lg border border-surface-border py-2.5 pl-10 pr-3.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                            placeholder="0" autocomplete="off">
                    </div>
                </div>

                <div>
                    <label for="field_cost_method" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Metode Biaya
                    </label>
                    <select name="cost_method" id="field_cost_method"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        @foreach ($cost_methods as $val => $label)
                            <option value="{{ $val }}" @selected(old('cost_method', $item->cost_method ?? 'fifo') === $val)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- SUPPLIER --}}
            @if (!empty($form_fields['supplier']))
                <div>
                    <label for="field_supplier_id" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Supplier <span class="font-normal text-ink-subtle">(opsional)</span>
                    </label>
                    <select name="supplier_id" id="field_supplier_id"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        <option value="">Pilih Supplier</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" @selected(old('supplier_id', $item->supplier_id ?? null) === $s->id)>
                                {{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            {{-- TRACKING FLAGS --}}
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                @if (!empty($form_fields['expiry_tracking']))
                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-xl border border-surface-border p-3.5 transition has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="checkbox" name="expiry_tracking" value="1" @checked(old('expiry_tracking', $item->expiry_tracking ?? false))
                            class="h-4 w-4 accent-brand-800">
                        <span>
                            <span class="block text-sm font-semibold text-ink-main">Lacak Kedaluwarsa</span>
                            <span class="mt-0.5 block text-xs text-ink-muted">Catat tanggal kedaluwarsa</span>
                        </span>
                    </label>
                @endif
                @if (!empty($form_fields['batch_tracking']))
                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-xl border border-surface-border p-3.5 transition has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="checkbox" name="batch_tracking" value="1" @checked(old('batch_tracking', $item->batch_tracking ?? false))
                            class="h-4 w-4 accent-brand-800">
                        <span>
                            <span class="block text-sm font-semibold text-ink-main">Lacak Batch</span>
                            <span class="mt-0.5 block text-xs text-ink-muted">Catat nomor batch/lot</span>
                        </span>
                    </label>
                @endif
            </div>
        </div>

        <div
            class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" onclick="closeAsyncModal()"
                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-4 py-2 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                Batal
            </button>
            <button type="submit"
                class="inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-800 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-400 focus:ring-offset-2">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
