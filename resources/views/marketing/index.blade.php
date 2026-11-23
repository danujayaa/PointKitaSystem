@extends('layouts.app')

@section('title', 'Promosi & Diskon')

@section('content')
<div class="min-w-0 space-y-6">

    {{-- HEADER --}}
    <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-medium text-ink-muted">Marketing</p>
            <h1 class="mt-1 text-2xl font-bold tracking-tight text-ink-main">Promosi & Diskon</h1>
            <p class="mt-1 text-sm text-ink-muted">Kelola promo, kupon, dan diskon untuk pelanggan.</p>
        </div>

        @if ($canManage)
            <button type="button"
                onclick="openAsyncModal('{{ route('promotion.create') }}')"
                class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Promo
            </button>
        @endif
    </header>

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
        <x-metric-card title="Total Promo" :value="$stats['total']" color="blue">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6M12 2v10M8 8l4 4 4-4" />
                </svg>
            </x-slot:icon>
        </x-metric-card>

        <x-metric-card title="Promo Aktif" :value="$stats['active']" color="green">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m5 12 4 4L19 6" />
                </svg>
            </x-slot:icon>
        </x-metric-card>

        <x-metric-card title="Dijadwalkan" :value="$stats['scheduled']" color="amber">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                </svg>
            </x-slot:icon>
        </x-metric-card>

        <x-metric-card title="Kedaluwarsa" :value="$stats['expired']" color="red">
            <x-slot:icon>
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m9 9 6 6m0-6-6 6" />
                </svg>
            </x-slot:icon>
        </x-metric-card>
    </div>

    {{-- TABEL --}}
    <section class="overflow-hidden rounded-xl border border-surface-border bg-surface-card shadow-subtle">
        <div class="border-b border-surface-border p-4 sm:p-5">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h2 class="text-base font-bold text-ink-main">Daftar Promo</h2>
                    <p class="mt-1 text-sm text-ink-muted">Semua promo yang terdaftar di toko ini.</p>
                </div>

                <form method="GET" action="{{ route('promotion.index') }}"
                    class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <input type="search" name="q" value="{{ request('q') }}"
                        placeholder="Cari nama / kode..."
                        class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm sm:w-56">

                    <select name="type" class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">
                        <option value="">Semua tipe</option>
                        <option value="percentage" @selected(request('type') === 'percentage')>Persentase</option>
                        <option value="fixed_amount" @selected(request('type') === 'fixed_amount')>Potongan Tetap</option>
                        <option value="bundle" @selected(request('type') === 'bundle')>Bundle</option>
                    </select>

                    <select name="is_active" class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">
                        <option value="">Semua status</option>
                        <option value="1" @selected(request('is_active') === '1')>Aktif</option>
                        <option value="0" @selected(request('is_active') === '0')>Nonaktif</option>
                    </select>

                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-lg bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                        Filter
                    </button>

                    @if (request()->filled('q') || request()->filled('type') || request()->filled('is_active'))
                        <a href="{{ route('promotion.index') }}"
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-3 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                            Reset
                        </a>
                    @endif
                </form>
            </div>
        </div>

        @if ($promotions->count())
            <div class="overflow-x-auto">
                <table class="w-full min-w-[900px] text-left text-sm">
                    <thead class="bg-surface-ivory/70 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                        <tr>
                            <th class="px-5 py-3.5">Promo</th>
                            <th class="px-4 py-3.5">Tipe</th>
                            <th class="px-4 py-3.5">Nilai</th>
                            <th class="px-4 py-3.5">Min. Belanja</th>
                            <th class="px-4 py-3.5">Periode</th>
                            <th class="px-4 py-3.5">Penggunaan</th>
                            <th class="px-4 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @foreach ($promotions as $promo)
                            @php
                                $now = now();
                                $isExpired = $promo->end_date && $now->gt($promo->end_date);
                                $isScheduled = $promo->start_date && $now->lt($promo->start_date);
                                $isCurrentlyActive = $promo->is_active && ! $isExpired && ! $isScheduled
                                    && ($promo->usage_limit === null || $promo->usage_count < $promo->usage_limit);

                                $typeLabel = match ($promo->type) {
                                    'percentage'   => 'Persentase',
                                    'fixed_amount' => 'Potongan Tetap',
                                    'bundle'       => 'Bundle',
                                    default        => ucfirst($promo->type),
                                };

                                $valueLabel = match ($promo->type) {
                                    'percentage'   => rtrim(rtrim(number_format($promo->value, 2, ',', '.'), '0'), ',') . '%',
                                    'fixed_amount' => 'Rp ' . number_format($promo->value, 0, ',', '.'),
                                    default        => number_format($promo->value, 0, ',', '.'),
                                };
                            @endphp

                            <tr class="hover:bg-surface-ivory/50">
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-ink-main">{{ $promo->name }}</p>
                                    @if ($promo->code)
                                        <p class="mt-0.5 inline-flex items-center gap-1 rounded bg-brand-50 px-2 py-0.5 text-[11px] font-semibold text-brand-800">
                                            Kode: {{ $promo->code }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-4 py-4 text-ink-muted">{{ $typeLabel }}</td>
                                <td class="whitespace-nowrap px-4 py-4 font-semibold text-ink-main">{{ $valueLabel }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-ink-muted">
                                    {{ $promo->min_purchase > 0 ? 'Rp ' . number_format($promo->min_purchase, 0, ',', '.') : '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-ink-muted">
                                    @if ($promo->start_date || $promo->end_date)
                                        <p class="text-xs">{{ $promo->start_date?->format('d M Y H:i') ?? '—' }}</p>
                                        <p class="text-xs">s/d {{ $promo->end_date?->format('d M Y H:i') ?? '—' }}</p>
                                    @else
                                        Selamanya
                                    @endif
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-ink-muted">
                                    {{ $promo->usage_count }}
                                    @if ($promo->usage_limit)
                                        / {{ $promo->usage_limit }}
                                    @endif
                                </td>
                                <td class="px-4 py-4">
                                    @if ($isCurrentlyActive)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-800 ring-1 ring-inset ring-brand-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>Aktif
                                        </span>
                                    @elseif ($isScheduled)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">
                                            Dijadwalkan
                                        </span>
                                    @elseif ($isExpired)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-subtle px-2.5 py-1 text-xs font-semibold text-ink-muted ring-1 ring-inset ring-surface-border">
                                            Kedaluwarsa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-surface-subtle px-2.5 py-1 text-xs font-semibold text-ink-muted ring-1 ring-inset ring-surface-border">
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-1.5">
                                        @if ($canManage)
                                            <button type="button"
                                                onclick="openAsyncModal('{{ route('promotion.edit', $promo->id) }}')"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border bg-white text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                                                title="Edit promo">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8">
                                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                                </svg>
                                            </button>

                                            <form method="POST"
                                                action="{{ route('promotion.destroy', $promo->id) }}"
                                                data-confirm="Nonaktifkan promo {{ $promo->name }}?">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 bg-white text-red-600 transition hover:border-red-200 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500/20"
                                                    title="Nonaktifkan promo">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <footer class="border-t border-surface-border px-5 py-4">
                {{ $promotions->links() }}
            </footer>
        @else
            <div class="flex flex-col items-center px-5 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-subtle">
                    <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                        <path d="M20 12v6a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2v-6M12 2v10M8 8l4 4 4-4" />
                    </svg>
                </div>
                <h3 class="mt-4 text-base font-bold text-ink-main">Belum Ada Promo</h3>
                <p class="mt-1 max-w-sm text-sm text-ink-muted">
                    Tambahkan promo pertama Anda untuk mulai memberikan diskon.
                </p>
            </div>
        @endif
    </section>
</div>

@endsection
