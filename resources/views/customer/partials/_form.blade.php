<div class="flex min-h-0 flex-1 flex-col" data-modal-size="md">

    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div class="flex min-w-0 items-center gap-2.5">
            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                <svg class="h-4 w-4" viewBox="0 0 18 18" fill="none" stroke="currentColor" stroke-width="1.7">
                    <circle cx="9" cy="6" r="3.5" />
                    <path d="M3 16c0-3.3 2.7-6 6-6s6 2.7 6 6" />
                </svg>
            </div>
            <h2 class="truncate text-base font-bold text-ink-main">Edit Pelanggan</h2>
        </div>

        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <form data-async-form data-confirm="Simpan perubahan data pelanggan ini?"
          method="POST" action="{{ route('customer.update', $customer->id) }}"
          class="flex min-h-0 flex-1 flex-col">
        @csrf
        @method('PUT')

        <div class="min-h-0 flex-1 space-y-5 overflow-y-auto p-5">
            <div>
                <label for="field_name" class="mb-2 block text-sm font-semibold text-ink-main">
                    Nama pelanggan
                </label>
                <input type="text" name="name" id="field_name" required maxlength="255"
                    autocomplete="name" placeholder="Contoh: John Dee"
                    value="{{ old('name', $customer->name) }}"
                    class="h-11 w-full rounded-xl border border-surface-border bg-white px-3.5 text-sm outline-none placeholder:text-ink-subtle focus:border-brand-400 focus:ring-2 focus:ring-brand-100">
                <span data-error-for="name" class="mt-1 block text-xs text-red-600"></span>
            </div>

            <div>
                <label for="field_phone" class="mb-2 block text-sm font-semibold text-ink-main">
                    Nomor handphone
                </label>
                <input type="tel" name="phone" id="field_phone" required maxlength="20"
                    inputmode="numeric" pattern="[0-9]*" autocomplete="tel"
                    placeholder="Contoh: 081234567890"
                    value="{{ old('phone', $customer->phone) }}"
                    class="h-11 w-full rounded-xl border border-surface-border bg-white px-3.5 text-sm outline-none placeholder:text-ink-subtle focus:border-brand-400 focus:ring-2 focus:ring-brand-100">
                <span data-error-for="phone" class="mt-1 block text-xs text-red-600"></span>
                <p class="mt-1.5 text-xs text-ink-muted">
                    Masukkan nomor handphone tanpa spasi atau tanda baca.
                </p>
            </div>
        </div>

        <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/50 px-5 py-4 sm:flex-row sm:justify-end">
            <button type="button" onclick="closeAsyncModal()"
                class="inline-flex h-10 items-center justify-center rounded-xl border border-surface-border bg-white px-4 text-sm font-semibold text-ink-muted hover:bg-surface-ivory">
                Batal
            </button>
            <button type="submit"
                class="inline-flex h-10 items-center justify-center rounded-xl bg-brand-800 px-5 text-sm font-semibold text-white hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-300 focus:ring-offset-2">
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>