@php
    use Carbon\Carbon;

    $typeMeta = match ($stock_mutation->type) {
        'initial' => ['label' => 'Stok Awal', 'badge' => 'bg-blue-50 text-blue-700', 'quantity' => 'text-blue-700'],
        'in' => ['label' => 'Masuk', 'badge' => 'bg-brand-50 text-brand-800', 'quantity' => 'text-brand-800'],
        'out' => ['label' => 'Keluar', 'badge' => 'bg-red-50 text-red-700', 'quantity' => 'text-red-700'],
        'adjustment' => [
            'label' => 'Penyesuaian',
            'badge' => 'bg-amber-50 text-amber-700',
            'quantity' => 'text-amber-700',
        ],
        default => [
            'label' => ucfirst($stock_mutation->type),
            'badge' => 'bg-surface-ivory text-ink-muted',
            'quantity' => 'text-ink-main',
        ],
    };

    $unit = $stock_mutation->inventoryItem?->unit?->name ?? '-';
    $itemName = $stock_mutation->inventoryItem?->name ?? '-';
    $createdBy = $stock_mutation->createdBy?->name ?? '-';

    $createdAt = $stock_mutation->created_at
        ? Carbon::parse($stock_mutation->created_at)->timezone('Asia/Jakarta')->format('d M Y, H:i')
        : '-';
@endphp

<div class="flex h-full flex-col" data-drawer-size="lg">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-surface-border px-5 py-4">
        <div class="min-w-0">
            <h2 class="break-words text-base font-bold text-ink-main">{{ $itemName }}</h2>
            <span
                class="mt-1 inline-flex items-center rounded-lg px-2.5 py-1 text-xs font-semibold {{ $typeMeta['badge'] }}">
                {{ $typeMeta['label'] }}
            </span>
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

        {{-- INFORMASI --}}
        <section class="overflow-hidden rounded-2xl border border-surface-border">
            <div class="border-b border-surface-border bg-surface-ivory/70 px-4 py-3">
                <h3 class="text-sm font-bold text-ink-main">Informasi Mutasi Stok</h3>
            </div>

            <dl class="grid grid-cols-1 gap-0 sm:grid-cols-2">
                <div class="border-b border-surface-border px-4 py-3">
                    <dt class="text-xs font-medium text-ink-muted">Nama inventory</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-ink-main">{{ $itemName }}</dd>
                </div>

                <div class="border-b border-surface-border px-4 py-3">
                    <dt class="text-xs font-medium text-ink-muted">Tipe mutasi</dt>
                    <dd class="mt-1 text-sm font-semibold text-ink-main">{{ $typeMeta['label'] }}</dd>
                </div>

                <div class="border-b border-surface-border px-4 py-3 sm:col-span-2">
                    <dt class="text-xs font-medium text-ink-muted">Waktu</dt>
                    <dd class="mt-1 text-sm font-semibold text-ink-main">{{ $createdAt }}</dd>
                </div>

                <div class="border-b border-surface-border px-4 py-3">
                    <dt class="text-xs font-medium text-ink-muted">Kuantitas</dt>
                    <dd class="mt-1 inline-flex items-center gap-2 text-sm font-bold {{ $typeMeta['quantity'] }}">
                        @if ($stock_mutation->type === 'in')
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 19V5m-5 5 5-5 5 5" />
                            </svg>
                        @elseif ($stock_mutation->type === 'out')
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M5 12h14" />
                            </svg>
                        @elseif ($stock_mutation->type === 'adjustment')
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 7v5h-5M4 17v-5h5" />
                                <path d="M5.6 9a7 7 0 0 1 11.6-2L20 12M4 12l2.8 5a7 7 0 0 0 11.6-2" />
                            </svg>
                        @elseif ($stock_mutation->type === 'initial')
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 3v13m-5-5 5 5 5-5" />
                                <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                            </svg>
                        @endif
                        {{ number_format($stock_mutation->quantity) }} {{ $unit }}
                    </dd>
                </div>

                <div class="border-b border-surface-border px-4 py-3">
                    <dt class="text-xs font-medium text-ink-muted">Dibuat oleh</dt>
                    <dd class="mt-1 break-words text-sm font-semibold text-ink-main">{{ $createdBy }}</dd>
                </div>

                <div class="border-b border-surface-border px-4 py-3">
                    <dt class="text-xs font-medium text-ink-muted">Stok sebelum</dt>
                    <dd class="mt-1 text-sm font-semibold text-ink-main">
                        {{ number_format($stock_mutation->stock_before) }} {{ $unit }}
                    </dd>
                </div>

                <div class="border-b border-surface-border px-4 py-3">
                    <dt class="text-xs font-medium text-ink-muted">Stok sesudah</dt>
                    <dd class="mt-1 text-sm font-semibold text-ink-main">
                        {{ number_format($stock_mutation->stock_after) }} {{ $unit }}
                    </dd>
                </div>
            </dl>
        </section>

        {{-- DESKRIPSI --}}
        <section class="overflow-hidden rounded-2xl border border-surface-border">
            <div class="border-b border-surface-border bg-surface-ivory/70 px-4 py-3">
                <h3 class="text-sm font-bold text-ink-main">Deskripsi</h3>
            </div>
            <div class="px-4 py-4 text-sm leading-relaxed text-ink-muted">
                @if ($stock_mutation->notes)
                    {!! nl2br(e($stock_mutation->notes)) !!}
                @else
                    <span class="italic text-ink-subtle">Tidak ada deskripsi.</span>
                @endif
            </div>
        </section>
    </div>
</div>
