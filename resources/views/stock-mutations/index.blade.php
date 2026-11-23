@extends('layouts.app')

@section('title', 'Mutasi Stok')

@section('content')
    <div class="min-w-0 space-y-5">

        {{-- HEADER --}}
        <header class="flex min-w-0 flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-ink-main sm:text-2xl">Mutasi Stok</h1>
                <p class="mt-1 text-sm text-ink-muted">Pantau perubahan stok barang dan riwayat pergerakannya.</p>
            </div>

            <div class="flex min-w-0 flex-col gap-2 sm:flex-row sm:items-center">
                <form method="GET" action="{{ route('stock-mutations.index') }}"
                    class="relative min-w-0 flex-1 sm:w-64 sm:flex-none">
                    @if (request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    @if (request('date'))
                        <input type="hidden" name="date" value="{{ request('date') }}">
                    @endif

                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-subtle"
                        viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="7" cy="7" r="4.5" />
                        <path d="m10.5 10.5 3.5 3.5" />
                    </svg>

                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari mutasi..."
                        aria-label="Cari mutasi stok"
                        class="h-11 w-full rounded-xl border border-surface-border bg-surface-card pl-10 pr-4 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-400 focus:ring-2 focus:ring-brand-100">
                </form>

                <a href="{{ route('stock-mutations.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </header>

        {{-- METRIC CARDS --}}
        <div class="grid shrink-0 grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <x-metric-card title="Stok Masuk Hari Ini" :value="$todayIn" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 19V5" />
                        <path d="m5 12 7-7 7 7" />
                        <path d="M5 21h14" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Stok Keluar Hari Ini" :value="$todayOut" color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 5v14" />
                        <path d="m19 12-7 7-7-7" />
                        <path d="M5 3h14" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Penyesuaian Hari Ini" :value="$todayAdjustment" color="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3v18" />
                        <path d="M3 12h18" />
                        <path d="M5 5h14v14H5z" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Total Mutasi" :value="$totalMutations" color="purple">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 7h13" />
                        <path d="m17 3 4 4-4 4" />
                        <path d="M16 17H3" />
                        <path d="m7 13-4 4 4 4" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>
        </div>

        {{-- TABLE PANEL --}}
        <section class="min-w-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">
            <div class="space-y-4 border-b border-surface-border p-4 sm:p-5">
                <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-ink-main sm:text-lg">Daftar Mutasi Stok</h2>
                        <p class="mt-1 text-sm text-ink-muted">Riwayat perubahan stok inventory.</p>
                    </div>
                </div>

                <div class="flex flex-col gap-3 xl:flex-row xl:items-center xl:justify-between">
                    {{-- FILTER TIPE --}}
                    <nav aria-label="Filter tipe mutasi" class="-mx-1 flex min-w-0 gap-1 overflow-x-auto px-1 pb-1">
                        @php
                            $mutationFilters = [
                                '' => 'Semua',
                                'initial' => 'Stok Awal',
                                'in' => 'Masuk',
                                'out' => 'Keluar',
                                'adjustment' => 'Penyesuaian',
                            ];
                        @endphp

                        @foreach ($mutationFilters as $type => $label)
                            <a href="{{ route('stock-mutations.index', array_filter(['type' => $type, 'q' => request('q'), 'date' => request('date')], fn($v) => $v !== null && $v !== '')) }}"
                                @if (request('type', '') === $type) aria-current="page" @endif
                                class="inline-flex min-h-9 shrink-0 items-center justify-center rounded-lg px-3 text-sm font-semibold transition
                                {{ request('type', '') === $type ? 'bg-brand-50 text-brand-800' : 'text-ink-muted hover:bg-surface-ivory hover:text-ink-main' }}">
                                {{ $label }}
                            </a>
                        @endforeach
                    </nav>

                    {{-- FILTER TANGGAL --}}
                    <form method="GET" action="{{ route('stock-mutations.index') }}" id="filter-form"
                        class="flex shrink-0 items-center gap-2">
                        @if (request('type'))
                            <input type="hidden" name="type" value="{{ request('type') }}">
                        @endif
                        @if (request('q'))
                            <input type="hidden" name="q" value="{{ request('q') }}">
                        @endif
                        <label for="date" class="shrink-0 text-sm font-medium text-ink-muted">Tanggal</label>
                        <div class="min-w-0">
                            <x-date-picker name="date" :value="request('date')" />
                        </div>
                    </form>
                </div>
            </div>

            @if ($mutations->count())
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[850px] border-collapse text-left text-sm">
                        <thead class="border-b border-surface-border bg-surface-ivory/70">
                            <tr class="text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                <th class="whitespace-nowrap px-5 py-3.5">Waktu</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Inventory</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Tipe</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Jumlah</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Stok Sebelum</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Stok Sesudah</th>
                                <th class="whitespace-nowrap px-4 py-3.5">Dibuat Oleh</th>
                                <th class="whitespace-nowrap px-5 py-3.5 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-surface-border">
                            @foreach ($mutations as $mutation)
                                @php
                                    $typeMeta = match ($mutation->type) {
                                        'initial' => [
                                            'label' => 'Stok Awal',
                                            'badge' => 'bg-blue-50 text-blue-700',
                                            'quantity' => 'text-blue-700',
                                        ],
                                        'in' => [
                                            'label' => 'Masuk',
                                            'badge' => 'bg-brand-50 text-brand-800',
                                            'quantity' => 'text-brand-800',
                                        ],
                                        'out' => [
                                            'label' => 'Keluar',
                                            'badge' => 'bg-red-50 text-red-700',
                                            'quantity' => 'text-red-700',
                                        ],
                                        'adjustment' => [
                                            'label' => 'Penyesuaian',
                                            'badge' => 'bg-amber-50 text-amber-700',
                                            'quantity' => 'text-amber-700',
                                        ],
                                        default => [
                                            'label' => ucfirst($mutation->type),
                                            'badge' => 'bg-surface-ivory text-ink-muted',
                                            'quantity' => 'text-ink-main',
                                        ],
                                    };
                                @endphp

                                <tr class="transition-colors hover:bg-surface-ivory/60">
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <p class="font-medium text-ink-main">{{ $mutation->created_at->format('d M Y') }}
                                        </p>
                                        <p class="mt-1 text-xs text-ink-muted">{{ $mutation->created_at->format('H:i') }}
                                        </p>
                                    </td>

                                    <td class="max-w-[220px] px-4 py-4">
                                        <p class="truncate font-semibold text-ink-main">
                                            {{ $mutation->inventoryItem?->name ?? '-' }}</p>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span
                                            class="inline-flex items-center rounded-lg px-2.5 py-1.5 text-xs font-semibold {{ $typeMeta['badge'] }}">
                                            {{ $typeMeta['label'] }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span
                                            class="inline-flex items-center gap-2 font-bold {{ $typeMeta['quantity'] }}">
                                            @if ($mutation->type === 'in')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M12 19V5m-5 5 5-5 5 5" />
                                                </svg>
                                            @elseif ($mutation->type === 'out')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M5 12h14" />
                                                </svg>
                                            @elseif ($mutation->type === 'adjustment')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M20 7v5h-5M4 17v-5h5" />
                                                    <path d="M5.6 9a7 7 0 0 1 11.6-2L20 12M4 12l2.8 5a7 7 0 0 0 11.6-2" />
                                                </svg>
                                            @elseif ($mutation->type === 'initial')
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round">
                                                    <path d="M12 3v13m-5-5 5 5 5-5" />
                                                    <path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2" />
                                                </svg>
                                            @endif
                                            {{ number_format($mutation->quantity) }}
                                            <span
                                                class="ml-1 text-xs text-ink-muted">{{ $mutation->inventoryItem?->unit?->name }}</span>
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span
                                            class="font-semibold text-ink-main">{{ number_format($mutation->stock_before) }}</span>
                                        <span
                                            class="ml-1 text-xs text-ink-muted">{{ $mutation->inventoryItem?->unit?->name }}</span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4">
                                        <span
                                            class="font-semibold text-ink-main">{{ number_format($mutation->stock_after) }}</span>
                                        <span
                                            class="ml-1 text-xs text-ink-muted">{{ $mutation->inventoryItem?->unit?->name }}</span>
                                    </td>

                                    <td class="max-w-[160px] truncate px-4 py-4 text-ink-muted">
                                        {{ $mutation->createdBy?->name ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <button type="button"
                                            onclick="openAsyncDrawer('{{ route('stock-mutations.show', $mutation->id) }}')"
                                            title="Lihat detail"
                                            aria-label="Lihat detail mutasi {{ $mutation->inventoryItem?->name ?? '' }}"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border bg-surface-card text-ink-muted transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-100">
                                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                stroke="currentColor" stroke-width="1.6">
                                                <circle cx="8" cy="8" r="3" />
                                                <path
                                                    d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-5 py-16 text-center sm:py-20">
                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-surface-ivory text-ink-subtle">
                        <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5v-9z" />
                            <path d="m3 7.5 9 4.5 9-4.5M12 12v9M7.5 5.25 16.5 9.75" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-ink-main">Belum Ada Mutasi Stok</h3>
                    <p class="mt-1 max-w-sm text-sm leading-relaxed text-ink-muted">
                        Belum ada data mutasi yang tersedia untuk filter yang dipilih.
                    </p>
                </div>
            @endif

            {{-- PAGINATION --}}
            <footer
                class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-ink-muted">
                    Menampilkan
                    <span
                        class="font-semibold text-ink-main">{{ $mutations->firstItem() ?? 0 }}–{{ $mutations->lastItem() ?? 0 }}</span>
                    dari total
                    <span class="font-semibold text-ink-main">{{ $mutations->total() }}</span>
                    mutasi stok
                </p>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                    <a href="{{ $mutations->previousPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $mutations->previousPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$mutations->previousPageUrl(),
                    ])>
                        Sebelumnya
                    </a>

                    @foreach ($mutations->getUrlRange(max(1, $mutations->currentPage() - 2), min($mutations->lastPage(), $mutations->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" @class([
                            'flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-semibold',
                            'border-brand-800 bg-brand-800 text-white' =>
                                $page === $mutations->currentPage(),
                            'border-surface-border text-ink-main hover:bg-surface-subtle' =>
                                $page !== $mutations->currentPage(),
                        ])>
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $mutations->nextPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $mutations->nextPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$mutations->nextPageUrl(),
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
        document.addEventListener('DOMContentLoaded', () => {
            const dateInput = document.getElementById('date');
            const filterForm = document.getElementById('filter-form');

            dateInput?.addEventListener('change', () => filterForm?.submit());
        });
    </script>
@endpush
