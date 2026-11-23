<section>
    {{-- CARD SHIFT --}}
    @if ($activeShift)
        {{-- Shift aktif --}}
        <section class="rounded-2xl border border-brand-200 bg-brand-50 p-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-800 text-white">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <p class="text-sm font-bold text-brand-800">Shift Aktif</p>
                            <span
                                class="inline-flex items-center gap-1 rounded-full bg-brand-800 px-2 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-white">
                                <span class="h-1.5 w-1.5 rounded-full bg-white"></span>
                                Sedang berjalan
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-brand-800/80">
                            Dibuka {{ $activeShift->opened_at->translatedFormat('d M, H:i') }}
                            · {{ $activeShift->opened_at->locale('id')->diffForHumans(now(), ['parts' => 2]) }}
                        </p>
                        <p class="mt-1 text-xs text-brand-800/80">
                            Modal awal: Rp {{ number_format($activeShift->starting_cash, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('cashier.index') }}"
                        class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M7 8h10M7 12h6M7 16h3" />
                        </svg>
                        Buka Kasir
                    </a>

                    <button type="button" onclick="openCloseShiftModal()"
                        class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 11l3 3L22 4" />
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" />
                        </svg>
                        Tutup Shift
                    </button>
                </div>
            </div>
        </section>
    @else
        {{-- Belum buka shift --}}
        <section class="rounded-2xl border border-amber-200 bg-amber-50 p-5">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-amber-100 text-amber-700">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <path
                                d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-amber-900">Belum Buka Shift</p>
                        <p class="mt-1 text-xs text-amber-800/80">
                            Buka shift dulu dengan mencatat modal awal kas sebelum mulai transaksi.
                        </p>
                    </div>
                </div>

                <button type="button" onclick="openOpenShiftModal()"
                    class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-amber-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-700">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                    Buka Shift
                </button>
            </div>
        </section>
    @endif
</section>

{{-- TRANSAKSI SAYA + STOK MENIPIS --}}
<section class="grid min-w-0 grid-cols-1 items-stretch gap-5 xl:grid-cols-3">

    {{-- TRANSAKSI SAYA TERBARU --}}
    <article
        class="h-full min-w-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle xl:col-span-2">
        <div class="flex flex-col gap-3 p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
            <div>
                <h2 class="text-sm font-bold text-ink-main">Transaksi Saya Terbaru</h2>
                <p class="mt-1 text-xs text-ink-muted">Transaksi yang Anda layani</p>
            </div>

            <a href="{{ route('order.index') }}"
                class="inline-flex w-fit items-center gap-1 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                Lihat semua
            </a>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[640px] border-collapse text-left text-sm">
                <thead class="border-y border-surface-border bg-surface-ivory/70">
                    <tr class="text-xs font-semibold uppercase tracking-wide text-ink-muted">
                        <th class="whitespace-nowrap px-5 py-3">No. Transaksi</th>
                        <th class="whitespace-nowrap px-4 py-3">Pelanggan</th>
                        <th class="whitespace-nowrap px-4 py-3">Total</th>
                        <th class="whitespace-nowrap px-5 py-3">Tanggal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-surface-border">
                    @forelse ($myLatestOrders as $order)
                        <tr class="transition hover:bg-surface-ivory/60">
                            <td class="whitespace-nowrap px-5 py-4">
                                <span class="text-xs font-semibold text-ink-main">{{ $order->order_number }}</span>
                            </td>
                            <td class="max-w-[180px] truncate px-4 py-4 text-xs text-ink-muted">
                                {{ $order->customer?->name ?? 'Umum' }}
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-xs font-semibold text-ink-main">
                                Rp {{ number_format($order->total, 0, ',', '.') }}
                            </td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-ink-muted">
                                {{ $order->created_at->format('d M Y H:i') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-xs text-ink-muted">
                                Belum ada transaksi.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </article>

    {{-- STOK PERLU PERHATIAN --}}
    <article
        class="flex h-full min-w-0 flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card p-4 shadow-subtle sm:p-5">
        <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
                <h2 class="text-sm font-bold text-ink-main">Stok Perlu Perhatian</h2>
                <p class="mt-1 text-xs text-ink-muted">Produk yang mencapai batas minimum</p>
            </div>

            <a href="{{ route('inventory.index') }}"
                class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                Lihat
            </a>
        </div>

        <div class="mt-4 flex-1 divide-y divide-surface-border">
            @forelse ($lowStockProducts as $product)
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
                        <p class="truncate text-xs font-semibold text-ink-main">{{ $product->name }}</p>
                        <p class="mt-1 text-xs text-ink-muted">
                            Min. {{ number_format($product->min_stock, 0, ',', '.') }}
                            {{ $product->unit?->name ?? 'unit' }}
                        </p>
                    </div>

                    <div class="shrink-0 text-right">
                        <p
                            class="text-xs font-bold {{ $product->calculated_stock <= 0 ? 'text-red-600' : 'text-amber-600' }}">
                            {{ number_format($product->calculated_stock, 0, ',', '.') }}
                        </p>
                        <p class="text-xs text-ink-muted">{{ $product->unit?->name ?? 'unit' }}</p>
                    </div>
                </div>
            @empty
                <div class="flex flex-1 flex-col items-center justify-center px-4 py-10 text-center">
                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-brand-50 text-brand-800">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7">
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
        </div>
    </article>
</section>

@include('dashboard.modals.shift-modal')

@push('scripts')
    <script>
        const SHIFT_ACTIVE_URL = @json(route('shift.active'));
        const SHIFT_CLOSE_BASE = @json(url('shift'));

        function formatMoney(input) {
            const raw = input.value.replace(/\D/g, '');
            input.value = raw ? Number(raw).toLocaleString('id-ID') : '';
        }

        function openOpenShiftModal() {
            const modal = document.getElementById('openShiftModal');
            if (!modal) return;

            document.getElementById('open_starting_cash').value = '';
            document.getElementById('open_notes').value = '';

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeOpenShiftModal() {
            const modal = document.getElementById('openShiftModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            document.body.classList.remove('overflow-hidden');
        }

        async function openCloseShiftModal() {
            const modal = document.getElementById('closeShiftModal');
            if (!modal) return;

            // Fetch summary
            const res = await fetch(SHIFT_ACTIVE_URL, {
                headers: {
                    Accept: 'application/json'
                }
            });
            if (!res.ok) return;

            const data = await res.json();

            if (!data.active) {
                showToast({
                    type: 'error',
                    title: 'Shift Tidak Aktif',
                    message: 'Tidak ada shift aktif. Buka shift terlebih dahulu.',
                });
                return;
            }

            const s = data.summary;

            document.getElementById('summary_starting_cash').textContent = 'Rp ' + Number(s.starting_cash)
                .toLocaleString('id-ID');
            document.getElementById('summary_cash_sales').textContent = '+ Rp ' + Number(s.cash_sales).toLocaleString(
                'id-ID');
            document.getElementById('summary_non_cash_sales').textContent = 'Rp ' + Number(s.non_cash_sales)
                .toLocaleString('id-ID');
            document.getElementById('summary_cash_in').textContent = '+ Rp ' + Number(s.cash_in).toLocaleString(
            'id-ID');
            document.getElementById('summary_cash_out').textContent = '− Rp ' + Number(s.cash_out).toLocaleString(
                'id-ID');
            document.getElementById('summary_expected_cash').textContent = 'Rp ' + Number(s.expected_cash)
                .toLocaleString('id-ID');
            document.getElementById('summary_transaction_count').textContent = s.transaction_count + ' transaksi';

            // Set form action
            document.getElementById('closeShiftForm').action = SHIFT_CLOSE_BASE + '/' + data.shift.id + '/close';
            document.getElementById('close_closing_cash').value = '';
            document.getElementById('close_notes').value = '';
            document.getElementById('differenceValue').textContent = 'Rp 0';
            document.getElementById('differenceValue').className = 'text-lg font-bold text-ink-muted';

            // Store expected for difference calculation
            document.getElementById('closeShiftForm').dataset.expected = String(s.expected_cash);

            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeCloseShiftModal() {
            const modal = document.getElementById('closeShiftModal');
            if (modal) {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }
            document.body.classList.remove('overflow-hidden');
        }

        function calculateDifference() {
            const form = document.getElementById('closeShiftForm');
            const expected = Number(form?.dataset.expected ?? 0);

            // Baca dari display, strip dulu
            const input = document.getElementById('close_closing_cash');
            const actual = Number(input.value.replace(/\D/g, '')) || 0;

            const diff = actual - expected;
            const el = document.getElementById('differenceValue');

            if (!actual) {
                el.textContent = 'Rp 0';
                el.className = 'text-lg font-bold text-ink-muted';
                return;
            }

            el.textContent = (diff === 0 ? '' : (diff > 0 ? '+ ' : '− '))
                + 'Rp ' + Math.abs(diff).toLocaleString('id-ID');

            el.className = 'text-lg font-bold '
                + (diff === 0 ? 'text-brand-800' : (diff > 0 ? 'text-amber-600' : 'text-red-600'));
        }
    </script>
@endpush
