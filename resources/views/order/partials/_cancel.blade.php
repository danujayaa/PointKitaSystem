<div class="flex min-h-0 flex-1 flex-col" data-modal-size="md">

    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="text-base font-bold text-ink-main">Batalkan Pesanan</h2>
            <p class="mt-1 text-sm text-ink-muted">Berikan alasan pembatalan transaksi.</p>
        </div>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <form data-async-form
        data-confirm="Batalkan pesanan {{ $order->order_number }}? Tindakan ini tidak bisa dibatalkan." method="POST"
        action="{{ route('order.cancel', $order->id) }}" class="flex min-h-0 flex-1 flex-col">
        @csrf
        @method('PATCH')

        <div class="min-h-0 flex-1 p-5">
            <label for="cancelReason" class="mb-2 block text-sm font-semibold text-ink-main">
                Alasan Pembatalan <span class="text-red-600">*</span>
            </label>
            <textarea id="cancelReason" name="reason" rows="4" required maxlength="1000"
                placeholder="Contoh: Pesanan dibatalkan oleh pelanggan..."
                class="w-full resize-y rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"></textarea>
            <span data-error-for="reason" class="mt-1 block text-xs text-red-600"></span>
        </div>

        <div
            class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory px-5 py-4 sm:flex-row sm:justify-end">
            <button type="button" onclick="closeAsyncModal()"
                class="inline-flex items-center justify-center rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-main hover:bg-surface-subtle">
                Kembali
            </button>
            <button type="submit"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <circle cx="12" cy="12" r="9" />
                    <path d="m9 9 6 6m0-6-6 6" />
                </svg>
                Batalkan Pesanan
            </button>
        </div>
    </form>
</div>
