@php
    $isEdit = isset($promotion) && $promotion;
    $action = $isEdit
        ? route('promotion.update', $promotion->id)
        : route('promotion.store');

    $promo = $isEdit ? $promotion : null;
@endphp

<div class="flex min-h-0 flex-1 flex-col" data-modal-size="lg">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="text-base font-bold text-ink-main">
                {{ $isEdit ? 'Edit Promo' : 'Tambah Promo' }}
            </h2>
            <p class="mt-0.5 text-xs text-ink-muted">Atur nama, tipe diskon, periode, dan batasan promo.</p>
        </div>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    {{-- FORM --}}
    <form data-async-form
          data-confirm="{{ $isEdit ? 'Simpan perubahan promo ini?' : 'Tambahkan promo ini?' }}"
          method="POST" action="{{ $action }}"
          class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5">

            {{-- NAMA --}}
            <div>
                <label for="promo_name" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Nama Promo <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" id="promo_name" required maxlength="100"
                    value="{{ old('name', $promo->name ?? '') }}"
                    placeholder="Contoh: Promo Kemerdekaan"
                    class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <span data-error-for="name" class="mt-1 block text-xs text-red-600"></span>
            </div>

            {{-- KODE & TIPE --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="promo_code" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Kode Kupon <span class="font-normal text-ink-subtle">(opsional)</span>
                    </label>
                    <input type="text" name="code" id="promo_code" maxlength="50"
                        value="{{ old('code', $promo->code ?? '') }}"
                        placeholder="Contoh: MERDEKA17"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm uppercase outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <span data-error-for="code" class="mt-1 block text-xs text-red-600"></span>
                </div>

                <div>
                    <label for="promo_type" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Tipe Diskon <span class="text-red-600">*</span>
                    </label>
                    <select name="type" id="promo_type" required
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        <option value="percentage" @selected(old('type', $promo->type ?? 'percentage') === 'percentage')>Persentase</option>
                        <option value="fixed_amount" @selected(old('type', $promo->type ?? '') === 'fixed_amount')>Potongan Tetap</option>
                        <option value="bundle" @selected(old('type', $promo->type ?? '') === 'bundle')>Bundle</option>
                    </select>
                </div>
            </div>

            {{-- NILAI --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="promo_value" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Nilai Diskon <span class="text-red-600">*</span>
                    </label>
                    <div class="relative">
                        <input type="number" name="value" id="promo_value" min="0" step="0.01" required
                            value="{{ old('value', $promo->value ?? 0) }}"
                            class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    </div>
                    <p class="mt-1.5 text-xs text-ink-subtle">
                        Untuk persentase, isi 10 = 10%. Untuk potongan tetap, isi 5000 = Rp 5.000.
                    </p>
                </div>

                <div>
                    <label for="promo_max_discount" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Maks. Diskon <span class="font-normal text-ink-subtle">(opsional)</span>
                    </label>
                    <input type="number" name="max_discount" id="promo_max_discount" min="0" step="100"
                        value="{{ old('max_discount', $promo->max_discount ?? 0) }}"
                        placeholder="0"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <p class="mt-1.5 text-xs text-ink-subtle">Batas maksimal potongan. Isi 0 untuk tanpa batas.</p>
                </div>
            </div>

            {{-- MIN PURCHASE & USAGE LIMIT --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="promo_min_purchase" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Min. Belanja <span class="font-normal text-ink-subtle">(opsional)</span>
                    </label>
                    <input type="number" name="min_purchase" id="promo_min_purchase" min="0" step="100"
                        value="{{ old('min_purchase', $promo->min_purchase ?? 0) }}"
                        placeholder="0"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <p class="mt-1.5 text-xs text-ink-subtle">Minimal subtotal agar promo aktif. Isi 0 untuk tanpa minimum.</p>
                </div>

                <div>
                    <label for="promo_usage_limit" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Batas Penggunaan <span class="font-normal text-ink-subtle">(opsional)</span>
                    </label>
                    <input type="number" name="usage_limit" id="promo_usage_limit" min="1"
                        value="{{ old('usage_limit', $promo->usage_limit ?? '') }}"
                        placeholder="Kosongkan untuk tanpa batas"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            {{-- PERIODE --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="promo_start_date" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Mulai Berlaku
                    </label>
                    <input type="datetime-local" name="start_date" id="promo_start_date"
                        value="{{ old('start_date', $promo?->start_date?->format('Y-m-d\TH:i') ?? '') }}"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <span data-error-for="start_date" class="mt-1 block text-xs text-red-600"></span>
                </div>

                <div>
                    <label for="promo_end_date" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Berakhir
                    </label>
                    <input type="datetime-local" name="end_date" id="promo_end_date"
                        value="{{ old('end_date', $promo?->end_date?->format('Y-m-d\TH:i') ?? '') }}"
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <span data-error-for="end_date" class="mt-1 block text-xs text-red-600"></span>
                </div>
            </div>

            {{-- STATUS --}}
            <div>
                <label class="flex cursor-pointer items-center gap-3">
                    <input type="checkbox" name="is_active" value="1" id="promo_is_active"
                        @checked(old('is_active', $promo->is_active ?? true))
                        class="h-4 w-4 rounded border-gray-300 accent-brand-800">
                    <span class="text-sm font-medium text-ink-main">Aktifkan promo</span>
                </label>
                <p class="mt-1.5 text-xs text-ink-muted">Promo nonaktif tidak akan muncul di kasir.</p>
            </div>
        </div>

        {{-- FOOTER --}}
        <div class="flex shrink-0 justify-end gap-2 border-t border-surface-border bg-surface-ivory/50 px-5 py-4">
            <button type="button" onclick="closeAsyncModal()"
                class="rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                Batal
            </button>
            <button type="submit"
                class="rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>