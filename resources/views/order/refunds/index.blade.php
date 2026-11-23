@extends('layouts.app')

@section('title', 'Daftar Refund')

@section('content')
    <div class="min-w-0 space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-ink-main">Daftar Refund</h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Semua refund dari order yang dibatalkan. Selesaikan atau tolak refund yang masih pending.
                </p>
            </div>
            <div>
                <a href="{{ route('order.refunds.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        {{-- STATISTIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
            <x-metric-card title="Pending" :value="$summary['pending']" color="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Selesai" :value="$summary['completed']" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Gagal" :value="$summary['failed']" color="red">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 9 6 6m0-6-6 6" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Total Pending" :value="'Rp ' . number_format($summary['total_pending_amount'], 0, ',', '.')" color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>
        </div>

        {{-- PANEL --}}
        <section class="overflow-hidden rounded-xl border border-surface-border bg-surface-card shadow-subtle">

            {{-- HEADER + FILTER --}}
            <div class="border-b border-surface-border p-4 sm:p-5">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-ink-main">Daftar Refund</h2>
                        <p class="mt-1 text-sm text-ink-muted">Kelola refund dari order yang dibatalkan.</p>
                    </div>

                    <form method="GET" action="{{ route('order.refunds.index') }}"
                        class="flex flex-col gap-2 sm:flex-row sm:items-center">
                        <div class="relative min-w-0">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-subtle"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m20 20-4-4" />
                            </svg>
                            <input type="search" name="q" value="{{ request('q') }}"
                                placeholder="Cari no. pesanan..."
                                class="h-10 w-full rounded-lg border border-surface-border bg-white pl-9 pr-3 text-sm sm:w-56">
                        </div>

                        <select name="status" class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">
                            <option value="">Semua status</option>
                            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                            <option value="completed" @selected(request('status') === 'completed')>Selesai</option>
                            <option value="failed" @selected(request('status') === 'failed')>Gagal</option>
                        </select>

                        <input type="date" name="date" value="{{ request('date') }}"
                            class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">

                        <button type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-lg bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                            Filter
                        </button>

                        @if (request()->filled('q') || request()->filled('status') || request()->filled('date'))
                            <a href="{{ route('order.refunds.index') }}"
                                class="inline-flex h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-3 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            {{-- TABLE --}}
            @if ($refunds->count())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-left text-sm">
                        <thead class="bg-surface-ivory/70 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                            <tr>
                                <th class="px-5 py-3.5">Waktu</th>
                                <th class="px-4 py-3.5">No. Pesanan</th>
                                <th class="px-4 py-3.5">Item</th>
                                <th class="px-4 py-3.5">Jumlah</th>
                                <th class="px-4 py-3.5">Metode</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @foreach ($refunds as $refund)
                                @php
                                    $statusMap = [
                                        'pending' => [
                                            'label' => 'Pending',
                                            'classes' => 'bg-amber-50 text-amber-800 ring-amber-200',
                                        ],
                                        'completed' => [
                                            'label' => 'Selesai',
                                            'classes' => 'bg-brand-50 text-brand-800 ring-brand-200',
                                        ],
                                        'failed' => [
                                            'label' => 'Gagal',
                                            'classes' => 'bg-red-50 text-red-700 ring-red-200',
                                        ],
                                    ];
                                    $st = $statusMap[$refund->status] ?? [
                                        'label' => $refund->status,
                                        'classes' => 'bg-surface-subtle text-ink-muted ring-surface-border',
                                    ];
                                @endphp

                                <tr class="hover:bg-surface-ivory/50">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="font-medium text-ink-main">{{ $refund->created_at->format('d M Y') }}</p>
                                        <p class="mt-0.5 text-xs text-ink-muted">{{ $refund->created_at->format('H:i') }}
                                        </p>
                                    </td>
                                    <td class="px-4 py-4">
                                        <p class="font-semibold text-ink-main">{{ $refund->order?->order_number ?? '—' }}
                                        </p>
                                    </td>
                                    <td class="max-w-[200px] px-4 py-4">
                                        <p class="truncate text-ink-main">{{ $refund->orderItem?->product_name ?? '—' }}</p>
                                        @if ($refund->orderItem)
                                            <p class="mt-0.5 text-xs text-ink-muted">
                                                {{ $refund->orderItem->quantity }} × Rp
                                                {{ number_format($refund->orderItem->subtotal / max(1, $refund->orderItem->quantity), 0, ',', '.') }}
                                            </p>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold text-ink-main">
                                        Rp {{ number_format($refund->amount, 0, ',', '.') }}
                                    </td>
                                    <td class="px-4 py-4 text-ink-muted">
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
                                    </td>
                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $st['classes'] }}">
                                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                                            {{ $st['label'] }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if ($refund->order)
                                                <button type="button"
                                                    onclick="openAsyncDrawer('{{ route('order.show', $refund->order_id) }}')"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-brand-50 hover:text-brand-800"
                                                    title="Detail pesanan">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                                        <circle cx="12" cy="12" r="3" />
                                                    </svg>
                                                </button>
                                            @endif

                                            @if ($refund->status === 'pending')
                                                <button type="button" data-action="refund-complete"
                                                    data-id="{{ $refund->order_id }}" data-refund="{{ $refund->id }}"
                                                    class="rounded-lg bg-brand-800 px-2.5 py-1.5 text-xs font-semibold text-white hover:bg-brand-900">
                                                    Selesaikan
                                                </button>
                                                <button type="button" data-action="refund-reject"
                                                    data-id="{{ $refund->order_id }}" data-refund="{{ $refund->id }}"
                                                    class="rounded-lg border border-red-200 px-2.5 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">
                                                    Tolak
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <footer
                    class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <p class="text-sm text-ink-muted">
                        Menampilkan
                        <span
                            class="font-semibold text-ink-main">{{ $refunds->firstItem() ?? 0 }}–{{ $refunds->lastItem() ?? 0 }}</span>
                        dari total
                        <span class="font-semibold text-ink-main">{{ $refunds->total() }}</span>
                        refund
                    </p>
                    <nav class="flex flex-wrap items-center gap-1">
                        {{ $refunds->links() }}
                    </nav>
                </footer>
            @else
                <div class="flex flex-col items-center px-5 py-16 text-center">
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-subtle">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.6">
                            <path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-ink-main">Belum Ada Refund</h3>
                    <p class="mt-1 max-w-sm text-sm text-ink-muted">
                        Refund akan muncul di sini setelah ada order yang dibatalkan dengan pembayaran terverifikasi.
                    </p>
                </div>
            @endif
        </section>
    </div>

    @include('components.async-modal')
    @include('components.async-drawer')
@endsection

@push('scripts')
    <script>
        (function() {
            window.ACTIONS = window.ACTIONS || {};

            const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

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
        })();
    </script>
@endpush
