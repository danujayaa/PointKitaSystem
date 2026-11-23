<div class="flex min-h-0 flex-1 flex-col" data-modal-size="xl">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div class="flex min-w-0 items-center gap-2.5">
            <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-50 text-brand-800">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.7">
                    <path d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </span>
            <h2 class="text-base font-semibold text-ink-main">Kelola Kategori</h2>
        </div>

        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <div class="min-h-0 flex-1 space-y-5 overflow-y-auto p-5">

        {{-- FORM TAMBAH --}}
        <form data-async-form data-confirm="Tambahkan kategori ini?" action="{{ route('category.store') }}"
            method="POST">
            @csrf
            <label for="categoryName" class="mb-2 block text-sm font-medium text-ink-main">
                Nama Kategori
            </label>
            <div class="flex flex-col gap-2 sm:flex-row">
                <input id="categoryName" type="text" name="name" required maxlength="100"
                    placeholder="Contoh: Bahan Baku"
                    class="min-w-0 flex-1 rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100">

                <button type="submit"
                    class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <path d="M12 5v14M5 12h14" />
                    </svg>
                    Tambah
                </button>
            </div>
        </form>

        {{-- DAFTAR --}}
        <div>
            <div class="mb-3 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-ink-main">Daftar Kategori</h3>
                <span class="text-xs text-ink-subtle">{{ $categories->count() }} kategori</span>
            </div>

            <div class="divide-y divide-surface-border overflow-hidden rounded-lg border border-surface-border">
                @forelse ($categories as $category)
                    <div class="flex min-w-0 items-center gap-2 px-3 py-3 sm:gap-3">
                        <span
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800">
                            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <path d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </span>

                        {{-- Mode normal --}}
                        <span data-category-text="{{ $category->id }}"
                            class="min-w-0 flex-1 break-words text-sm font-medium text-ink-main">
                            {{ $category->name }}
                        </span>

                        <input data-category-input="{{ $category->id }}" type="text" value="{{ $category->name }}"
                            maxlength="100"
                            class="hidden min-w-0 flex-1 rounded-lg border border-surface-border bg-white px-3 py-2 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">

                        <div data-category-actions="{{ $category->id }}" class="flex shrink-0 items-center gap-1">
                            <button type="button" data-action="category-edit" data-id="{{ $category->id }}"
                                title="Edit kategori"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted hover:bg-blue-50 hover:text-blue-600">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                </svg>
                            </button>

                            <form method="POST" action="{{ route('category.destroy', $category->id) }}"
                                data-confirm="Nonaktifkan kategori {{ $category->name }}?">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Nonaktifkan kategori"
                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted hover:bg-red-50 hover:text-red-600">
                                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none"
                                        stroke="currentColor" stroke-width="1.7">
                                        <polyline points="3,5 13,5" />
                                        <path d="M5 5V3h6v2" />
                                        <path d="M4 5l1 9h6l1-9" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                        {{-- Mode edit --}}
                        <div data-category-actions-edit="{{ $category->id }}"
                            class="hidden shrink-0 items-center gap-1">
                            <button type="button" data-action="category-cancel" data-id="{{ $category->id }}"
                                title="Batal"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path d="M4 4l8 8M12 4l-8 8" />
                                </svg>
                            </button>

                            <button type="button" data-action="category-save" data-id="{{ $category->id }}"
                                title="Simpan"
                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-brand-800 hover:bg-brand-50">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none"
                                    stroke="currentColor" stroke-width="1.7">
                                    <path d="M3 8l3 3 7-7" />
                                </svg>
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center px-4 py-8 text-center">
                        <div
                            class="mb-2 flex h-10 w-10 items-center justify-center rounded-full bg-surface-subtle text-ink-subtle">
                            <svg width="19" height="19" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.6">
                                <path d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </div>
                        <p class="text-sm font-medium text-ink-main">Belum ada kategori</p>
                        <p class="mt-1 text-xs text-ink-subtle">Tambahkan kategori melalui form di atas.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
