@php
    $isEdit = isset($category) && $category;
    $action = $isEdit
        ? route('inventory-settings.category.update', $category->id)
        : route('inventory-settings.category.store');
@endphp

<div class="flex min-h-0 flex-1 flex-col" data-modal-size="lg">

    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <h2 class="font-bold text-ink-main">
            {{ $isEdit ? 'Edit Kategori' : 'Tambah Kategori' }}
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
          data-confirm="{{ $isEdit ? 'Simpan perubahan kategori ini?' : 'Tambahkan kategori ini?' }}"
          method="POST" action="{{ $action }}"
          class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit) @method('PATCH') @endif

        <div class="min-h-0 flex-1 space-y-4 overflow-y-auto p-5">

            <div>
                <label for="cat_name" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Nama <span class="text-red-600">*</span>
                </label>
                <input type="text" name="name" id="cat_name" required
                    value="{{ old('name', $category->name ?? '') }}"
                    class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                <span data-error-for="name" class="mt-1 block text-xs text-red-600"></span>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label for="cat_type" class="mb-1.5 block text-sm font-semibold text-ink-main">
                        Tipe <span class="text-red-600">*</span>
                    </label>
                    <select name="type" id="cat_type" required
                        class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        @foreach ($types as $value => $label)
                            <option value="{{ $value }}"
                                @selected((string) old('type', $category->type ?? array_key_first($types)) === (string) $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="cat_code" class="mb-1.5 block text-sm font-semibold text-ink-main">Kode</label>
                    <input type="text" name="code" id="cat_code"
                        value="{{ old('code', $category->code ?? '') }}"
                        class="w-full rounded-lg border border-surface-border px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
            </div>

            <div>
                <label for="cat_parent" class="mb-1.5 block text-sm font-semibold text-ink-main">
                    Kategori Induk
                </label>
                <select name="parent_id" id="cat_parent"
                    class="w-full rounded-lg border border-surface-border bg-white px-3.5 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                    <option value="">— Tanpa induk —</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}"
                            @selected((string) old('parent_id', $category->parent_id ?? '') === (string) $cat->id)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="cat_sort" class="mb-1.5 block text-sm font-semibold text-ink-main">Urutan</label>
                <input type="number" name="sort_order" id="cat_sort" min="0"
                    value="{{ old('sort_order', $category->sort_order ?? 0) }}"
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
