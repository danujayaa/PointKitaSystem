<div class="flex h-full flex-col" data-drawer-size="xl">
    <div class="flex shrink-0 items-start justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="font-bold text-ink-main">{{ $purchaseOrder->po_number }}</h2>
            <p class="mt-0.5 text-xs text-ink-muted">
                {{ $purchaseOrder->order_date->format('d M Y') }} · {{ $purchaseOrder->supplier?->name }}
                · <span class="font-semibold">{{ ucfirst($purchaseOrder->status) }}</span>
            </p>
        </div>
        <button type="button" onclick="closeAsyncDrawer()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle">✕</button>
    </div>

    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-sm">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <p class="text-xs text-ink-subtle">Estimasi Datang</p>
                <p class="font-medium">{{ $purchaseOrder->expected_delivery_date?->format('d M Y') ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-ink-subtle">Dibuat Oleh</p>
                <p class="font-medium">{{ $purchaseOrder->creator?->name ?? '—' }}</p>
            </div>
        </div>

        @if ($purchaseOrder->notes)
            <div>
                <p class="text-xs text-ink-subtle">Catatan</p>
                <p>{{ $purchaseOrder->notes }}</p>
            </div>
        @endif

        <hr>

        <div>
            <p class="mb-2 text-xs font-semibold uppercase text-ink-muted">Item</p>
            <table class="w-full text-sm">
                <thead class="text-left text-xs text-ink-muted">
                    <tr class="border-b">
                        <th class="py-1.5">Item</th>
                        <th class="py-1.5 text-right">Dipesan</th>
                        <th class="py-1.5 text-right">Diterima</th>
                        <th class="py-1.5 text-right">Harga</th>
                        <th class="py-1.5 text-right">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($purchaseOrder->items as $it)
                        <tr class="border-b">
                            <td class="py-1.5">{{ $it->inventoryItem?->name }}</td>
                            <td class="py-1.5 text-right">{{ number_format($it->ordered_quantity) }}</td>
                            <td class="py-1.5 text-right">{{ number_format($it->received_quantity) }}</td>
                            <td class="py-1.5 text-right">Rp {{ number_format($it->unit_cost) }}</td>
                            <td class="py-1.5 text-right">Rp {{ number_format($it->subtotal) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="4" class="pt-2 text-right text-xs text-ink-subtle">Subtotal</td>
                        <td class="pt-2 text-right font-semibold">Rp {{ number_format($purchaseOrder->subtotal) }}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right text-xs text-ink-subtle">Pajak</td>
                        <td class="text-right font-semibold">Rp {{ number_format($purchaseOrder->tax_amount) }}</td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right text-xs font-semibold text-ink-main">Total</td>
                        <td class="text-right font-bold text-brand-800">Rp {{ number_format($purchaseOrder->total_amount) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        @if ($purchaseOrder->goodsReceipts->isNotEmpty())
            <hr>
            <div>
                <p class="mb-2 text-xs font-semibold uppercase text-ink-muted">Penerimaan Terakhir</p>
                <ul class="space-y-1 text-sm">
                    @foreach ($purchaseOrder->goodsReceipts as $gr)
                        <li class="flex justify-between">
                            <span>{{ $gr->receipt_number }}</span>
                            <span class="text-ink-muted">{{ $gr->received_date->format('d M Y') }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @if (in_array($purchaseOrder->status, ['draft', 'ordered', 'partial']))
        <div class="flex shrink-0 justify-end gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-3">
            @if ($purchaseOrder->status === 'draft')
                <form method="POST" action="{{ route('purchase-order.mark-ordered', $purchaseOrder->id) }}"
                    data-confirm="Tandai PO ini sudah dipesan ke supplier?">
                    @csrf
                    <button class="rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white">Tandai Dipesan</button>
                </form>
            @endif
            <form method="POST" action="{{ route('purchase-order.cancel', $purchaseOrder->id) }}"
                data-confirm="Batalkan PO ini? Tindakan ini tidak bisa di-undo.">
                @csrf
                <button class="rounded-lg border bg-white px-4 py-2 text-sm font-semibold">Batalkan</button>
            </form>
        </div>
    @endif
</div>