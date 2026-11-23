<div class="flex min-h-0 flex-1 flex-col" data-modal-size="md">

    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="text-base font-bold text-ink-main">Verifikasi Pembayaran</h2>
            <p class="mt-1 text-sm text-ink-muted">Masukkan bukti transfer/QRIS.</p>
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
          data-confirm="Verifikasi pembayaran pesanan {{ $order->order_number }}?"
          method="POST" action="{{ route('order.verify', $order->id) }}"
          enctype="multipart/form-data"
          class="flex min-h-0 flex-1 flex-col">
        @csrf

        <div class="min-h-0 flex-1 space-y-4 p-5">
            <div>
                <label for="verifyReference" class="mb-2 block text-sm font-semibold text-ink-main">
                    Nomor Referensi <span class="text-red-600">*</span>
                </label>
                <input type="text" id="verifyReference" name="reference_number" required maxlength="100"
                    placeholder="Contoh: TRF-20261026-1234"
                    class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <span data-error-for="reference_number" class="mt-1 block text-xs text-red-600"></span>
                <p class="mt-1.5 text-xs text-ink-subtle">Dari struk bank / e-wallet / EDC.</p>
            </div>

            <div>
                <label for="verifyProof" class="mb-2 block text-sm font-semibold text-ink-main">Bukti Bayar</label>
                <input type="file" id="verifyProof" name="proof_image" accept="image/jpeg,image/png,image/webp"
                    class="w-full rounded-lg border border-surface-border bg-white px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:px-3 file:py-1.5 file:text-xs file:font-semibold file:text-brand-800">
                <span data-error-for="proof_image" class="mt-1 block text-xs text-red-600"></span>
                <p class="mt-1.5 text-xs text-ink-subtle">JPG/PNG/WEBP, maksimal 2MB.</p>
            </div>

            <div>
                <label for="verifyNotes" class="mb-2 block text-sm font-semibold text-ink-main">Catatan</label>
                <textarea id="verifyNotes" name="notes" rows="3" maxlength="500"
                    placeholder="Catatan tambahan (opsional)"
                    class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"></textarea>
            </div>
        </div>

        <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory px-5 py-4 sm:flex-row sm:justify-end">
            <button type="button" onclick="closeAsyncModal()"
                class="rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-main hover:bg-surface-subtle">
                Batal
            </button>
            <button type="submit"
                class="rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                Verifikasi
            </button>
        </div>
    </form>
</div>
