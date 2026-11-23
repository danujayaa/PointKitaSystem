<div class="flex min-h-0 flex-1 flex-col" data-modal-size="2xl">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="text-base font-bold text-ink-main">Kelola Tambahan</h2>
            <p class="mt-0.5 text-xs text-ink-muted">
                Grup tambahan seperti level pedas, topping, level gula.
            </p>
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

        {{-- FORM TAMBAH GRUP --}}
        <form data-async-form data-confirm="Tambahkan grup tambahan ini?"
            action="{{ route('product.modifier-groups.store') }}" method="POST"
            class="rounded-xl border border-surface-border bg-surface-ivory/50 p-4">
            @csrf

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <div class="sm:col-span-2">
                    <label class="mb-1.5 block text-sm font-semibold text-ink-main">Nama Grup</label>
                    <input type="text" name="name" required maxlength="100"
                        placeholder="Contoh: Level Pedas, Extra Topping"
                        class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-ink-main">Minimal Pilih</label>
                    <input type="number" name="min_selection" value="0" min="0" max="20"
                        class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
                <div>
                    <label class="mb-1.5 block text-sm font-semibold text-ink-main">Maksimal Pilih</label>
                    <input type="number" name="max_selection" value="1" min="0" max="20"
                        class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
                <div class="sm:col-span-2">
                    <label class="flex cursor-pointer items-center gap-2">
                        <input type="checkbox" name="is_required" value="1"
                            class="h-4 w-4 rounded border-gray-300 accent-brand-800">
                        <span class="text-sm text-ink-main">Wajib dipilih</span>
                    </label>
                </div>
            </div>

            <button type="submit"
                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <path d="M12 5v14M5 12h14" />
                </svg>
                Tambah Grup
            </button>
        </form>


        {{-- DAFTAR GRUP --}}
        <div>
            <div class="mb-4 flex items-center justify-between gap-3">
                <div>
                    <h3 class="text-sm font-bold text-ink-main">
                        Grup Terdaftar
                    </h3>
                    <p class="mt-0.5 text-xs text-ink-muted">
                        Kelola pilihan tambahan untuk produk.
                    </p>
                </div>
            </div>

            <div class="space-y-4">
                @forelse ($groups as $group)
                    <div class="overflow-hidden rounded-xl border border-surface-border bg-white shadow-sm">

                        {{-- HEADER GRUP --}}
                        <div
                            class="flex flex-col gap-3 border-b border-surface-border p-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h4 class="text-sm font-bold text-ink-main">
                                        {{ $group['name'] }}
                                    </h4>

                                    @if ($group['is_required'])
                                        <span
                                            class="inline-flex items-center rounded-full bg-red-50 px-2 py-0.5 text-[10px] font-bold text-red-700">
                                            <span class="mr-1 h-1.5 w-1.5 rounded-full bg-red-500"></span>
                                            Wajib
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center rounded-full bg-surface-subtle px-2 py-0.5 text-[10px] font-semibold text-ink-muted">
                                            Opsional
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-2 flex flex-wrap items-center gap-3 text-xs text-ink-muted">
                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                                        </svg>
                                        Minimal {{ $group['min_selection'] }} pilihan
                                    </span>

                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                        </svg>
                                        Maksimal {{ $group['max_selection'] }} pilihan
                                    </span>

                                    <span class="inline-flex items-center gap-1.5">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M4 7h16M4 12h16M4 17h16" />
                                        </svg>
                                        {{ count($group['options']) }} opsi
                                    </span>
                                </div>
                            </div>

                            {{-- AKSI GRUP --}}
                            <div
                                class="flex shrink-0 items-center gap-1 border-t border-surface-border pt-2 sm:border-0 sm:pt-0">
                                <button type="button" data-action="modifier-edit" data-id="{{ $group['id'] }}"
                                    class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="m16.862 4.487 2.651 2.651M4 20l4.5-.9L19.5 8.1a2.12 2.12 0 0 0-3-3L5.5 16.1 4 20Z" />
                                    </svg>
                                    Edit
                                </button>

                                <form method="POST"
                                    action="{{ route('product.modifier-groups.destroy', $group['id']) }}"
                                    data-async-form data-confirm="Hapus grup {{ $group['name'] }}?">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                        <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                            stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v7m4-7v7" />
                                        </svg>
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>

                        {{-- DAFTAR OPSI --}}
                        <div class="p-4">
                            <div class="mb-2 flex items-center justify-between">
                                <p class="text-xs font-bold uppercase tracking-wide text-ink-muted">
                                    Daftar Opsi
                                </p>
                            </div>

                            <div class="space-y-2">
                                @forelse ($group['options'] as $opt)
                                    <div
                                        class="flex items-center justify-between gap-3 rounded-lg border border-surface-border bg-surface-ivory/60 px-3 py-2.5">
                                        <div class="flex min-w-0 items-center gap-2.5">
                                            <span
                                                class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-white text-ink-muted">
                                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.8">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                        d="M12 5v14m-7-7h14" />
                                                </svg>
                                            </span>

                                            <span class="truncate text-sm font-medium text-ink-main">
                                                {{ $opt['name'] }}
                                            </span>
                                        </div>

                                        <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                                            <span
                                                class="text-xs font-bold tabular-nums {{ $opt['price'] > 0 ? 'text-brand-800' : 'text-ink-muted' }}">
                                                {{ $opt['price'] > 0 ? '+Rp ' . number_format($opt['price'], 0, ',', '.') : 'Gratis' }}
                                            </span>

                                            <div class="flex items-center gap-1 border-l border-surface-border pl-2">
                                                <button type="button" data-action="modifier-option-edit"
                                                    data-id="{{ $opt['id'] }}" data-group="{{ $group['id'] }}"
                                                    data-name="{{ $opt['name'] }}" data-price="{{ $opt['price'] }}"
                                                    class="rounded-md p-1.5 text-ink-muted transition hover:bg-brand-50 hover:text-brand-800"
                                                    aria-label="Edit opsi {{ $opt['name'] }}">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="m16.862 4.487 2.651 2.651M4 20l4.5-.9L19.5 8.1a2.12 2.12 0 0 0-3-3L5.5 16.1 4 20Z" />
                                                    </svg>
                                                </button>

                                                <form method="POST"
                                                    action="{{ route('product.modifier-options.destroy', $opt['id']) }}"
                                                    data-async-form data-confirm="Hapus opsi {{ $opt['name'] }}?">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="rounded-md p-1.5 text-ink-muted transition hover:bg-red-50 hover:text-red-600"
                                                        aria-label="Hapus opsi {{ $opt['name'] }}">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                            stroke="currentColor" stroke-width="1.8">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v7m4-7v7" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div
                                        class="rounded-lg border border-dashed border-surface-border px-3 py-5 text-center">
                                        <p class="text-xs font-medium text-ink-muted">
                                            Belum ada opsi untuk grup ini.
                                        </p>
                                    </div>
                                @endforelse
                            </div>

                            {{-- TAMBAH OPSI --}}
                            <button type="button" data-action="modifier-option-add" data-id="{{ $group['id'] }}"
                                class="mt-3 inline-flex w-full items-center justify-center gap-2 rounded-lg border border-dashed border-brand-300 bg-brand-50/50 px-3 py-2.5 text-xs font-semibold text-brand-800 transition hover:border-brand-500 hover:bg-brand-50">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m-7-7h14" />
                                </svg>
                                Tambah Opsi
                            </button>
                        </div>

                        {{-- FORM EDIT GRUP --}}
                        <form data-modifier-edit-form="{{ $group['id'] }}"
                            class="hidden space-y-3 border-t border-surface-border bg-surface-ivory/50 p-4"
                            method="POST" action="{{ route('product.modifier-groups.update', $group['id']) }}"
                            data-async-form data-confirm="Simpan perubahan grup ini?">
                            @csrf
                            @method('PUT')

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-ink-main">
                                    Nama Grup
                                </label>
                                <input type="text" name="name" value="{{ $group['name'] }}" required
                                    maxlength="100"
                                    class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-ink-main">
                                        Minimal Pilih
                                    </label>
                                    <input type="number" name="min_selection" value="{{ $group['min_selection'] }}"
                                        min="0" max="20"
                                        class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                                </div>

                                <div>
                                    <label class="mb-1.5 block text-xs font-semibold text-ink-main">
                                        Maksimal Pilih
                                    </label>
                                    <input type="number" name="max_selection" value="{{ $group['max_selection'] }}"
                                        min="0" max="20"
                                        class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                                </div>
                            </div>

                            <label class="flex cursor-pointer items-center gap-2">
                                <input type="checkbox" name="is_required" value="1" @checked($group['is_required'])
                                    class="h-4 w-4 rounded border-gray-300 accent-brand-800">
                                <span class="text-sm text-ink-main">Wajib dipilih</span>
                            </label>

                            <div class="flex justify-end gap-2">
                                <button type="button" data-action="modifier-edit-cancel"
                                    data-id="{{ $group['id'] }}"
                                    class="rounded-lg border border-surface-border bg-white px-3 py-2 text-xs font-semibold text-ink-muted hover:bg-surface-subtle">
                                    Batal
                                </button>

                                <button type="submit"
                                    class="rounded-lg bg-brand-800 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-900">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </form>

                        {{-- FORM TAMBAH / EDIT OPSI --}}
                        <form data-modifier-option-form="{{ $group['id'] }}"
                            class="hidden space-y-3 border-t border-surface-border bg-surface-ivory/50 p-4"
                            method="POST"
                            action="{{ route('product.modifier-groups.options.store', $group['id']) }}"
                            data-async-form data-confirm="Simpan opsi ini?">
                            @csrf

                            <input type="hidden" name="_method" value="POST" data-option-method>
                            <input type="hidden" name="option_id" value="" data-option-id>

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-ink-main">
                                    Nama Opsi
                                </label>
                                <input type="text" name="name" required maxlength="100"
                                    placeholder="Contoh: Extra Keju" data-option-name
                                    class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                            </div>

                            <div>
                                <label class="mb-1.5 block text-xs font-semibold text-ink-main">
                                    Harga Tambahan
                                </label>
                                <input type="text" name="price" value="0" inputmode="numeric" autocomplete="off" placeholder="0"
                                    data-option-price data-number-format
                                    class="w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-100">
                            </div>

                            <div class="flex justify-end gap-2">
                                <button type="button" data-action="modifier-option-cancel"
                                    data-id="{{ $group['id'] }}"
                                    class="rounded-lg border border-surface-border bg-white px-3 py-2 text-xs font-semibold text-ink-muted hover:bg-surface-subtle">
                                    Batal
                                </button>

                                <button type="submit"
                                    class="rounded-lg bg-brand-800 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-900"
                                    data-option-submit-label>
                                    Simpan Opsi
                                </button>
                            </div>
                        </form>
                    </div>
                @empty
                    <div
                        class="flex flex-col items-center justify-center rounded-xl border border-dashed border-surface-border bg-surface-ivory/40 px-4 py-10 text-center">
                        <span class="flex h-12 w-12 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                        </span>

                        <p class="mt-3 text-sm font-semibold text-ink-main">
                            Belum ada grup tambahan
                        </p>
                        <p class="mt-1 max-w-xs text-xs leading-relaxed text-ink-muted">
                            Grup tambahan yang dibuat akan muncul di sini.
                            Mulai dengan menambahkan grup pertama.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
