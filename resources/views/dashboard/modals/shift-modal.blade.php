{{-- MODAL BUKA SHIFT --}}
<div id="openShiftModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-ink-main/50 p-3 backdrop-blur-sm sm:p-6">

    <div
        class="flex w-full max-w-md flex-col overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xl">

        <div class="flex items-center justify-between border-b border-surface-border px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-ink-main">Buka Shift</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Catat modal awal kas sebelum mulai transaksi.</p>
            </div>
            <button type="button" onclick="closeOpenShiftModal()"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <form method="POST" action="{{ route('shift.open') }}">
            @csrf

            <div class="space-y-4 p-5">
                <div>
                    <label for="open_starting_cash" class="mb-2 block text-sm font-semibold text-ink-main">
                        Modal Awal (Rp) <span class="text-red-600">*</span>
                    </label>
                    <div
                        class="flex items-center rounded-lg border border-surface-border bg-white px-3 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100">
                        <span class="text-sm font-semibold text-ink-muted">Rp</span>
                        <input type="text" id="open_starting_cash" name="starting_cash" required inputmode="numeric"
                            autocomplete="off" placeholder="0"
                            class="number-format w-full min-w-0 border-0 bg-transparent px-2 py-2.5 text-sm outline-none">
                    </div>
                    <p class="mt-1.5 text-xs text-ink-subtle">Uang tunai yang ada di laci saat mulai shift.</p>
                </div>

                <div>
                    <label for="open_notes" class="mb-2 block text-sm font-semibold text-ink-main">
                        Catatan
                    </label>
                    <textarea id="open_notes" name="notes" rows="2" maxlength="500"
                        class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="Opsional"></textarea>
                </div>
            </div>

            <div
                class="flex flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end">
                <button type="button" onclick="closeOpenShiftModal()"
                    class="rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                    Batal
                </button>
                <button type="submit"
                    class="rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                    Mulai Shift
                </button>
            </div>
        </form>
    </div>
</div>

{{-- MODAL TUTUP SHIFT --}}
<div id="closeShiftModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-ink-main/50 p-3 backdrop-blur-sm sm:p-6">

    <div
        class="flex w-full max-w-md flex-col overflow-hidden rounded-2xl border border-surface-border bg-white shadow-2xl">

        <div class="flex items-center justify-between border-b border-surface-border px-5 py-4">
            <div>
                <h2 class="text-base font-bold text-ink-main">Tutup Shift</h2>
                <p class="mt-0.5 text-xs text-ink-muted">Hitung uang fisik di laci.</p>
            </div>
            <button type="button" onclick="closeCloseShiftModal()"
                class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        <form method="POST" id="closeShiftForm" action="">
            @csrf

            <div class="space-y-4 p-5">
                {{-- Ringkasan --}}
                <div class="rounded-xl border border-surface-border bg-surface-ivory/50 p-4">
                    <h3 class="mb-3 text-xs font-bold uppercase tracking-wider text-ink-muted">Ringkasan Kas</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-ink-muted">Modal awal</span>
                            <span id="summary_starting_cash" class="font-semibold text-ink-main">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-muted">Penjualan tunai</span>
                            <span id="summary_cash_sales" class="font-semibold text-brand-800">+ Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-muted">Penjualan non-tunai</span>
                            <span id="summary_non_cash_sales" class="font-semibold text-ink-muted">Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-muted">Kas masuk</span>
                            <span id="summary_cash_in" class="font-semibold text-brand-800">+ Rp 0</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-ink-muted">Kas keluar</span>
                            <span id="summary_cash_out" class="font-semibold text-red-600">− Rp 0</span>
                        </div>
                        <div class="flex justify-between border-t border-surface-border pt-2 text-base">
                            <span class="font-bold text-ink-main">Kas Seharusnya</span>
                            <span id="summary_expected_cash" class="font-bold text-brand-800">Rp 0</span>
                        </div>
                        <div class="flex justify-between text-xs text-ink-muted">
                            <span id="summary_transaction_count">0 transaksi</span>
                        </div>
                    </div>
                </div>

                <div>
                    <label for="close_closing_cash" class="mb-2 block text-sm font-semibold text-ink-main">
                        Uang Aktual di Laci (Rp) <span class="text-red-600">*</span>
                    </label>
                    <div
                        class="flex items-center rounded-lg border border-surface-border bg-white px-3 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100">
                        <span class="text-sm font-semibold text-ink-muted">Rp</span>
                        <input type="text" id="close_closing_cash" name="closing_cash" required inputmode="numeric"
                            autocomplete="off" placeholder="0" oninput="calculateDifference()"
                            class="number-format w-full min-w-0 border-0 bg-transparent px-2 py-2.5 text-sm outline-none">
                    </div>
                </div>

                {{-- Selisih --}}
                <div id="differenceBox" class="rounded-xl border border-surface-border bg-white p-3">
                    <div class="flex justify-between">
                        <span class="text-sm text-ink-muted">Selisih</span>
                        <span id="differenceValue" class="text-lg font-bold text-ink-muted">Rp 0</span>
                    </div>
                </div>

                <div>
                    <label for="close_notes" class="mb-2 block text-sm font-semibold text-ink-main">
                        Catatan
                    </label>
                    <textarea id="close_notes" name="notes" rows="2" maxlength="500"
                        class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="Isi kalau ada selisih"></textarea>
                </div>
            </div>

            <div
                class="flex flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end">
                <button type="button" onclick="closeCloseShiftModal()"
                    class="rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                    Batal
                </button>
                <button type="submit"
                    class="rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                    Tutup Shift
                </button>
            </div>
        </form>
    </div>
</div>
