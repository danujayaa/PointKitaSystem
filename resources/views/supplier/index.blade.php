@extends('layouts.app')

@section('title', 'Supplier')

@section('content')
    <div class="min-w-0 space-y-6 pb-8">
        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-ink-muted">Manajemen Relasi</p>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-ink-main sm:text-3xl">
                    Supplier
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Kelola data supplier untuk kebutuhan pembelian dan restock barang.
                </p>
            </div>

            @if ($canManageSupplier)
                <button type="button" onclick="openAsyncModal('{{ route('supplier.create') }}')"
                    class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-500/40">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah Supplier
                </button>
            @endif
        </div>

        {{-- ALERT --}}
        @if (session('success'))
            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900">
                <ul class="list-inside list-disc space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- METRIK --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
            <x-metric-card title="Total Supplier" :value="$totalSupplier" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                        <circle cx="9" cy="7" r="4" />
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>
        </div>

        {{-- TABEL SUPPLIER --}}
        <section id="supplier-table"
            class="overflow-hidden rounded-xl border border-surface-border bg-surface-card shadow-sm">

            <div class="border-b border-surface-border p-4 sm:p-5">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-ink-main">Daftar Supplier</h2>
                        <p class="mt-1 text-sm text-ink-muted">
                            Kelola informasi supplier yang terdaftar.
                        </p>
                    </div>

                    <form method="GET" action="{{ url()->current() }}"
                        class="flex w-full flex-col gap-2 sm:flex-row xl:w-auto">
                        <input type="hidden" name="page" value="1">
                        <div class="relative min-w-0 flex-1 sm:min-w-64 xl:w-72">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-subtle"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <circle cx="11" cy="11" r="7" />
                                <path d="m16 16 4 4" />
                            </svg>
                            <input type="search" name="q" value="{{ request('q') }}"
                                placeholder="Cari nama, kontak, telepon..."
                                class="h-10 w-full rounded-lg border border-surface-border bg-white pl-9 pr-3 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        </div>

                        <button type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-4 text-sm font-semibold text-ink-main transition hover:bg-surface-ivory">
                            Cari
                        </button>

                        @if (request()->filled('q'))
                            <a href="{{ url()->current() }}"
                                class="inline-flex h-10 items-center justify-center rounded-lg px-3 text-sm font-medium text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>
            </div>

            {{-- TABEL RESPONSIF --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] border-collapse text-left text-sm">
                    <thead>
                        <tr
                            class="border-b border-surface-border bg-surface-ivory/70 text-xs uppercase tracking-wide text-ink-muted">
                            <th class="px-5 py-3.5 text-left font-semibold">Supplier</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Kontak</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Telepon</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Email</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Barang Aktif</th>
                            <th class="px-5 py-3.5 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-surface-border">
                        @forelse ($suppliers as $supplier)
                            <tr class="transition hover:bg-surface-ivory/50">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <rect x="1" y="6" width="14" height="10" rx="1" />
                                                <path d="M15 9h4l3 3v4h-7V9z" />
                                                <circle cx="6" cy="18" r="2" />
                                                <circle cx="18" cy="18" r="2" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-ink-main">{{ $supplier->name }}</p>
                                            @if ($supplier->address)
                                                <p class="mt-0.5 max-w-64 truncate text-xs text-ink-muted">
                                                    {{ $supplier->address }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-ink-muted">
                                    {{ $supplier->contact_person ?? '—' }}
                                </td>

                                <td class="px-4 py-4 text-ink-muted">
                                    @if ($supplier->phone)
                                        <a href="tel:{{ $supplier->phone }}" class="hover:text-ink-main">
                                            {{ $supplier->phone }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="px-4 py-4 text-ink-muted">
                                    @if ($supplier->email)
                                        <a href="mailto:{{ $supplier->email }}" class="hover:text-ink-main">
                                            {{ $supplier->email }}
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="px-4 py-4">
                                    @if ($supplier->active_items_count > 0)
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-800 ring-1 ring-inset ring-brand-200">
                                            {{ $supplier->active_items_count }} item
                                        </span>
                                    @else
                                        <span class="text-xs text-ink-subtle">Belum dipakai</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    @if ($canManageSupplier)
                                        <div class="flex items-center justify-start gap-2">
                                            <button type="button"
                                                onclick="openAsyncModal('{{ route('supplier.edit', $supplier->id) }}')"
                                                title="Edit supplier" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-brand-50 hover:text-brand-800">
                                                <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
                                                    <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                                </svg>
                                            </button>

                                            <form method="POST" action="{{ route('supplier.destroy', $supplier->id) }}"
                                                data-confirm="Nonaktifkan supplier {{ $supplier->name }}?">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Nonaktifkan supplier" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
                                                        <polyline points="3,5 13,5" />
                                                        <path d="M5 5V3h6v2" />
                                                        <path d="M4 5l1 9h6l1-9" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    @else
                                        <span class="text-xs text-ink-subtle">—</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-16 text-center">
                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-muted">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5">
                                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                            <circle cx="9" cy="7" r="4" />
                                        </svg>
                                    </div>
                                    <h3 class="mt-4 font-semibold text-ink-main">Belum Ada Supplier</h3>
                                    <p class="mx-auto mt-1 max-w-sm text-sm text-ink-muted">
                                        Belum ada supplier yang sesuai pencarian.
                                    </p>
                                    @if ($canManageSupplier)
                                        <button type="button" onclick="openAsyncModal('{{ route('supplier.create') }}')"
                                            class="mt-4 inline-flex items-center justify-center rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-900">
                                            Tambah Supplier Pertama
                                        </button>
                                    @endif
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
                        class="font-semibold text-ink-main">{{ $suppliers->firstItem() ?? 0 }}–{{ $suppliers->lastItem() ?? 0 }}</span>
                    dari total
                    <span class="font-semibold text-ink-main">{{ $suppliers->total() }}</span>
                    supplier
                </p>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                    <a href="{{ $suppliers->previousPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $suppliers->previousPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$suppliers->previousPageUrl(),
                    ])>
                        Sebelumnya
                    </a>

                    @foreach ($suppliers->getUrlRange(max(1, $suppliers->currentPage() - 2), min($suppliers->lastPage(), $suppliers->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" @class([
                            'flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-semibold',
                            'border-brand-800 bg-brand-800 text-white' =>
                                $page === $suppliers->currentPage(),
                            'border-surface-border text-ink-main hover:bg-surface-subtle' =>
                                $page !== $suppliers->currentPage(),
                        ])>
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $suppliers->nextPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $suppliers->nextPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$suppliers->nextPageUrl(),
                    ])>
                        Berikutnya
                    </a>
                </nav>
            </footer>
        </section>
    </div>
@endsection
