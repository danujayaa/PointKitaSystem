@extends('layouts.app')

@section('title', 'Inventori')

@section('content')

    <div class="min-w-0 space-y-6 pb-8">
        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-ink-main sm:text-3xl">
                    Inventori
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Kelola item, kategori, satuan, dan pergerakan stok bisnis Anda.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-2 sm:flex sm:flex-wrap">
                @if ($canManageInventory)
                    <button type="button" onclick="openAsyncModal('{{ route('inventory.create') }}')"
                        class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Item
                    </button>
                @endif

                <a href="{{ route('inventory.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>


        {{-- METRIK INVENTORI --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">

            <x-metric-card title="Total Item" :value="$totalItem" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path
                            d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                        <path d="m3.3 7 8.7 5 8.7-5M12 22V12" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Stok Aman" :value="$stockAman" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m9 12 2 2 4-4" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Stok Menipis" :value="$stockMenipis" color="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 3 2.8 19a1.4 1.4 0 0 0 1.2 2h16a1.4 1.4 0 0 0 1.2-2L12 3Z" />
                        <path d="M12 9v4m0 4h.01" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Stok Habis" :value="$stockHabis" color="red">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="9" />
                        <path d="m15 9-6 6m0-6 6 6" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>
        </div>

        @php
            $alertMessage = null;

            if ($stockHabis > 0 && $stockMenipis > 0) {
                $alertMessage = "
                        <strong>{$stockHabis} item</strong> stok habis dan
                        <strong>{$stockMenipis} item</strong> hampir habis.
                        Segera lakukan restock untuk menghindari kehabisan saat jam ramai.
                    ";
            } elseif ($stockHabis > 0) {
                $alertMessage = "
                        <strong>{$stockHabis} item</strong> stok habis.
                        Segera lakukan pembelian ulang agar operasional tidak terganggu.
                    ";
            } elseif ($stockMenipis > 0) {
                $alertMessage = "
                        <strong>{$stockMenipis} item</strong> stok hampir habis.
                        Pertimbangkan melakukan restock dalam waktu dekat.
                    ";
            }
        @endphp

        @if (!empty($alertMessage))
            <div class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-6 text-amber-900">
                {!! $alertMessage !!}
            </div>
        @endif

        {{-- DAFTAR INVENTORI --}}
        <section id="inventory-table"
            class="overflow-hidden rounded-xl border border-surface-border bg-surface-card shadow-sm">

            <div class="border-b border-surface-border p-4 sm:p-5">
                <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                    <div>
                        <h2 class="text-base font-bold text-ink-main">Daftar Inventori</h2>
                        <p class="mt-1 text-sm text-ink-muted">
                            Kelola item dan pantau kondisi stok.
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
                            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama item..."
                                class="h-10 w-full rounded-lg border border-surface-border bg-white pl-9 pr-3 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-500/20">
                        </div>

                        @if (request()->filled('category_id'))
                            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
                        @endif

                        <button type="submit"
                            class="inline-flex h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-4 text-sm font-semibold text-ink-main transition hover:bg-surface-ivory">
                            Cari
                        </button>

                        @if (request()->filled('q') || request()->filled('category_id'))
                            <a href="{{ url()->current() }}"
                                class="inline-flex h-10 items-center justify-center rounded-lg px-3 text-sm font-medium text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main">
                                Reset
                            </a>
                        @endif
                    </form>
                </div>

                {{-- FILTER KATEGORI --}}
                <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
                    <a href="{{ request()->fullUrlWithQuery(['category_id' => null, 'page' => null]) }}"
                        class="shrink-0 rounded-full border px-3.5 py-2 text-xs font-semibold transition
                    {{ !request()->filled('category_id')
                        ? 'border-brand-800 bg-brand-800 text-white'
                        : 'border-surface-border bg-white text-ink-muted hover:bg-surface-ivory' }}">
                        Semua Kategori
                    </a>

                    @foreach ($categories as $category)
                        <a href="{{ request()->fullUrlWithQuery(['category_id' => $category->id, 'page' => null]) }}"
                            class="shrink-0 rounded-full border px-3.5 py-2 text-xs font-semibold transition
                        {{ (string) request('category_id') === (string) $category->id
                            ? 'border-brand-800 bg-brand-800 text-white'
                            : 'border-surface-border bg-white text-ink-muted hover:bg-surface-ivory' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- TABEL RESPONSIF --}}
            <div class="overflow-x-auto">
                <table class="w-full min-w-[850px] border-collapse text-left text-sm">
                    <thead>
                        <tr
                            class="border-b border-surface-border bg-surface-ivory/70 text-xs uppercase tracking-wide text-ink-muted">
                            <th class="px-5 py-3.5 text-left font-semibold">Item Inventori</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Kategori</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Stok</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Minimum</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Harga Beli</th>
                            <th class="px-4 py-3.5 text-left font-semibold">Status</th>
                            <th class="px-5 py-3.5 text-left font-semibold">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-surface-border">
                        @forelse ($items as $item)
                            @php
                                $stockValue = (float) $item->stock;
                                $minimumStock = (float) $item->min_stock;
                                $isEmpty = $stockValue <= 0;
                                $isLow = !$isEmpty && $stockValue <= $minimumStock;
                            @endphp

                            <tr class="transition hover:bg-surface-ivory/50
                            {{ $isEmpty ? 'stock-empty bg-red-50/40' : ($isLow ? 'stock-low bg-amber-50/30' : '') }}"
                                data-stock-critical="{{ $isEmpty || $isLow ? 'true' : 'false' }}">

                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span
                                            class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg
                                        {{ $isEmpty ? 'bg-red-100 text-red-700' : ($isLow ? 'bg-amber-100 text-amber-700' : 'bg-brand-50 text-brand-800') }}">
                                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.7">
                                                <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" />
                                                <path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12v9" />
                                            </svg>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="font-semibold text-ink-main">
                                                {{ $item->name }}
                                            </p>
                                            @if ($item->sku)
                                                <p class="mt-0.5 text-xs text-ink-subtle">SKU: {{ $item->sku }}</p>
                                            @endif
                                            @if (!empty($item->supplier))
                                                <p class="mt-0.5 max-w-56 truncate text-xs text-ink-muted">
                                                    {{ $item->supplier->name }}
                                                </p>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-4 text-ink-muted">
                                    {{ $item->category?->name ?? 'Tanpa kategori' }}
                                </td>

                                <td class="px-4 py-4 text-left">
                                    <span data-stock="{{ $item->stock }}"
                                        class="stock-value font-semibold tabular-nums text-ink-main">
                                        {{ number_format($item->stock) }}
                                    </span>
                                    <span class="ml-1 text-xs text-ink-muted">
                                        {{ $item->unit?->name ?? '' }}
                                    </span>
                                </td>

                                <td class="px-4 py-4 text-left tabular-nums text-ink-muted">
                                    <span class="stock-value" data-stock="{{ $item->min_stock }}">
                                        {{ number_format($item->min_stock) }}
                                    </span>
                                    <span class="ml-1 text-xs">{{ $item->unit?->name ?? '' }}</span>
                                </td>

                                <td class="px-4 py-4 text-left font-medium tabular-nums text-ink-main">
                                    Rp {{ number_format((float) $item->cost_price, 0, ',', '.') }}
                                </td>

                                <td class="px-4 py-4">
                                    @if ($isEmpty)
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Habis
                                        </span>
                                    @elseif ($isLow)
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800 ring-1 ring-inset ring-amber-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Menipis
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-800 ring-1 ring-inset ring-brand-200">
                                            <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                                            Aman
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-start gap-1.5">
                                        @if ($canAdjustStock)
                                            <button type="button"
                                                onclick="openAsyncModal('{{ route('inventory.stock.form', $item->id) }}')"
                                                title="Kelola stok"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border bg-white text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8">
                                                    <path d="M12 5v14M5 12h14" />
                                                </svg>
                                            </button>
                                        @endif

                                        @if ($canManageInventory)
                                            <button type="button"
                                                onclick="openAsyncModal('{{ route('inventory.edit', $item->id) }}')"
                                                title="Edit item"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border bg-white text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-brand-500/20">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8">
                                                    <path d="m15 5 4 4M4 20l4-.8L19 8a2.1 2.1 0 0 0-3-3L5 16l-1 4Z" />
                                                </svg>
                                            </button>


                                            <form method="POST" action="{{ route('inventory.destroy', $item->id) }}"
                                                data-confirm="Hapus item inventori {{ $item->name }}?">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Hapus item"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 bg-white text-red-600 transition hover:border-red-200 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-500/20">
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
                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-16 text-center">
                                    <div
                                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-muted">
                                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="1.5">
                                            <path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5v-9Z" />
                                            <path d="M9 12h6" />
                                        </svg>
                                    </div>
                                    <h3 class="mt-4 font-semibold text-ink-main">Belum Ada Inventori</h3>
                                    <p class="mx-auto mt-1 max-w-sm text-sm text-ink-muted">
                                        Belum ada item yang sesuai dengan pencarian atau kategori yang dipilih.
                                    </p>
                                    @if ($canManageInventory)
                                        <button type="button"
                                            onclick="openAsyncModal('{{ route('inventory.create') }}')"
                                            class="mt-4 inline-flex items-center justify-center rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-900">
                                            Tambah Item Pertama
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
                        class="font-semibold text-ink-main">{{ $items->firstItem() ?? 0 }}–{{ $items->lastItem() ?? 0 }}</span>
                    dari total
                    <span class="font-semibold text-ink-main">{{ $items->total() }}</span>
                    item
                </p>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                    <a href="{{ $items->previousPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $items->previousPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$items->previousPageUrl(),
                    ])>
                        Sebelumnya
                    </a>

                    @foreach ($items->getUrlRange(max(1, $items->currentPage() - 2), min($items->lastPage(), $items->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" @class([
                            'flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-semibold',
                            'border-brand-800 bg-brand-800 text-white' =>
                                $page === $items->currentPage(),
                            'border-surface-border text-ink-main hover:bg-surface-subtle' =>
                                $page !== $items->currentPage(),
                        ])>
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $items->nextPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $items->nextPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$items->nextPageUrl(),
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
        document.addEventListener('change', (e) => {
            const radio = e.target.closest('[data-stock-type]');
            if (!radio) return;

            const scope = radio.closest('#asyncModalContent');
            if (!scope) return;

            const isAdjustment = radio.value === 'adjustment';

            scope.querySelectorAll('[data-stock-section]').forEach((el) => {
                el.classList.toggle('hidden', el.dataset.stockSection !== (isAdjustment ? 'adjustment' :
                    'in'));
            });

            const qty = scope.querySelector('[name="quantity"]');
            const actual = scope.querySelector('[name="stock_actual"]');
            const notes = scope.querySelector('#stock_notes');

            if (qty) {
                qty.disabled = isAdjustment;
                qty.required = !isAdjustment;
            }
            if (actual) {
                actual.disabled = !isAdjustment;
                actual.required = isAdjustment;
            }
            if (notes) {
                notes.required = true;
            }

            if (isAdjustment) calculateStockDifference(scope);
            else scope.querySelector('#stock_difference').value = '';
        });

        document.addEventListener('input', (e) => {
            if (!e.target.matches('[data-stock-actual]')) return;
            const scope = e.target.closest('#asyncModalContent');
            if (scope) calculateStockDifference(scope);
        });

        function calculateStockDifference(scope) {
            const current = parseFloat(scope.querySelector('[data-stock-current]')?.dataset.stockCurrent ?? 0);
            const actual = scope.querySelector('[data-stock-actual]');
            const out = scope.querySelector('#stock_difference');
            if (!actual || !out) return;

            const val = actual.value;
            out.value = val === '' ?
                '' :
                `${(parseFloat(val) - current).toLocaleString('id-ID', { maximumFractionDigits: 3 })}`;
        }

        window.INIT = window.INIT || {};
        window.INIT['inventory-stock'] = function(root) {
            // jalankan sekali saat modal dibuka
            const isAdjustment = root.querySelector('[data-stock-type]:checked')?.value === 'adjustment';
            root.querySelectorAll('[data-stock-section]').forEach((el) => {
                el.classList.toggle('hidden', el.dataset.stockSection !== (isAdjustment ? 'adjustment' : 'in'));
            });
        };
    </script>
@endpush
