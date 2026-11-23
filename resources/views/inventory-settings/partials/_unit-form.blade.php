@php
    $isEdit = isset($unit) && $unit;
    $action = $isEdit
        ? route('inventory-settings.unit.update', $unit->id)
        : route('inventory-settings.unit.store');
@endphp

<div class="flex min-h-0 flex-1 flex-col" data-modal-size="lg">

    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <h2 class="font-bold text-ink-main">
            {{ $isEdit ? 'Edit Satuan' : 'Tambah Satuan' }}
        </h2>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <form data-async-form
          data-confirm="{{ $isEdit ? 'Simpan perubahan satuan ini?' : 'Tambahkan satuan ini?' }}"
          method="POST" action="{{ $action }}"
          class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5">

            <div>
                <label for="unit_name" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Nama <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" id="unit_name" required
                    value="{{ old('name', $unit->name ?? '') }}"
                    class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <span data-error-for="name" class="mt-1 block text-xs text-red-600"></span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="unit_code" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Kode <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="code" id="unit_code" required maxlength="20"
                        value="{{ old('code', $unit->code ?? '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <span data-error-for="code" class="mt-1 block text-xs text-red-600"></span>
                </div>

                <div>
                    <label for="unit_symbol" class="mb-1.5 block text-sm font-semibold text-ink-main">Simbol</label>
                    <input type="text" name="symbol" id="unit_symbol" maxlength="10"
                        value="{{ old('symbol', $unit->symbol ?? '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="unit_decimal" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Presisi Desimal
                    </label>
                    <input type="number" name="decimal_precision" id="unit_decimal" min="0" max="6"
                        value="{{ old('decimal_precision', $unit->decimal_precision ?? 0) }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>

                <div>
                    <label for="unit_conversion" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Faktor Konversi
                    </label>
                    <input type="number" name="conversion_factor" id="unit_conversion"
                        value="{{ old('conversion_factor', $unit->conversion_factor ?? 1) }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <div>
                <label for="unit_base" class="mb-1.5 block text-sm font-semibold text-ink-main">Satuan Dasar</label>
                <select name="base_unit_id" id="unit_base"
                    class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <option value="">— Tanpa konversi —</option>
                    @foreach ($units as $u)
                        <option value="{{ $u->id }}"
                            @selected((string) old('base_unit_id', $unit->base_unit_id ?? '') === (string) $u->id)>
                            {{ $u->name }} ({{ $u->code }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="unit_sort" class="mb-1.5 block text-sm font-semibold text-ink-main">Urutan</label>
                <input type="number" name="sort_order" id="unit_sort" min="0"
                    value="{{ old('sort_order', $unit->sort_order ?? 0) }}"
                    class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            </div>
        </div>

        <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end">
            <button type="button" onclick="closeAsyncModal()"
                class="inline-flex min-h-10 items-center justify-center rounded-lg border border-surface-border bg-white px-4 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                Batal
            </button>
            <button type="submit"
                class="inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-800 px-5 text-sm font-semibold text-white hover:bg-brand-900">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>
