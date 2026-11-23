@php
    use Illuminate\Support\Str;

    $isDineIn = $order->order_type === 'dine_in';
    $isTakeaway = $order->order_type === 'takeaway';
    $isPreparing = $order->order_status === 'preparing';
    $isServed = $order->order_status === 'served';
    $isCompleted = $order->order_status === 'completed';
    $isCancelled = $order->order_status === 'cancelled';
    $isUnpaid = $order->payment_status === 'unpaid';

    $canServe = $isDineIn && $isPreparing;
    $canComplete = $isServed;
    $canCancel = !$isCompleted && !$isCancelled;

    $paymentCode = $order->storePaymentMethod?->paymentMethod?->code ?? '';
    $paymentName = $order->storePaymentMethod?->paymentMethod?->name ?? '-';
    $paymentTrx = $order->paymentTransaction;

    $orderTime = $order->created_at ? $order->created_at->timezone('Asia/Jakarta')->format('d M Y, H:i') : '-';

    $statusMap = [
        'open' => ['label' => 'Menunggu Bayar', 'classes' => 'bg-amber-50 text-amber-800 ring-amber-200'],
        'preparing' => ['label' => 'Disiapkan', 'classes' => 'bg-blue-50 text-blue-700 ring-blue-200'],
        'served' => ['label' => 'Disajikan', 'classes' => 'bg-purple-50 text-purple-700 ring-purple-200'],
        'completed' => ['label' => 'Selesai', 'classes' => 'bg-brand-50 text-brand-800 ring-brand-200'],
        'cancelled' => ['label' => 'Dibatalkan', 'classes' => 'bg-red-50 text-red-700 ring-red-200'],
    ];
    $statusMeta = $statusMap[$order->order_status] ?? [
        'label' => $order->order_status,
        'classes' => 'bg-surface-subtle text-ink-muted ring-surface-border',
    ];

    $payMap = [
        'unpaid' => ['label' => 'Belum Bayar', 'classes' => 'bg-amber-50 text-amber-800 ring-amber-200'],
        'paid' => ['label' => 'Lunas', 'classes' => 'bg-brand-50 text-brand-800 ring-brand-200'],
        'refunded' => ['label' => 'Dikembalikan', 'classes' => 'bg-red-50 text-red-700 ring-red-200'],
    ];
    $payMeta = $payMap[$order->payment_status] ?? [
        'label' => $order->payment_status,
        'classes' => 'bg-surface-subtle text-ink-muted ring-surface-border',
    ];

    $methodMap = [
        'cash' => ['label' => 'Tunai', 'classes' => 'bg-brand-50 text-brand-800 ring-brand-200'],
        'tunai' => ['label' => 'Tunai', 'classes' => 'bg-brand-50 text-brand-800 ring-brand-200'],
        'qris' => ['label' => 'QRIS', 'classes' => 'bg-blue-50 text-blue-700 ring-blue-200'],
        'transfer' => ['label' => 'Transfer', 'classes' => 'bg-amber-50 text-amber-800 ring-amber-200'],
    ];
    $methodKey = strtolower($paymentCode ?: $paymentName);
    $methodMeta = $methodMap[$methodKey] ?? [
        'label' => $paymentName,
        'classes' => 'bg-surface-subtle text-ink-muted ring-surface-border',
    ];

    $tableNumber = $isDineIn ? $order->diningTable?->table_number : null;
@endphp

