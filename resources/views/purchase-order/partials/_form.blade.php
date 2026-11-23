@php
    $isEdit = isset($purchaseOrder);
    $action = $isEdit ? route('purchase-order.update', $purchaseOrder->id) : route('purchase-order.store');
    $method = $isEdit ? 'PUT' : 'POST';
@endphp
<div class="flex min-h-0 flex-1 flex-col">
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <h2 class="font-bold text-ink-main">{{ $isEdit ? 'Edit Purchase Order' : 'Buat Purchase Order' }}</h2>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <form data-async-form
        data-confirm="{{ $isEdit ? 'Simpan perubahan Purchase Order?' : 'Simpan Purchase Order ini sebagai draft?' }}"
        method="POST" action="{{ $action }}" class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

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
                            <option value="{{ $s->id }}" @selected(old('supplier_id', $purchaseOrder->supplier_id ?? null) === $s->id)>{{ $s->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold">Tanggal Pesan</label>
                    <input type="date" name="order_date"
                        value="{{ old('order_date', isset($purchaseOrder) ? $purchaseOrder->order_date?->toDateString() : now()->toDateString()) }}"
                        class="w-full rounded-lg border px-3 py-2 text-sm" required>
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold">Estimasi Datang</label>
                    <input type="date" name="expected_delivery_date"
                        value="{{ old('expected_delivery_date', isset($purchaseOrder) ? $purchaseOrder->expected_delivery_date?->toDateString() : '') }}"
                        class="w-full rounded-lg border px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold">Pajak (opsional)</label>
                    <input type="number" step="0.01" min="0" name="tax_amount"
                        value="{{ old('tax_amount', $purchaseOrder->tax_amount ?? 0) }}"
                        class="w-full rounded-lg border px-3 py-2 text-sm">
                </div>
            </div>

            <div>
                <label class="mb-1.5 block text-sm font-semibold">Catatan</label>
                <textarea name="notes" rows="2" class="w-full rounded-lg border px-3 py-2 text-sm">{{ old('notes', $purchaseOrder->notes ?? '') }}</textarea>
            </div>

            <hr>

            <div class="flex items-center justify-between">
                <h3 class="text-sm font-semibold">Item</h3>
                <button type="button" onclick="addItemRow('poItems', 'po-row-template')"
                    class="text-sm font-semibold text-brand-800">
                    Tambah
                </button>
            </div>

            <div id="poItems" class="space-y-2">
                @php
                    $defaultItems = [['inventory_item_id' => '', 'ordered_quantity' => '', 'unit_cost' => '']];
                    $oldItems = old('items');

                    if ($oldItems === null) {
                        $oldItems = isset($purchaseOrder)
                            ? $purchaseOrder->items
                                ->map(
                                    fn($it) => [
                                        'inventory_item_id' => $it->inventory_item_id,
                                        'ordered_quantity' => $it->ordered_quantity,
                                        'unit_cost' => $it->unit_cost,
                                    ],
                                )
                                ->all()
                            : $defaultItems;
                    }
                @endphp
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
                        <input type="number" step="0.001" min="0.001"
                            name="items[{{ $i }}][ordered_quantity]"
                            value="{{ $row['ordered_quantity'] ?? '' }}" placeholder="Qty"
                            class="col-span-2 rounded-lg border px-2 py-1.5 text-sm" required>
                        <input type="text" inputmode="numeric" autocomplete="off"
                            name="items[{{ $i }}][unit_cost]" value="{{ $row['unit_cost'] ?? '' }}"
                            placeholder="Harga" data-number-format
                            class="number-format col-span-3 rounded-lg border px-2 py-1.5 text-sm" required>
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
            <button type="submit" class="rounded-lg bg-brand-800 px-5 py-2 text-sm font-semibold text-white">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Draft' }}
            </button>
        </div>
    </form>
</div>

<template id="po-row-template">
    <div class="grid grid-cols-12 gap-2">
        <select name="items[__INDEX__][inventory_item_id]" class="col-span-6 rounded-lg border px-2 py-1.5 text-sm"
            required>
            <option value="">— Item —</option>
            @foreach ($items as $it)
                <option value="{{ $it->id }}">{{ $it->name }}</option>
            @endforeach
        </select>
        <input type="number" step="0.001" min="0.001" name="items[__INDEX__][ordered_quantity]"
            placeholder="Qty" class="col-span-2 rounded-lg border px-2 py-1.5 text-sm" required>
        <input type="text" inputmode="numeric" autocomplete="off" name="items[__INDEX__][unit_cost]"
            placeholder="Harga" data-number-format
            class="number-format col-span-3 rounded-lg border px-2 py-1.5 text-sm" required>
        <button type="button" onclick="this.parentElement.remove()"
            class="col-span-1 flex items-center justify-center rounded-lg border px-2 text-red-600"
            aria-label="Hapus baris">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>
</template>
