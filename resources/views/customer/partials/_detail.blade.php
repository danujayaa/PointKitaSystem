@php
    use Carbon\Carbon;

    $name  = $customer->name ?? 'Pelanggan';
    $phone = $customer->phone ?? '-';
    $email = $customer->email ?? null;
    $points = (int) ($customer->points ?? 0);

    $words = collect(explode(' ', trim($name)))->filter()->take(2);
    $initials = $words->map(fn ($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: 'P';

    $totalBelanja = (float) ($customer->total_spent ?? 0);
    $totalTransactions = (int) ($customer->total_transactions ?? 0);

    $orders = $customer->orders ?? collect();

    $memberSince = $customer->created_at
        ? Carbon::parse($customer->created_at)->locale('id')->translatedFormat('d F Y')
        : '-';

    $statusMap = [
        'open'      => ['label' => 'Menunggu Bayar', 'classes' => 'bg-amber-50 text-amber-800'],
        'preparing' => ['label' => 'Disiapkan',      'classes' => 'bg-blue-50 text-blue-700'],
        'served'    => ['label' => 'Disajikan',      'classes' => 'bg-purple-50 text-purple-700'],
        'completed' => ['label' => 'Selesai',        'classes' => 'bg-brand-50 text-brand-800'],
        'cancelled' => ['label' => 'Dibatalkan',     'classes' => 'bg-red-50 text-red-700'],
    ];

    $formatDate = function ($date) {
        if (! $date) return '-';
        $d = Carbon::parse($date);
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();

        if ($d->isToday()) return 'Hari ini, ' . $d->format('H:i');
        if ($d->isYesterday()) return 'Kemarin, ' . $d->format('H:i');

        return $d->locale('id')->translatedFormat('d M Y, H:i');
    };
@endphp

<div class="flex h-full flex-col" data-drawer-size="md">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <h2 class="text-base font-bold text-ink-main">Detail Pelanggan</h2>
        <button type="button" onclick="closeAsyncDrawer()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <div class="min-h-0 flex-1 space-y-6 overflow-y-auto p-5">

        {{-- PROFIL --}}
        <section>
            <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-pink-50 text-lg font-bold text-pink-700">
                    {{ $initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="truncate text-lg font-bold text-ink-main">{{ $name }}</h3>
                    <p class="mt-1 text-sm text-ink-muted">{{ $phone }}</p>
                    @if ($email)
                        <p class="mt-1 break-all text-xs text-ink-subtle">{{ $email }}</p>
                    @endif
                </div>
            </div>
            <p class="mt-3 text-xs text-ink-muted">Member sejak {{ $memberSince }}</p>
        </section>

        {{-- STATISTIK --}}
        <section class="grid grid-cols-2 gap-3">
            <div class="min-w-0 rounded-xl border border-surface-border bg-surface-ivory p-3 sm:p-4">
                <p class="text-xs text-ink-muted">Total belanja</p>
                <p class="mt-2 break-words text-lg font-bold text-ink-main">
                    Rp {{ number_format($totalBelanja, 0, ',', '.') }}
                </p>
            </div>
            <div class="min-w-0 rounded-xl border border-surface-border bg-surface-ivory p-3 sm:p-4">
                <p class="text-xs text-ink-muted">Total transaksi</p>
                <p class="mt-2 text-lg font-bold text-ink-main">
                    {{ number_format($totalTransactions, 0, ',', '.') }}
                </p>
            </div>
        </section>

        {{-- POIN --}}
        <section class="flex items-center justify-between gap-3 rounded-xl border border-brand-100 bg-brand-50 p-4">
            <div>
                <p class="text-sm font-semibold text-brand-800">Poin Member</p>
                <p class="mt-1 text-xs text-brand-800/80">Poin yang dimiliki pelanggan</p>
            </div>
            <div class="shrink-0 text-right">
                <p class="text-xl font-bold text-brand-800">{{ number_format($points, 0, ',', '.') }}</p>
                <p class="text-xs text-brand-800">poin</p>
            </div>
        </section>

        {{-- TRANSAKSI TERBARU --}}
        <section>
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-bold text-ink-main">Transaksi Terbaru</h4>
                    <p class="mt-1 text-xs text-ink-muted">Riwayat pembelian pelanggan</p>
                </div>
                <span class="shrink-0 text-xs text-ink-muted">
                    {{ min($orders->count(), 3) }} dari {{ number_format($totalTransactions, 0, ',', '.') }}
                </span>
            </div>

            <div class="mt-3 space-y-3">
                @forelse ($orders->take(3) as $order)
                    @php
                        $status = $statusMap[$order->order_status] ?? ['label' => $order->order_status, 'classes' => 'bg-surface-ivory text-ink-muted'];
                    @endphp
                    <article class="rounded-xl border border-surface-border bg-surface-card p-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-ink-main">
                                    {{ $order->order_number ?? $order->invoice_number ?? 'Transaksi #' . $order->id }}
                                </p>
                                <p class="mt-1 text-xs text-ink-muted">{{ $formatDate($order->created_at) }}</p>
                            </div>
                            <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-medium {{ $status['classes'] }}">
                                {{ $status['label'] }}
                            </span>
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-3 border-t border-surface-border pt-3">
                            <span class="text-xs text-ink-muted">Total transaksi</span>
                            <span class="text-sm font-bold text-ink-main">
                                Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </article>
                @empty
                    <div class="rounded-xl border border-dashed border-surface-border px-4 py-8 text-center">
                        <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-surface-ivory text-ink-muted">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                                <rect x="3" y="4" width="18" height="17" rx="2" />
                                <path d="M16 2v4M8 2v4M3 10h18" />
                            </svg>
                        </div>
                        <p class="mt-3 text-sm font-medium text-ink-main">Belum ada transaksi</p>
                        <p class="mt-1 text-xs text-ink-muted">Riwayat transaksi pelanggan akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            @if ($totalTransactions > 0)
                <a href="{{ route('order.index', ['customer_id' => $customer->id]) }}"
                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-surface-border px-4 py-3 text-sm font-semibold text-ink-main transition hover:bg-surface-ivory">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                    Lihat Semua Transaksi
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            @endif
        </section>
    </div>
</div>