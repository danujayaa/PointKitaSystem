
<div
    id="modalOverlay"
    class="fixed inset-0 z-[100] hidden overflow-y-auto bg-gray-950/50 p-3 backdrop-blur-[2px] sm:p-6"
>
    <div class="flex min-h-full items-center justify-center">
        <div
            class="my-auto flex max-h-[calc(100vh-1.5rem)] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-2xl sm:max-h-[calc(100vh-3rem)]"
            role="dialog"
            aria-modal="true"
            aria-labelledby="modalTitle"
        >
            {{-- Header --}}
            <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                        <svg class="h-5 w-5" viewBox="0 0 20 20"
                            fill="none" stroke="currentColor" stroke-width="1.7"
                            aria-hidden="true">
                            <rect x="3" y="3" width="14" height="14" rx="2" />
                            <path d="M7 7h6M7 10h6M7 13h4" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <h2 id="modalTitle" class="font-semibold text-ink-main">
                            Tambah Halaman
                        </h2>
                        <p class="mt-0.5 text-xs text-ink-muted">
                            Lengkapi informasi menu di bawah ini.
                        </p>
                    </div>
                </div>

                <button
                    type="button"
                    onclick="closeModal()"
                    aria-label="Tutup modal"
                    class="ml-3 inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-brand-500"
                >
                    <svg class="h-4 w-4" viewBox="0 0 16 16"
                        fill="none" stroke="currentColor" stroke-width="1.8"
                        aria-hidden="true">
                        <path d="M3 3l10 10M13 3L3 13" />
                    </svg>
                </button>
            </div>

            {{-- Form --}}
            <form method="POST" id="page" class="flex min-h-0 flex-1 flex-col">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">

                <div class="flex-1 space-y-5 overflow-y-auto px-5 py-5 sm:px-6">
                    {{-- Nama halaman --}}
                    <div>
                        <label for="field_name" class="mb-1.5 block text-sm font-medium text-ink-main">
                            Nama Halaman <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="field_name"
                            placeholder="Contoh: Produk"
                            required
                            class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main placeholder:text-ink-subtle focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                        >
                    </div>

                    {{-- Section & parent --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field_section_id" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Section <span class="text-red-500">*</span>
                            </label>
                            <select
                                name="section_id"
                                id="field_section_id"
                                required
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                                <option value="">Pilih Section</option>
                                @foreach ($pageSections as $section)
                                    <option value="{{ $section->id }}">
                                        {{ $section->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="field_parent_id" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Parent Menu
                            </label>
                            <select
                                name="parent_id"
                                id="field_parent_id"
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                                <option value="">Tidak ada</option>
                                @foreach ($pageSections as $section)
                                    @foreach ($section->pages as $pageItem)
                                        <option value="{{ $pageItem->id }}">
                                            {{ $section->name }} — {{ $pageItem->name }}
                                        </option>
                                    @endforeach
                                @endforeach
                            </select>
                        </div>
                    </div>

                    {{-- Route & role --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field_route_name" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Route Name
                            </label>
                            <input
                                type="text"
                                name="route_name"
                                id="field_route_name"
                                placeholder="contoh: product.index"
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main placeholder:text-ink-subtle focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                        </div>

                        <div>
                            <label for="field_panel" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Role Akses
                            </label>
                            <select
                                name="panel"
                                id="field_panel"
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                                <option value="user">User</option>
                                <option value="superadmin">Superadmin</option>
                            </select>
                        </div>
                    </div>

                    {{-- Status fields: hanya ditampilkan ketika edit --}}
                    <div
                        id="pageStatusFields"
                        class="hidden grid-cols-1 gap-4 rounded-xl border border-surface-border bg-surface-ivory p-4 sm:grid-cols-2"
                    >
                        <div>
                            <label for="field_is_active" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Status Menu
                            </label>
                            <select
                                name="is_active"
                                id="field_is_active"
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                                <option value="1">Aktif</option>
                                <option value="0">Nonaktif</option>
                            </select>
                        </div>

                        <div>
                            <label for="field_is_ready" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Kesiapan Halaman
                            </label>
                            <select
                                name="is_ready"
                                id="field_is_ready"
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                                <option value="1">Siap</option>
                                <option value="0">Belum Siap</option>
                            </select>
                        </div>
                    </div>

                    {{-- Icon & sort order --}}
                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field_icon" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Icon
                            </label>
                            <input
                                type="text"
                                name="icon"
                                id="field_icon"
                                placeholder="Contoh: package"
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main placeholder:text-ink-subtle focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                            <p class="mt-1.5 text-xs text-ink-muted">
                                Gunakan nama ikon yang didukung komponen ikon halaman.
                            </p>
                        </div>

                        <div>
                            <label for="field_sort_order" class="mb-1.5 block text-sm font-medium text-ink-main">
                                Urutan
                            </label>
                            <input
                                type="number"
                                name="sort_order"
                                id="field_sort_order"
                                value="0"
                                min="0"
                                class="w-full rounded-xl border border-surface-border bg-white px-3.5 py-2.5 text-sm text-ink-main focus:border-[#5A8A3A] focus:outline-none focus:ring-2 focus:ring-lime-100"
                            >
                        </div>
                    </div>
                </div>

                {{-- Footer --}}
                <div class="flex shrink-0 flex-col-reverse gap-2 border-t border-surface-border bg-surface-ivory/60 px-5 py-4 sm:flex-row sm:justify-end sm:px-6">
                    <button
                        type="button"
                        onclick="closeModal()"
                        class="inline-flex items-center justify-center rounded-xl border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-muted transition hover:bg-surface-ivory focus:outline-none focus:ring-2 focus:ring-brand-500"
                    >
                        Batal
                    </button>

                    <button
                        type="button"
                        id="btnSimpan"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-brand-800 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 20 20"
                            fill="none" stroke="currentColor" stroke-width="1.7"
                            aria-hidden="true">
                            <path d="M4 3h10l3 3v11H3V3h1z" />
                            <path d="M6 3v5h8V3M6 17v-6h8v6" />
                        </svg>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
