<div class="flex min-h-0 flex-1 flex-col">
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <h2 class="font-bold text-ink-main">Tambah Penerimaan Barang</h2>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <form data-async-form data-confirm="Simpan penerimaan barang?" method="POST" action="{{ route('goods-receipt.store') }}"
        class="flex min-h-0 flex-1 flex-col">
        @csrf

        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5">
            @if ($errors->any())
                <div class="rounded-lg bg-red-50 px-3 py-2 text-sm text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1.5 block text-sm font-semibold">Supplier</label>
                    <select name="supplier_id" class="w-full rounded-lg border px-3 py-2 text-sm" required>
                        <option value="">— Pilih —</option>
                        @foreach ($suppliers as $s)
                            <option value="{{ $s->id }}" @selected(old('supplier_id') === $s->id)>{{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold">Purchase Order (opsional)</label>
                    <select name="purchase_order_id" class="w-full rounded-lg border px-3 py-2 text-sm">
                        <option value="">— Tanpa PO —</option>
                        @foreach ($purchaseOrders as $po)
                            <option value="{{ $po->id }}" @selected(old('purchase_order_id') === $po->id)>{{ $po->po_number }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold">No. Terima</label>
                    <input name="receipt_number" value="{{ old('receipt_number') }}"
                        class="w-full rounded-lg border px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold">Tanggal Terima</label>
                    <input type="date" name="received_date" value="{{ old('received_date', now()->toDateString()) }}"
                        class="w-full rounded-lg border px-3 py-2 text-sm" required>
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold">Catatan</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border px-3 py-2 text-sm">{{ old('notes') }}</textarea>
            </div>

            <hr>

            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold">Item Diterima</h3>
                <button type="button" onclick="addItemRow('grItems', 'gr-row-template')"
                    class="text-sm font-semibold text-brand-800">
                    Tambah
                </button>
            </div>

            <div id="grItems" class="space-y-2">
                @php $oldItems = old('items', [['inventory_item_id' => '', 'quantity' => '', 'unit_cost' => '']]); @endphp
                @foreach ($oldItems as $i => $row)
                    <div class="grid grid-cols-12 gap-2">
                        <select name="items[{{ $i }}][inventory_item_id]"
                            class="col-span-6 rounded-lg border px-2 py-1.5 text-sm" required>
                            <option value="">— Item —</option>
                            @foreach ($items as $it)
                                <option value="{{ $it->id }}" @selected(($row['inventory_item_id'] ?? '') === $it->id)>{{ $it->name }}
                                </option>
                            @endforeach
                        </select>
                        <input type="number" step="0.001" min="0.001" name="items[{{ $i }}][quantity]"
                            value="{{ $row['quantity'] ?? '' }}" placeholder="Qty"
                            class="col-span-2 rounded-lg border px-2 py-1.5 text-sm" required>
                        <input type="text" inputmode="numeric" autocomplete="off"
                            name="items[{{ $i }}][unit_cost]" value="{{ $row['unit_cost'] ?? '' }}"
                            placeholder="Harga" data-number-format
                            class="col-span-3 rounded-lg border px-2 py-1.5 text-sm" required>
                        <button type="button" onclick="this.parentElement.remove()"
                            class="col-span-1 flex items-center justify-center rounded-lg border px-2 text-red-600"
                            aria-label="Hapus baris">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex shrink-0 justify-end gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-3">
            <button type="button" onclick="closeAsyncModal()"
                class="rounded-lg border bg-white px-4 py-2 text-sm font-semibold">Batal</button>
            <button type="submit"
                class="rounded-lg bg-brand-800 px-5 py-2 text-sm font-semibold text-white">Simpan</button>
        </div>
    </form>
</div>

<template id="gr-row-template">
    <div class="grid grid-cols-12 gap-2">
        <select name="items[__INDEX__][inventory_item_id]" class="col-span-6 rounded-lg border px-2 py-1.5 text-sm"
            required>
            <option value="">— Item —</option>
            @foreach ($items as $it)
                <option value="{{ $it->id }}">{{ $it->name }}</option>
            @endforeach
        </select>
        <input type="number" step="0.001" min="0.001" name="items[__INDEX__][quantity]" placeholder="Qty"
            class="col-span-2 rounded-lg border px-2 py-1.5 text-sm" required>
        <input type="text" inputmode="numeric" autocomplete="off" name="items[__INDEX__][unit_cost]"
            placeholder="Harga" data-number-format
            class="col-span-3 rounded-lg border px-2 py-1.5 text-sm" required>
        <button type="button" onclick="this.parentElement.remove()"
            class="col-span-1 flex items-center justify-center rounded-lg border px-2 text-red-600"
            aria-label="Hapus baris">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>
</template>
