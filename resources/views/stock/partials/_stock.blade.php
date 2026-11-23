@php
    $item = $inventory;
@endphp

<div class="flex min-h-0 flex-1 flex-col" data-init="inventory-stock">
    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
        <div class="flex items-center gap-3">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 7h16v13H4z" />
                    <path d="M8 7V4h8v3M8 12h8" />
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-ink-main">Kelola Stok</h2>
                <p class="mt-0.5 text-xs text-ink-muted">
                    Koreksi stok fisik atau catat stok masuk non-pembelian.
                </p>
            </div>
        </div>

        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup modal">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    {{-- FORM --}}
    <form data-async-form data-confirm="Simpan perubahan stok ini?" method="POST"
        action="{{ route('inventory.stock', ['inventory' => $item->id]) }}" class="flex min-h-0 flex-1 flex-col">
        @csrf
        <input type="hidden" name="inventory_item_id" value="{{ $item->id }}">

        <div class="min-h-0 flex-1 space-y-5 overflow-y-auto p-5 sm:p-6">
            {{-- INFO PO --}}
            <div class="rounded-xl border border-brand-100 bg-brand-50/60 p-3.5 text-xs text-brand-900">
                <p class="font-semibold">Stok masuk dari supplier?</p>
                <p class="mt-0.5 text-brand-800/80">
                    Gunakan menu <span class="font-semibold">Pembelian → Penerimaan Barang</span>,
                    bukan form ini. Form ini hanya untuk koreksi stok atau stok masuk non-pembelian.
                </p>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-ink-main">Item Inventori</label>
                <input type="text" readonly value="{{ $item->name }}"
                    class="w-full rounded-lg border border-surface-border bg-surface-ivory px-3.5 py-2.5 text-sm font-medium text-ink-main outline-none">
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold text-ink-main">Stok Saat Ini</label>
                <input type="text" readonly value="{{ number_format($item->stock) }}" data-stock-current="{{ $item->stock }}"
                    class="w-full rounded-lg border border-surface-border bg-surface-ivory px-3.5 py-2.5 text-sm font-semibold text-ink-main outline-none">
            </div>

            <fieldset>
                <legend class="mb-2 block text-sm font-semibold text-ink-main">Jenis Perubahan</legend>
                <div class="grid grid-cols-2 gap-3">
                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-xl border border-surface-border p-3.5 transition has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="radio" name="type" value="in" checked data-stock-type
                            class="h-4 w-4 accent-brand-800">
                        <span>
                            <span class="block text-sm font-semibold text-ink-main">Stok Masuk Lain</span>
                            <span class="mt-0.5 block text-xs text-ink-muted">Retur, transfer, non-supplier</span>
                        </span>
                    </label>

                    <label
                        class="flex cursor-pointer items-center gap-3 rounded-xl border border-surface-border p-3.5 transition has-[:checked]:border-brand-500 has-[:checked]:bg-brand-50">
                        <input type="radio" name="type" value="adjustment" data-stock-type
                            class="h-4 w-4 accent-brand-800">
                        <span>
                            <span class="block text-sm font-semibold text-ink-main">Adjustment</span>
                            <span class="mt-0.5 block text-xs text-ink-muted">Koreksi stok fisik</span>
                        </span>
                    </label>
                </div>
            </fieldset>

            <div data-stock-section="in">
                <label for="stock_quantity" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Jumlah Masuk
                </label>
                <input type="number" name="quantity" id="stock_quantity" min="0.001" step="0.001" placeholder="0"
                    class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <p class="mt-1.5 text-xs text-ink-subtle">
                    Masukkan jumlah barang yang diterima/dikembalikan.
                </p>
            </div>

            <div data-stock-section="adjustment" class="hidden space-y-4">
                <div>
                    <label for="stock_actual" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Stok Fisik
                    </label>
                    <input type="number" name="stock_actual" id="stock_actual" min="0" step="0.001"
                        placeholder="0" data-stock-actual
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-ink-main">Selisih</label>
                    <input type="text" id="stock_difference" readonly
                        class="w-full rounded-lg border border-surface-border bg-surface-ivory px-3.5 py-2.5 text-sm font-semibold text-ink-main outline-none">
                    <p class="mt-1.5 text-xs text-ink-subtle">
                        Selisih dihitung dari stok fisik dikurangi stok saat ini.
                    </p>
                </div>
            </div>

            <div>
                <label for="stock_notes" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Catatan
                    <span id="notesRequired" class="font-normal text-red-500">(wajib)</span>
                </label>
                <textarea name="notes" id="stock_notes" rows="3" required
                    placeholder="Contoh: retur dari cabang, barang rusak, koreksi salah input..."
                    class="w-full resize-y rounded-lg border border-surface-border px-3.5 py-2.5 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"></textarea>
            </div>
        </div>

        <div
            class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
            <button type="button" onclick="closeAsyncModal()"
                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-4 py-2 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                Batal
            </button>
            <button type="submit"
                class="inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-800 px-5 py-2 text-sm font-semibold text-white hover:bg-brand-900">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>
