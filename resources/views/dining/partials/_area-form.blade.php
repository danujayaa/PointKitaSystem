@php
    $isEdit = isset($area) && $area;
    $action = $isEdit
        ? route('dining.area.update', $area->id)
        : route('dining.area.store');
@endphp

<div class="flex min-h-0 flex-1 flex-col" data-modal-size="md">

    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <h2 class="font-bold text-ink-main">{{ $isEdit ? 'Edit Area' : 'Tambah Area' }}</h2>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <form data-async-form
          data-confirm="{{ $isEdit ? 'Simpan perubahan area ini?' : 'Tambahkan area ini?' }}"
          method="POST" action="{{ $action }}"
          class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5">
            <div>
                <label for="area_name" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Nama Area <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" id="area_name" required maxlength="100"
                    value="{{ old('name', $area->name ?? '') }}"
                    placeholder="Contoh: Indoor, Outdoor, VIP"
                    class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <span data-error-for="name" class="mt-1 block text-xs text-red-600"></span>
            </div>

            <div>
                <label for="area_sort" class="mb-1.5 block text-sm font-semibold text-ink-main">Urutan</label>
                <input type="number" name="sort_order" id="area_sort" min="0"
                    value="{{ old('sort_order', $area->sort_order ?? 0) }}"
                    class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
            </div>
        </div>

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