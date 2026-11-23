@extends('layouts.app')

@section('title', 'Daftar Void')

@section('content')
<div class="min-w-0 space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-ink-main">Daftar Void</h1>
            <p class="mt-1 text-sm text-ink-muted">
                Semua order yang dibatalkan, beserta alasan dan siapa yang membatalkan.
            </p>
        </div>

        <div>
            <a href="{{ route('order.voids.export', request()->query()) }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                </svg>
                Export Excel
            </a>
        </div>
    </div>

    {{-- PANEL --}}
    <section class="overflow-hidden rounded-xl border border-surface-border bg-surface-card shadow-subtle">

        {{-- HEADER + FILTER --}}
        <div class="border-b border-surface-border p-4 sm:p-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-bold text-ink-main">Daftar Void</h2>
                    <p class="mt-1 text-sm text-ink-muted">
                        Riwayat pembatalan order di toko ini.
                    </p>
                </div>

                <form method="GET" action="{{ route('order.voids.index') }}"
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

                    <input type="date" name="date" value="{{ request('date') }}"
                        class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">

                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-lg bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                        Filter
                    </button>

                    @if (request()->filled('q') || request()->filled('date'))
                        <a href="{{ route('order.voids.index') }}"
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-3 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        {{-- TABLE --}}
        @if ($voids->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] text-left text-sm">
                    <thead class="bg-surface-ivory/70 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                        <tr>
                            <th class="px-5 py-3.5">Waktu</th>
                            <th class="px-4 py-3.5">No. Pesanan</th>
                            <th class="px-4 py-3.5">Total Order</th>
                            <th class="px-4 py-3.5">Refunded</th>
                            <th class="px-4 py-3.5">Alasan</th>
                            <th class="px-4 py-3.5">Dibatalkan Oleh</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @foreach ($voids as $void)
                            <tr class="hover:bg-surface-ivory/50">
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="font-medium text-ink-main">{{ $void->created_at->format('d M Y') }}</p>
                                    <p class="mt-0.5 text-xs text-ink-muted">{{ $void->created_at->format('H:i') }}</p>
                                </td>
                                <td class="px-4 py-4">
                                    <p class="font-semibold text-ink-main">{{ $void->order?->order_number ?? '—' }}</p>
                                    <p class="mt-0.5 text-xs text-ink-muted">
                                        {{ $void->order?->created_at?->format('d M Y, H:i') ?? '' }}
                                    </p>
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-ink-main">
                                    Rp {{ number_format($void->order?->total ?? 0, 0, ',', '.') }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 font-semibold text-red-600">
                                    Rp {{ number_format($void->refunded_amount, 0, ',', '.') }}
                                </td>
                                <td class="max-w-[240px] px-4 py-4 text-ink-muted">
                                    <p class="truncate" title="{{ $void->reason }}">{{ $void->reason ?: '—' }}</p>
                                </td>
                                <td class="px-4 py-4 text-ink-muted">
                                    {{ $void->voidedBy?->name ?? '—' }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if ($void->order)
                                        <button type="button"
                                            onclick="openAsyncDrawer('{{ route('order.show', $void->order_id) }}')"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-surface-border px-3 py-2 text-xs font-semibold text-ink-main hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            Detail
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <footer class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-ink-muted">
                    Menampilkan
                    <span class="font-semibold text-ink-main">{{ $voids->firstItem() ?? 0 }}–{{ $voids->lastItem() ?? 0 }}</span>
                    dari total
                    <span class="font-semibold text-ink-main">{{ $voids->total() }}</span>
                    void
                </p>
                <nav class="flex flex-wrap items-center gap-1">
                    {{ $voids->links() }}
                </nav>
            </footer>
        @else
            <div class="flex flex-col items-center px-5 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-subtle">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 9 6 6m0-6-6 6" />
                    </svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-ink-main">Belum Ada Void</h3>
                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    Void akan muncul di sini setelah ada order yang dibatalkan.
                </p>
            </div>
        @endif
    </section>
</div>
@endsection
