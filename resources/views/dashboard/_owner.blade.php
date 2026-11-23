<section class="grid min-w-0 grid-cols-1 items-stretch gap-5 xl:grid-cols-3">
    <article
        class="h-full min-w-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-card p-4 shadow-subtle sm:p-5 xl:col-span-2">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h2 class="text-sm font-bold text-ink-main sm:text-base">
                    Ringkasan Penjualan
                </h2>
                <p class="mt-1 text-xs text-ink-muted">
                    Aktivitas penjualan 7 hari terakhir
                </p>
            </div>

            <div class="rounded-xl bg-surface-ivory px-3.5 py-2.5 sm:text-right">
                <p class="text-xs font-medium text-ink-muted">Hari ini</p>
                <p class="mt-1 text-xs font-bold text-ink-main">
                    Rp {{ number_format($todaySales, 0, ',', '.') }}
                </p>
            </div>
        </div>

        <div class="relative mt-5 h-64 min-w-0 sm:h-72 lg:h-80">
            <canvas id="salesChart"></canvas>
        </div>
    </article>

    <article
        class="flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card p-4 shadow-subtle sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-sm font-bold text-ink-main">
                    Stok Perlu Perhatian
                </h2>
                <p class="mt-1 text-xs text-ink-muted">
                    Produk yang mencapai batas minimum
                </p>
            </div>

            <a href="{{ route('inventory.index') }}"
                class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                Lihat semua
            </a>
        </div>

        @forelse ($lowStockProducts as $product)
            <div class="mt-4 divide-y divide-surface-border">
                <div class="flex min-w-0 items-center gap-3 py-3 first:pt-0 last:pb-0">
                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-ivory text-ink-subtle">
                        @if ($product->image_url)
                            <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}"
                                loading="lazy" class="h-full w-full object-cover">
                        @else
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <path d="M21 16V8l-9-5-9 5v8l9 5 9-5z" />
                                <path d="M3.3 7.7 12 13l8.7-5.3M12 22V13" />
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-ink-main">
                            {{ $product->name }}
                        </p>
                        <p class="mt-1 text-xs text-ink-muted">
                            Minimum {{ number_format($product->min_stock, 0, ',', '.') }}
                            {{ $product->unit?->name ?? 'unit' }}
                        </p>
                    </div>

                    <div class="shrink-0 text-right">
                        <p class="text-xs font-bold {{ $product->stock <= 0 ? 'text-red-600' : 'text-amber-600' }}">
                            {{ number_format($product->stock, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-ink-muted">
                            {{ $product->unit?->name ?? 'unit' }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="flex flex-1 flex-col items-center justify-center px-4 py-10 text-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-800">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </div>

                <p class="mt-3 text-sm font-semibold text-ink-main">
                    Semua stok aman
                </p>

                <p class="mt-1 text-xs text-ink-muted">
                    Tidak ada produk yang perlu diperiksa.
                </p>
            </div>
        @endforelse
    </article>
</section>

<section class="grid min-w-0 grid-cols-1 items-strech gap-5 xl:grid-cols-3">

    {{-- TRANSAKSI TERBARU --}}
    <article
        class="h-full min-w-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle xl:col-span-2">
        <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <div>
                <h2 class="text-sm font-bold text-ink-main">
                    Transaksi Terbaru
                </h2>
                <p class="mt-1 text-xs text-ink-muted">
                    Transaksi penjualan terakhir
                </p>
            </div>

            <a href="{{ route('order.index') }}"
                class="inline-flex w-fit items-center gap-1 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                Lihat semua
            </a>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                <thead class="border-y border-surface-border bg-surface-ivory/70">
                    <tr class="text-xs font-semibold uppercase tracking-wide text-ink-muted">
                        <th class="whitespace-nowrap px-5 py-3">No. Transaksi</th>
                        <th class="whitespace-nowrap px-4 py-3">Pelanggan</th>
                        <th class="whitespace-nowrap px-4 py-3">Kasir</th>
                        <th class="whitespace-nowrap px-4 py-3">Total</th>
                        <th class="whitespace-nowrap px-4 py-3">Pembayaran</th>
                        <th class="whitespace-nowrap px-5 py-3">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-surface-border">
                    @forelse ($latestOrders as $order)
                        @php
                            $paymentCode = $order->storePaymentMethod?->paymentMethod?->code;

                            $paymentLabel = match ($paymentCode) {
                                'cash', 'tunai' => 'Tunai',
                                'qris' => 'QRIS',
                                default => $paymentCode ?? '-',
                            };

                            $paymentBadgeClass = match ($paymentCode) {
                                'qris' => 'bg-blue-50 text-blue-700',
                                default => 'bg-surface-ivory text-ink-muted',
                            };
                        @endphp

                        <tr class="transition hover:bg-surface-ivory/60">
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-xs font-semibold text-ink-main">
                                    {{ $order->order_number }}
                                </span>
                            </td>

                            <td class="max-w-[180px] truncate px-4 py-4 text-xs text-ink-muted">
                                {{ $order->customer?->name ?? 'Umum' }}
                            </td>

                            <td class="max-w-[160px] truncate px-4 py-4 text-xs text-ink-muted">
                                {{ $order->user?->name ?? '-' }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 font-semibold text-xs text-ink-main">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>

                            <td class="whitespace-nowrap px-4 py-4">
                                <span
                                    class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold {{ $paymentBadgeClass }}">
                                    @if ($paymentCode === 'qris')
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <rect x="4" y="3" width="16" height="18" rx="2" />
                                            <path d="M8 7h3v3H8zM13 7h3M13 10h3M8 14h3v3H8zM13 14h3M13 17h3" />
                                        </svg>
                                    @else
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <rect x="3" y="6" width="18" height="12" rx="2" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                    @endif

                                    {{ $paymentLabel }}
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-5 py-4 text-xs text-ink-muted">
                                {{ $order->created_at->format('d M Y') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-xs text-ink-muted">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>

    {{-- PRODUK TERLARIS --}}
    <article
        class="flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card p-4 shadow-subtle sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <div>
                <h2 class="text-sm font-bold text-ink-main">
                    Produk Terlaris
                </h2>
                <p class="mt-1 text-xs text-ink-muted">Bulan ini</p>
            </div>

            <a href="{{ route('product.index') }}"
                class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                Lihat semua
            </a>
        </div>

        <div class="mt-4 flex-1 divide-y divide-surface-border">
            @forelse ($topProducts as $index => $product)
                <div class="flex min-w-0 items-center gap-3 py-3 first:pt-0 last:pb-0">
                    <div
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-surface-ivory text-xs font-bold text-ink-muted">
                        {{ $index + 1 }}
                    </div>

                    <div
                        class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-ivory text-ink-subtle">
                        @if ($product->image_url)
                            <img src="{{ asset('storage/' . $product->image_url) }}" alt="{{ $product->name }}"
                                loading="lazy" class="h-full w-full object-cover">
                        @else
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <path d="M21 16V8l-9-5-9 5v8l9 5 9-5z" />
                                <path d="M3.3 7.7 12 13l8.7-5.3M12 22V13" />
                            </svg>
                        @endif
                    </div>

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-xs font-semibold text-ink-main">
                            {{ $product->name }}
                        </p>
                        <p class="mt-1 text-xs text-ink-muted">
                            {{ number_format($product->total_sold, 0, ',', '.') }} terjual
                        </p>
                    </div>

                    <p class="shrink-0 text-right text-xs font-bold text-ink-main">
                        Rp {{ number_format($product->total_revenue, 0, ',', '.') }}
                    </p>
                </div>
            @empty
                <div class="flex flex-col items-center px-4 py-10 text-center">
                    <p class="text-sm font-semibold text-ink-main">Belum ada data</p>
                    <p class="mt-1 text-xs text-ink-muted">
                        Produk terlaris akan muncul setelah transaksi.
                    </p>
                </div>
            @endforelse
        </div>

        <div
            class="mt-auto flex items-start gap-2 rounded-xl bg-surface-ivory p-3 text-xs leading-relaxed text-ink-muted">
            <svg class="mt-0.5 h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.7">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 11v5M12 8h.01" />
            </svg>

            <p>
                Pendapatan produk dihitung berdasarkan harga jual dikali jumlah terjual,
                sebelum memperhitungkan pajak dan diskon transaksi.
            </p>
        </div>
    </article>
</section>
