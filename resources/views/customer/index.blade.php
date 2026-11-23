@extends('layouts.app')

@section('title', 'Pelanggan')

@section('content')
    <div class="min-w-0 space-y-6">

        {{-- HEADER --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-ink-main sm:text-2xl">
                    Pelanggan
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Kelola data pelanggan dan program loyalitas bisnis Anda.
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <form method="GET" action="{{ url()->current() }}" class="relative min-w-0 sm:w-64">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-subtle"
                        viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="7" cy="7" r="4.5" />
                        <path d="m10.5 10.5 3.5 3.5" />
                    </svg>

                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari pelanggan..."
                        class="h-10 w-full rounded-xl border border-surface-border bg-surface-card pl-9 pr-3 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-400 focus:ring-2 focus:ring-brand-100">
                </form>

                <button type="button" onclick="exportCustomers()"
                    class="inline-flex h-10 items-center justify-center gap-2 rounded-xl border border-surface-border bg-surface-card px-4 text-sm font-semibold text-ink-main transition hover:bg-surface-ivory">
                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M3 12h10M8 3v7M5 7l3 3 3-3" />
                    </svg>
                    Export
                </button>
            </div>
        </header>

        {{-- METRICS --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">

            <x-metric-card title="Total Pelanggan" :value="$totalCustomer" color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="10" cy="7" r="4" />
                        <path d="M20 21v-2a4 4 0 0 0-3-3.87" />
                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Member Aktif" :value="$activeCustomer" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                        <path d="m16 11 2 2 4-4" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Rata-rata Kunjungan" :value="$averageMonthlyVisit" color="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="16" rx="2" />
                        <path d="M16 3v4M8 3v4M3 11h18" />
                        <path d="m9 16 2 2 4-4" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Total Transaksi" :value="$totalTransaction ?? 0" value-id="totalTransaction" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="6" width="18" height="13" rx="2" />
                        <path d="M3 10h18M7 15h3" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

        </div>

        {{-- CUSTOMER TABLE --}}
        <section class="overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">

            <div
                class="flex flex-col gap-2 border-b border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div>
                    <h2 class="text-base font-bold text-ink-main">Daftar Pelanggan</h2>
                    <p class="mt-1 text-sm text-ink-muted">Informasi dan aktivitas pelanggan Anda.</p>
                </div>
            </div>

            @if ($customers->count())
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                        <thead class="border-b border-surface-border bg-surface-ivory/70">
                            <tr class="text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                <th class="px-5 py-3.5">Pelanggan</th>
                                <th class="px-4 py-3.5">No. HP</th>
                                <th class="px-4 py-3.5">Poin</th>
                                <th class="px-4 py-3.5">Total Belanja</th>
                                <th class="px-4 py-3.5">Kunjungan Terakhir</th>
                                <th class="px-5 py-3.5">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-surface-border">
                            @foreach ($customers as $customer)
                                @php
                                    $initials = collect(explode(' ', trim($customer->name)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                        ->implode('');
                                @endphp

                                <tr class="transition hover:bg-surface-ivory/60">
                                    <td class="px-5 py-3.5">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-pink-50 text-sm font-bold text-pink-700">
                                                {{ $initials }}
                                            </div>
                                            <span class="max-w-[220px] truncate font-semibold text-ink-main">
                                                {{ $customer->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-ink-muted">
                                        {{ $customer->phone }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        <span class="inline-flex items-center gap-1.5 font-semibold text-amber-700">
                                            <span class="text-amber-500">★</span>
                                            {{ number_format($customer->points, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 font-semibold text-ink-main">
                                        Rp {{ number_format((float) ($customer->total_spent ?? 0), 0, ',', '.') }}
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-ink-muted">
                                        @if ($customer->last_visit)
                                            {{ \Carbon\Carbon::parse($customer->last_visit)->locale('id')->diffForHumans() }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-2">
                                            <button type="button"
                                                onclick="openAsyncDrawer('{{ route('customer.show', $customer->id) }}')"
                                                title="Detail pelanggan" aria-label="Detail {{ $customer->name }}"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-800">
                                                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                    stroke="currentColor" stroke-width="1.6">
                                                    <circle cx="8" cy="8" r="3" />
                                                    <path
                                                        d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z" />
                                                </svg>
                                            </button>

                                            @if ($canManageCustomer)
                                                <button type="button"
                                                    onclick="openAsyncModal('{{ route('customer.edit', $customer->id) }}')"
                                                    title="Edit pelanggan" aria-label="Edit {{ $customer->name }}"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-800">
                                                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                        stroke="currentColor" stroke-width="1.6">
                                                        <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                                    </svg>
                                                </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center px-5 py-14 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-subtle">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="9" r="4" />
                            <path d="m14 14 5 5M3 20c1.5-3 4-4.5 7-4.5" />
                        </svg>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-ink-main">Belum Ada Pelanggan</h3>
                    <p class="mt-1 max-w-sm text-sm text-ink-muted">
                        Belum ada data pelanggan yang tersedia.
                    </p>
                </div>
            @endif

            {{-- PAGINATION --}}
            <div
                class="flex flex-col gap-4 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <p class="text-xs text-ink-muted sm:text-sm">
                    Menampilkan
                    <span
                        class="font-semibold text-ink-main">{{ $customers->firstItem() ?? 0 }}–{{ $customers->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-semibold text-ink-main">{{ $customers->total() }}</span>
                    pelanggan
                </p>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                    @if ($customers->onFirstPage())
                        <span
                            class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M8 2 4 6l4 4" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $customers->previousPageUrl() }}"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="M8 2 4 6l4 4" />
                            </svg>
                        </a>
                    @endif

                    @foreach ($customers->getUrlRange(max(1, $customers->currentPage() - 2), min($customers->lastPage(), $customers->currentPage() + 2)) as $page => $url)
                        @if ($page == $customers->currentPage())
                            <span aria-current="page"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-brand-800 bg-brand-800 px-2 text-sm font-semibold text-white">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-surface-border px-2 text-sm font-medium text-ink-muted transition hover:bg-surface-ivory">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    @if ($customers->hasMorePages())
                        <a href="{{ $customers->nextPageUrl() }}"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="m4 2 4 4-4 4" />
                            </svg>
                        </a>
                    @else
                        <span
                            class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 12 12" fill="none" stroke="currentColor"
                                stroke-width="1.8">
                                <path d="m4 2 4 4-4 4" />
                            </svg>
                        </span>
                    @endif
                </nav>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            const totalEl = document.getElementById('totalTransaction');
            if (totalEl && typeof formatCompactRupiah === 'function') {
                totalEl.textContent = formatCompactRupiah(Number(@json($totalTransaction ?? 0)));
            }

            window.ACTIONS = window.ACTIONS || {};
            window.ACTIONS['customer-edit'] = (btn, id) => {
                window.closeAsyncDrawer();
                setTimeout(() => window.openAsyncModal(`/customer/${id}/edit`), 320);
            };

            // Export customers (fungsi lama, tetap dipertahankan)
            window.exportCustomers = function() {
                const table = document.querySelector('table');
                if (!table) {
                    showToast({
                        type: 'error',
                        title: 'Data Tidak Ditemukan',
                        message: 'Tabel pelanggan tidak ditemukan.',
                    });
                    return;
                }

                const rows = Array.from(table.querySelectorAll('tr'));
                const csvRows = rows.map((row) => {
                    const cells = Array.from(row.querySelectorAll('th, td'));
                    cells.pop(); // buang kolom Aksi
                    return cells.map((cell) => {
                        const text = cell.innerText.replace(/\s+/g, ' ').trim().replace(/"/g, '""');
                        return `"${text}"`;
                    }).join(',');
                });

                const csvContent = '\uFEFF' + csvRows.join('\r\n');
                const blob = new Blob([csvContent], {
                    type: 'text/csv;charset=utf-8;'
                });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = 'data-pelanggan.csv';
                document.body.appendChild(link);
                link.click();
                link.remove();
                URL.revokeObjectURL(url);
            };
        })();
    </script>
@endpush
