<div class="flex h-full flex-col" data-drawer-size="md">
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="font-bold text-ink-main">{{ $goodsReceipt->receipt_number }}</h2>
            <p class="mt-0.5 text-xs text-ink-muted">
                {{ $goodsReceipt->received_date->format('d M Y') }} · {{ $goodsReceipt->supplier?->name }}
            </p>
        </div>
        <button type="button" onclick="closeAsyncDrawer()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle">✕</button>
    </div>

    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-sm">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <p class="text-xs text-ink-subtle">Purchase Order</p>
                <p class="font-medium">{{ $goodsReceipt->purchaseOrder?->po_number ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-ink-subtle">Diterima Oleh</p>
                <p class="font-medium">{{ $goodsReceipt->receiver?->name ?? '—' }}</p>
            </div>
        </div>

        @if ($goodsReceipt->notes)
            <div>
                <p class="text-xs text-ink-subtle">Catatan</p>
                <p>{{ $goodsReceipt->notes }}</p>
            </div>
        @endif

        <hr>

        <div>
            <p class="mb-2 text-xs font-semibold uppercase text-ink-muted">Item</p>
            <table class="w-full text-sm">
                <thead class="text-left text-xs text-ink-muted">
                    <tr class="border-b">
                        <th class="py-1.5">Item</th>
                        <th class="py-1.5 text-right">Qty</th>
                        <th class="py-1.5 text-right">Harga</th>
                        <th class="py-1.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($goodsReceipt->items as $it)
                        <tr class="border-b">
                            <td class="py-1.5">{{ $it->inventoryItem?->name }}</td>
                            <td class="py-1.5 text-right">{{ number_format($it->quantity) }}</td>
                            <td class="py-1.5 text-right">Rp {{ number_format($it->unit_cost) }}</td>
                            <td class="py-1.5 text-right">Rp {{ number_format($it->quantity * $it->unit_cost) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>