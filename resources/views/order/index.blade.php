@extends('layouts.app')

@section('title', 'Pesanan')

@section('content')
    <div class="min-w-0 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink-main">Pesanan</h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Kelola dan pantau transaksi pesanan toko Anda.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <form method="GET" action="{{ route('order.index') }}"
                    class="flex min-w-0 items-center gap-2 rounded-lg border border-surface-border bg-surface-card px-3 py-2 sm:w-72">
                    @if (request('status'))
                        <input type="hidden" name="status" value="{{ request('status') }}">
                    @endif
                    @if (request('date'))
                        <input type="hidden" name="date" value="{{ request('date') }}">
                    @endif
                    @if (request('payment_status'))
                        <input type="hidden" name="payment_status" value="{{ request('payment_status') }}">
                    @endif
                    @if (request('customer_id'))
                        <input type="hidden" name="customer_id" value="{{ request('customer_id') }}">
                    @endif
                    @if (request('user_id'))
                        <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                    @endif

                    <svg class="h-4 w-4 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>

                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari no. pesanan..."
                        class="w-full min-w-0 border-0 bg-transparent p-0 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:ring-0">

                    <button type="submit" class="shrink-0 text-xs font-semibold text-brand-800">
                        Cari
                    </button>
                </form>

                <a href="{{ route('order.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        {{-- METRIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
            <x-metric-card title="Selesai Hari Ini" :value="$todayCompleted" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Sedang Diproses" :value="$todayProcess" color="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Total Pesanan" :value="$totalOrder" color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M7 3h10l4 4v14H3V3h4z" />
                        <path d="M7 3v5h10V3" />
                        <path d="M7 13h10M7 17h6" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Pendapatan Hari Ini" :value="$incomeToday ?? 0" value-id="incomeToday" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="6" width="18" height="13" rx="2" />
                        <path d="M3 10h18" />
                        <path d="M7 15h3" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>
        </div>

        {{-- DAFTAR PESANAN --}}
        <section class="overflow-hidden rounded-xl border border-surface-border bg-surface-card shadow-subtle">
            <div class="border-b border-surface-border px-4 py-5 sm:px-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-ink-main">Daftar Pesanan</h2>
                        <p class="mt-1 text-sm text-ink-muted">Lihat detail dan status setiap transaksi.</p>
                    </div>

                    <form method="GET" action="{{ route('order.index') }}" id="filter-form"
                        class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <input type="hidden" name="q" value="{{ request('q') }}">

                        @if (request('customer_id'))
                            <input type="hidden" name="customer_id" value="{{ request('customer_id') }}">
                        @endif
                        @if (request('user_id'))
                            <input type="hidden" name="user_id" value="{{ request('user_id') }}">
                        @endif

                        <div class="min-w-0">
                            <x-date-picker name="date" :value="request('date')" />
                        </div>

                        <select name="status"
                            class="rounded-lg border border-surface-border bg-surface-card px-3 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                            <option value="" @selected(!request('status'))>Semua status</option>
                            <option value="open" @selected(request('status') === 'open')>Menunggu Bayar</option>
                            <option value="preparing" @selected(request('status') === 'preparing')>Disiapkan</option>
                            <option value="served" @selected(request('status') === 'served')>Disajikan</option>
                            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                            <option value="cancelled" @selected(request('status') === 'cancelled')>Dibatalkan</option>
                        </select>

                        <select name="payment_status"
                            class="rounded-lg border border-surface-border bg-surface-card px-3 py-2.5 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                            <option value="" @selected(!request('payment_status'))>Semua pembayaran</option>
                            <option value="unpaid" @selected(request('payment_status') === 'unpaid')>Belum bayar</option>
                            <option value="paid" @selected(request('payment_status') === 'paid')>Lunas</option>
                            <option value="refunded" @selected(request('payment_status') === 'refunded')>Dikembalikan</option>
                        </select>

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-900">
                            Terapkan
                        </button>
                    </form>
                </div>
            </div>

            <div class="overflow-x-auto">
                @if ($selectedCustomer)
                    <div
                        class="m-4 flex flex-col gap-3 rounded-xl border border-brand-100 bg-brand-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-start gap-3">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-brand-800">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <circle cx="12" cy="8" r="4" />
                                    <path d="M4 21a8 8 0 0 1 16 0" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-brand-800">Filter pelanggan aktif</p>
                                <p class="mt-1 truncate text-sm text-brand-800">
                                    {{ $selectedCustomer->name }} <span class="mx-1">·</span>
                                    {{ $selectedCustomer->phone }}
                                </p>
                                <p class="mt-1 text-xs text-brand-800/80">Menampilkan transaksi pelanggan ini saja.</p>
                            </div>
                        </div>
                        <a href="{{ route('order.index', request()->except('customer_id', 'page')) }}"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-brand-200 bg-white px-3 py-2 text-sm font-semibold text-brand-800 transition hover:bg-brand-50">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path d="m18 6-12 12M6 6l12 12" />
                            </svg>
                            Hapus filter
                        </a>
                    </div>
                @endif

                @if (!empty($selectedUser))
                    <div
                        class="m-4 flex flex-col gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-start gap-3">
                            <div
                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-blue-700">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8" aria-hidden="true">
                                    <circle cx="9" cy="7" r="3" />
                                    <path d="M3 21v-2a6 6 0 0 1 12 0v2" />
                                    <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                    <path d="M21 21v-2a4 4 0 0 0-3-3.87" />
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-blue-800">Filter karyawan aktif</p>
                                <p class="mt-1 truncate text-sm text-blue-800">
                                    {{ $selectedUser->name }}
                                    @if ($selectedUser->email)
                                        <span class="mx-1">·</span>{{ $selectedUser->email }}
                                    @endif
                                </p>
                                <p class="mt-1 text-xs text-blue-800/80">Menampilkan transaksi karyawan ini saja.</p>
                            </div>
                        </div>
                        <a href="{{ route('order.index', request()->except('user_id', 'page')) }}"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm font-semibold text-blue-800 transition hover:bg-blue-50">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.8" aria-hidden="true">
                                <path d="m18 6-12 12M6 6l12 12" />
                            </svg>
                            Hapus filter
                        </a>
                    </div>
                @endif

                <table class="w-full min-w-[850px] text-left text-sm">
                    <thead class="bg-surface-ivory text-xs font-semibold uppercase tracking-wide text-ink-muted">
                        <tr>
                            <th class="px-5 py-3.5">No. Pesanan</th>
                            <th class="px-5 py-3.5">Item</th>
                            <th class="px-5 py-3.5">Metode Bayar</th>
                            <th class="px-5 py-3.5">Total</th>
                            <th class="px-5 py-3.5">Status Order</th>
                            <th class="px-5 py-3.5">Status Bayar</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-surface-border">
                        @forelse ($orders as $order)
                            @php
                                $items = $order->items;
                                $preview = $items
                                    ->take(2)
                                    ->map(fn($i) => $i->product_name . ' × ' . $i->quantity)
                                    ->implode(', ');
                                $more = $items->count() > 2 ? ' +' . ($items->count() - 2) . ' lainnya' : '';
                            @endphp

                            <tr data-id="{{ $order->id }}" class="transition hover:bg-surface-ivory/70">
                                <td class="px-5 py-4">
                                    <div class="font-semibold text-ink-main">{{ $order->order_number }}</div>
                                    <div class="mt-1 text-xs text-ink-subtle">
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                        · {{ $order->user->name ?? '-' }}
                                    </div>
                                </td>

                                <td class="max-w-xs px-5 py-4">
                                    <p class="truncate text-ink-main">
                                        {{ $preview ?: 'Tidak ada item' }}{{ $more }}</p>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="js-method-badge"
                                        data-method="{{ strtolower($order->storePaymentMethod?->paymentMethod?->code ?? '') }}">
                                        {{ $order->storePaymentMethod?->paymentMethod?->name ?? '-' }}
                                    </span>
                                </td>

                                <td class="whitespace-nowrap px-5 py-4 font-semibold text-ink-main">
                                    Rp {{ number_format($order->total, 0, ',', '.') }}
                                </td>

                                <td class="px-5 py-4">
                                    <span class="js-status-badge" data-status="{{ $order->order_status }}">
                                        {{ $order->order_status }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <span class="js-payment-badge" data-payment="{{ $order->payment_status }}">
                                        {{ $order->payment_status }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-start gap-2">
                                        <button type="button"
                                            onclick="openAsyncDrawer('{{ route('order.show', $order->id) }}')"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-surface-border px-3 py-2 text-xs font-semibold text-ink-main transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            Detail
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div
                                        class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface-ivory text-ink-subtle">
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                                            <path d="M7 3h10l4 4v14H3V3h4z" />
                                            <path d="M7 3v5h10V3M7 13h10M7 17h6" />
                                        </svg>
                                    </div>
                                    <p class="mt-3 font-semibold text-ink-main">Belum Ada Pesanan</p>
                                    <p class="mt-1 text-sm text-ink-muted">
                                        Pesanan akan muncul di sini setelah transaksi dibuat.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            <footer
                class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-ink-muted">
                    Menampilkan
                    <span
                        class="font-semibold text-ink-main">{{ $orders->firstItem() ?? 0 }}–{{ $orders->lastItem() ?? 0 }}</span>
                    dari total
                    <span class="font-semibold text-ink-main">{{ $orders->total() }}</span>
                    pesanan
                </p>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                    <a href="{{ $orders->previousPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $orders->previousPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$orders->previousPageUrl(),
                    ])>
                        Sebelumnya
                    </a>

                    @foreach ($orders->getUrlRange(max(1, $orders->currentPage() - 2), min($orders->lastPage(), $orders->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" @class([
                            'flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-semibold',
                            'border-brand-800 bg-brand-800 text-white' =>
                                $page === $orders->currentPage(),
                            'border-surface-border text-ink-main hover:bg-surface-subtle' =>
                                $page !== $orders->currentPage(),
                        ])>
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $orders->nextPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $orders->nextPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$orders->nextPageUrl(),
                    ])>
                        Berikutnya
                    </a>
                </nav>
            </footer>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            window.ACTIONS = window.ACTIONS || {};

            const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

            const totalEl = document.getElementById('incomeToday');
            if (totalEl && typeof formatCompactRupiah === 'function') {
                totalEl.textContent = formatCompactRupiah(Number(@json($incomeToday ?? 0)));
            }

            function submitForm(url, method, extra = {}) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;

                const fields = {
                    _token: CSRF,
                    _method: method,
                    ...extra
                };
                Object.entries(fields).forEach(([k, v]) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = k;
                    input.value = v;
                    form.appendChild(input);
                });

                document.body.appendChild(form);
                form.submit();
            }

            /* ============ AKSI DI DRAWER ============ */

            window.ACTIONS['serve-order'] = (btn, id) => {
                window.confirmSubmit({
                        dataset: {
                            confirm: 'Tandai pesanan sudah disajikan ke pelanggan?'
                        }
                    })
                    .then((ok) => {
                        if (ok) submitForm(`/order/${id}/serve`, 'PATCH');
                    });
            };

            window.ACTIONS['complete-order'] = (btn, id) => {
                window.confirmSubmit({
                        dataset: {
                            confirm: 'Selesaikan pesanan ini?'
                        }
                    })
                    .then((ok) => {
                        if (ok) submitForm(`/order/${id}/complete`, 'PATCH');
                    });
            };

            window.ACTIONS['cancel-order'] = (btn, id) => {
                window.closeAsyncDrawer();
                setTimeout(() => window.openAsyncModal(`/order/${id}/cancel-form`), 320);
            };

            window.ACTIONS['verify-payment'] = (btn, id) => {
                window.closeAsyncDrawer();
                setTimeout(() => window.openAsyncModal(`/order/${id}/verify-form`), 320);
            };

            window.ACTIONS['refund-complete'] = (btn, id) => {
                const refundId = btn.dataset.refund;
                window.confirmSubmit({
                        dataset: {
                            confirm: 'Apakah uang sudah dikembalikan ke pelanggan?'
                        }
                    })
                    .then((ok) => {
                        if (ok) submitForm(`/order/${id}/refund/complete`, 'POST', {
                            refund_id: refundId
                        });
                    });
            };

            window.ACTIONS['refund-reject'] = (btn, id) => {
                const refundId = btn.dataset.refund;
                const reason = prompt('Alasan penolakan refund:');
                if (!reason || !reason.trim()) return;
                submitForm(`/order/${id}/refund/reject`, 'POST', {
                    refund_id: refundId,
                    reason: reason.trim(),
                });
            };

            /* ============ BADGE DI TABEL ============ */

            function statusBadge(status) {
                const map = {
                    open: {
                        label: 'Menunggu Bayar',
                        classes: 'bg-amber-50 text-amber-800 ring-amber-200'
                    },
                    preparing: {
                        label: 'Disiapkan',
                        classes: 'bg-blue-50 text-blue-700 ring-blue-200'
                    },
                    served: {
                        label: 'Disajikan',
                        classes: 'bg-purple-50 text-purple-700 ring-purple-200'
                    },
                    completed: {
                        label: 'Selesai',
                        classes: 'bg-brand-50 text-brand-800 ring-brand-200'
                    },
                    cancelled: {
                        label: 'Dibatalkan',
                        classes: 'bg-red-50 text-red-700 ring-red-200'
                    },
                };
                const m = map[status] ?? {
                    label: status || '-',
                    classes: 'bg-surface-subtle text-ink-muted ring-surface-border'
                };
                return `<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ${m.classes}">
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>${m.label}</span>`;
            }

            function paymentBadge(status) {
                const map = {
                    unpaid: {
                        label: 'Belum Bayar',
                        classes: 'bg-amber-50 text-amber-800 ring-amber-200'
                    },
                    paid: {
                        label: 'Lunas',
                        classes: 'bg-brand-50 text-brand-800 ring-brand-200'
                    },
                    refunded: {
                        label: 'Dikembalikan',
                        classes: 'bg-red-50 text-red-700 ring-red-200'
                    },
                };
                const m = map[status] ?? {
                    label: status || '-',
                    classes: 'bg-surface-subtle text-ink-muted ring-surface-border'
                };
                return `<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ${m.classes}">
            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>${m.label}</span>`;
            }

            function methodBadge(method) {
                const map = {
                    cash: {
                        label: 'Tunai',
                        classes: 'bg-brand-50 text-brand-800 ring-brand-200'
                    },
                    tunai: {
                        label: 'Tunai',
                        classes: 'bg-brand-50 text-brand-800 ring-brand-200'
                    },
                    qris: {
                        label: 'QRIS',
                        classes: 'bg-blue-50 text-blue-700 ring-blue-200'
                    },
                    transfer: {
                        label: 'Transfer',
                        classes: 'bg-amber-50 text-amber-800 ring-amber-200'
                    },
                };
                const key = String(method ?? '').toLowerCase();
                const m = map[key] ?? {
                    label: method || '-',
                    classes: 'bg-surface-subtle text-ink-muted ring-surface-border'
                };
                return `<span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset ${m.classes}">${m.label}</span>`;
            }

            document.addEventListener('DOMContentLoaded', () => {
                document.querySelectorAll('.js-status-badge').forEach((el) => {
                    el.innerHTML = statusBadge(el.dataset.status);
                });
                document.querySelectorAll('.js-payment-badge').forEach((el) => {
                    el.innerHTML = paymentBadge(el.dataset.payment);
                });
                document.querySelectorAll('.js-method-badge').forEach((el) => {
                    el.innerHTML = methodBadge(el.dataset.method);
                });

                const dateInput = document.getElementById('date');
                const filterForm = document.getElementById('filter-form');

                dateInput?.addEventListener('change', () => filterForm?.submit());
                filterForm?.querySelector('[name="status"]')?.addEventListener('change', () => filterForm
                    .submit());
                filterForm?.querySelector('[name="payment_status"]')?.addEventListener('change', () =>
                    filterForm.submit());
            });
        })();
    </script>
@endpush