<div class="flex h-full flex-col" data-drawer-size="lg">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-start justify-between gap-3 border-b border-surface-border px-5 py-4">
        <div class="min-w-0">
            <p class="text-xs font-semibold uppercase tracking-wider text-ink-subtle">Detail Transaksi</p>
            <h2 class="mt-1 break-words text-base font-bold text-ink-main">{{ $order->order_number }}</h2>
            <p class="mt-1 text-xs text-ink-muted">
                {{ $orderTime }} WIB · Kasir: {{ $order->user?->name ?? '-' }}
            </p>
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

        {{-- INFO PESANAN --}}
        <section class="rounded-xl border border-surface-border p-4">
            <h3 class="mb-4 text-sm font-bold text-ink-main">Info Pesanan</h3>
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <p class="text-xs text-ink-subtle">Status Order</p>
                    <span
                        class="mt-1 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $statusMeta['classes'] }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $statusMeta['label'] }}
                    </span>
                </div>
                <div>
                    <p class="text-xs text-ink-subtle">Metode Bayar</p>
                    <span
                        class="mt-1 inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $methodMeta['classes'] }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $methodMeta['label'] }}
                    </span>
                </div>
                <div>
                    <p class="text-xs text-ink-subtle">Kasir</p>
                    <p class="mt-1 break-words text-sm font-medium text-ink-main">{{ $order->user?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-ink-subtle">Waktu</p>
                    <p class="mt-1 text-sm font-medium text-ink-main">{{ $orderTime }} WIB</p>
                </div>
                @if ($tableNumber)
                    <div class="sm:col-span-2">
                        <p class="text-xs text-ink-subtle">Tempat</p>
                        <p class="mt-1 flex items-center gap-1 text-sm font-medium text-brand-800">
                            <svg width="16" height="16" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                                <ellipse cx="8" cy="5" rx="6" ry="2" />
                                <path d="M8 7v6M5 13h6" />
                            </svg>
                            {{ $tableNumber }}
                        </p>
                    </div>
                @endif
            </div>
        </section>

        {{-- ITEM PESANAN --}}
        <section class="rounded-xl border border-surface-border px-4">
            <h3 class="border-b border-surface-border py-4 text-sm font-bold text-ink-main">Item Pesanan</h3>
            <div class="divide-y divide-surface-border">
                @forelse ($order->items as $item)
                    @php
                        $imageUrl = $item->product?->image_url
                            ? '/storage/' . ltrim($item->product->image_url, '/')
                            : null;
                    @endphp
                    <div class="flex items-start gap-3 py-3">
                        <div
                            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-surface-ivory text-ink-subtle">
                            @if ($imageUrl)
                                <img src="{{ $imageUrl }}" alt="{{ $item->product_name }}"
                                    class="h-full w-full object-cover" onerror="this.style.display='none'">
                            @else
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.5">
                                    <rect x="3" y="3" width="18" height="18" rx="3" />
                                    <circle cx="8.5" cy="8.5" r="1.5" />
                                    <path d="m21 15-5-5L5 21" />
                                </svg>
                            @endif
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm font-semibold text-ink-main">{{ $item->product_name }}</p>
                            @if ($item->variant_name || $item->variant?->name)
                                <p class="mt-0.5 text-xs text-ink-muted">
                                    Pilihan: {{ $item->variant_name ?: $item->variant?->name }}
                                </p>
                            @endif
                            @if ($item->modifiers->count())
                                <div class="mt-1 space-y-0.5">
                                    @foreach ($item->modifiers as $m)
                                        <p class="text-xs text-ink-muted">
                                            + {{ $m->modifier_group_name }}: {{ $m->modifier_option_name }}
                                            @if ($m->unit_price > 0)
                                                (Rp {{ number_format($m->unit_price, 0, ',', '.') }})
                                            @endif
                                        </p>
                                    @endforeach
                                </div>
                            @endif
                            <p class="mt-1 text-xs text-ink-muted">
                                {{ $item->quantity }} × Rp {{ number_format($item->product_price, 0, ',', '.') }}
                            </p>
                        </div>
                        <p class="whitespace-nowrap text-sm font-semibold text-ink-main">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </p>
                    </div>
                @empty
                    <p class="py-4 text-sm text-ink-muted">Tidak ada item pesanan.</p>
                @endforelse
            </div>
        </section>

        {{-- RINGKASAN --}}
        <section class="rounded-xl border border-surface-border p-4">
            <h3 class="mb-4 text-sm font-bold text-ink-main">Ringkasan Pembayaran</h3>
            <div class="space-y-3">
                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-ink-muted">Subtotal</span>
                    <span class="font-medium text-ink-main">Rp
                        {{ number_format($order->subtotal, 0, ',', '.') }}</span>
                </div>
                @if ($order->service_amount > 0)
                    <div class="flex justify-between gap-4 text-sm">
                        <span class="text-ink-muted">Biaya Layanan</span>
                        <span class="font-medium text-ink-main">Rp
                            {{ number_format($order->service_amount, 0, ',', '.') }}</span>
                    </div>
                @endif
                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-ink-muted">Pajak</span>
                    <span class="font-medium text-ink-main">Rp
                        {{ number_format($order->tax_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between gap-4 text-sm">
                    <span class="text-ink-muted">Diskon</span>
                    <span class="font-medium text-brand-800">− Rp
                        {{ number_format($order->discount_amount, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between gap-4 border-t border-surface-border pt-3">
                    <span class="font-bold text-ink-main">Total</span>
                    <span class="text-base font-bold text-brand-800">Rp
                        {{ number_format($order->total, 0, ',', '.') }}</span>
                </div>
            </div>
        </section>

        {{-- STATUS PEMBAYARAN --}}
        <section class="rounded-xl border border-surface-border p-4">
            <h3 class="mb-4 text-sm font-bold text-ink-main">Status Pembayaran</h3>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-4">
                    <span class="text-ink-muted">Status</span>
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $payMeta['classes'] }}">
                        <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        {{ $payMeta['label'] }}
                    </span>
                </div>
                @if ($paymentTrx?->reference_number)
                    <div class="flex justify-between gap-4">
                        <span class="text-ink-muted">No. Referensi</span>
                        <span class="font-medium text-ink-main">{{ $paymentTrx->reference_number }}</span>
                    </div>
                @endif
                @if ($paymentTrx?->proof_image_path)
                    <div>
                        <p class="mb-2 text-ink-muted">Bukti Bayar</p>
                        <img src="/storage/{{ $paymentTrx->proof_image_path }}"
                            class="max-h-48 rounded-lg border border-surface-border">
                    </div>
                @endif
                @if ($isUnpaid && !$isCancelled)
                    <button type="button" data-action="verify-payment" data-id="{{ $order->id }}"
                        class="w-full rounded-lg bg-amber-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-amber-700">
                        Verifikasi Pembayaran
                    </button>
                @endif
            </div>
        </section>

        {{-- REFUND --}}
        @if ($order->refunds->count())
            <section class="rounded-xl border border-red-200 bg-red-50 p-4">
                <h3 class="mb-3 text-sm font-bold text-red-900">Pengembalian Dana</h3>
                <div class="space-y-3">
                    @foreach ($order->refunds as $refund)
                        @php
                            $refundStatus = [
                                'pending' => ['label' => 'Menunggu', 'classes' => 'bg-amber-100 text-amber-800'],
                                'completed' => ['label' => 'Selesai', 'classes' => 'bg-brand-100 text-brand-800'],
                                'failed' => ['label' => 'Gagal', 'classes' => 'bg-red-100 text-red-800'],
                            ][$refund->status] ?? [
                                'label' => $refund->status,
                                'classes' => 'bg-surface-subtle text-ink-muted',
                            ];
                        @endphp
                        <div class="flex items-start justify-between gap-3 rounded-lg bg-white p-3">
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-ink-main">Rp
                                    {{ number_format($refund->amount, 0, ',', '.') }}</p>
                                <p class="mt-1 text-xs text-ink-muted">
                                    @switch($refund->method_code)
                                        @case('cash')
                                            Tunai
                                        @break
                                        @case('qris')
                                            Qris
                                        @break
                                        @default
                                            {{ ucfirst($refund->method_code ?? '-') }}
                                    @endswitch
                                </p>
                                @if ($refund->notes)
                                    <p class="mt-1 text-xs text-ink-subtle">{{ $refund->notes }}</p>
                                @endif
                            </div>
                            <div class="flex shrink-0 flex-col items-end gap-2">
                                <span
                                    class="rounded-full px-2 py-1 text-xs font-semibold {{ $refundStatus['classes'] }}">
                                    {{ $refundStatus['label'] }}
                                </span>
                                @if ($refund->status === 'pending')
                                    <div class="flex gap-1">
                                        <button type="button" data-action="refund-complete"
                                            data-id="{{ $order->id }}" data-refund="{{ $refund->id }}"
                                            class="rounded bg-brand-800 px-2 py-1 text-xs font-semibold text-white hover:bg-brand-900">
                                            Selesaikan
                                        </button>
                                        <button type="button" data-action="refund-reject"
                                            data-id="{{ $order->id }}" data-refund="{{ $refund->id }}"
                                            class="rounded border border-red-300 px-2 py-1 text-xs font-semibold text-red-700 hover:bg-red-50">
                                            Tolak
                                        </button>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- FOOTER AKSI --}}
    @if ($canServe || $canComplete || $canCancel)
        <div
            class="flex shrink-0 flex-col gap-2 border-t border-surface-border bg-white px-5 py-4 sm:flex-row sm:justify-end">
            @if ($canServe)
                <button type="button" data-action="serve-order" data-id="{{ $order->id }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-purple-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-purple-700">
                    Sudah Disajikan
                </button>
            @endif

            @if ($canComplete)
                <button type="button" data-action="complete-order" data-id="{{ $order->id }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                    {{ $isDineIn ? 'Selesaikan & Kosongkan Meja' : 'Selesaikan' }}
                </button>
            @endif

            @if ($canCancel)
                <button type="button" data-action="cancel-order" data-id="{{ $order->id }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-red-200 px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 9 6 6m0-6-6 6" />
                    </svg>
                    Batalkan
                </button>
            @endif
        </div>
    @endif
</div>
