<div class="flex h-full flex-col">
    <div class="flex shrink-0 items-start justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="font-bold text-ink-main">{{ $stockOpname->opname_number }}</h2>
            <p class="mt-0.5 text-xs text-ink-muted">
                {{ $stockOpname->opname_date->format('d M Y') }}
                · <span class="font-semibold">{{ ucfirst(str_replace('_', ' ', $stockOpname->status)) }}</span>
            </p>
        </div>
        <button type="button" onclick="closeAsyncDrawer()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle">✕</button>
    </div>

    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5 text-sm">
        <div class="grid grid-cols-2 gap-3">
            <div>
                <p class="text-xs text-ink-subtle">Dibuat Oleh</p>
                <p class="font-medium">{{ $stockOpname->creator?->name ?? '—' }}</p>
            </div>
            <div>
                <p class="text-xs text-ink-subtle">Disetujui Oleh</p>
                <p class="font-medium">{{ $stockOpname->approver?->name ?? '—' }}</p>
            </div>
        </div>

        @if ($stockOpname->notes)
            <div>
                <p class="text-xs text-ink-subtle">Catatan</p>
                <p>{{ $stockOpname->notes }}</p>
            </div>
        @endif

        <hr>

        <div>
            <p class="mb-2 text-xs font-semibold uppercase text-ink-muted">Item</p>
            <table class="w-full text-sm">
                <thead class="text-left text-xs text-ink-muted">
                    <tr class="border-b">
                        <th class="py-1.5">Item</th>
                        <th class="py-1.5 text-right">Sistem</th>
                        <th class="py-1.5 text-right">Fisik</th>
                        <th class="py-1.5 text-right">Selisih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($stockOpname->items as $it)
                        <tr class="border-b">
                            <td class="py-1.5">{{ $it->inventoryItem?->name }}</td>
                            <td class="py-1.5 text-right">{{ number_format($it->system_stock) }}</td>
                            <td class="py-1.5 text-right">{{ number_format($it->physical_stock) }}</td>
                            <td class="py-1.5 text-right font-semibold
                                {{ $it->difference > 0 ? 'text-green-600' : ($it->difference < 0 ? 'text-red-600' : 'text-ink-muted') }}">
                                {{ $it->difference > 0 ? '+' : '' }}{{ number_format($it->difference) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    @if ($stockOpname->status === 'draft' || $stockOpname->status === 'in_progress')
        <div class="flex shrink-0 justify-end gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-3">
            <form data-async-form data-confirm="Batalkan opname ini?" method="POST" action="{{ route('stock-opname.cancel', $stockOpname->id) }}">
                @csrf
                <button class="rounded-lg border bg-white px-4 py-2 text-sm font-semibold">Batalkan</button>
            </form>
            @if ($canApprove)
                <form data-async-form data-confirm="Setujui opname? Stok akan disesuaikan dan tidak bisa dibatalkan." method="POST" action="{{ route('stock-opname.approve', $stockOpname->id) }}">
                    @csrf
                    <button class="rounded-lg bg-brand-800 px-5 py-2 text-sm font-semibold text-white">Setujui</button>
                </form>
            @endif
        </div>
    @endif
</div>
