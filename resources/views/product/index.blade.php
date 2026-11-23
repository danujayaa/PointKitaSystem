@extends('layouts.app')

@section('title', 'Produk')

@section('content')
    <div class="flex min-h-[calc(100dvh-2rem)] flex-col bg-surface-ivory">
        <div class="mx-auto flex w-full flex-1 flex-col gap-6">

            {{-- HEADER (sama, hanya ganti onclick) --}}
            <div class="flex shrink-0 flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h1 class="text-2xl font-bold tracking-tight text-ink-main">Produk</h1>
                    <p class="mt-1 text-sm text-ink-muted">
                        Kelola produk, harga,
                        @if ($usesVariant)
                            varian/pilihan,
                        @elseif ($usesModifier)
                            tambahan,
                        @endif
                        dan kategori bisnis Anda.
                    </p>
                </div>

                <div class="flex flex-col gap-2 sm:flex-row">
                    <form method="GET" action="{{ route('product.index') }}"
                        class="flex min-w-0 items-center gap-2 rounded-lg border border-surface-border bg-surface-card px-3 py-2 sm:w-72">
                        <svg class="h-4 w-4 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="7" />
                            <path d="m20 20-4-4" />
                        </svg>
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari produk..."
                            class="w-full min-w-0 border-0 bg-transparent p-0 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:ring-0">
                        <button type="submit" class="shrink-0 text-xs font-semibold text-brand-800">Cari</button>
                    </form>

                    @if ($usesVariant && $canManageVariant)
                        <button type="button" onclick="openAsyncModal('{{ route('product.variants-overview') }}')"
                            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-medium text-ink-main transition hover:bg-surface-ivory">
                            Varian
                        </button>
                    @endif

                    @if ($usesModifier && $canManageModifier)
                        <button type="button" onclick="openAsyncModal('{{ route('product.modifier-groups.index') }}')"
                            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-medium text-ink-main transition hover:bg-surface-ivory">
                            Tambahan
                        </button>
                    @endif

                    @if ($canManageProduct)
                        <button type="button" onclick="openAsyncModal('{{ route('category.index') }}')"
                            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-medium text-ink-main transition hover:bg-surface-ivory">
                            Kategori
                        </button>

                        <button type="button" onclick="openAsyncModal('{{ route('product.create') }}')"
                            class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-brand-900">
                            Tambah Produk
                        </button>
                    @endif
                </div>
            </div>

            {{-- METRICS --}}
            <div class="grid shrink-0 grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                <x-metric-card title="Total Produk" :value="$totalProduct" color="green">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path
                                d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z" />
                            <path d="m3.3 7 8.7 5 8.7-5" />
                            <path d="M12 22V12" />
                        </svg>
                    </x-slot:icon>
                </x-metric-card>

                <x-metric-card title="Produk Aktif" :value="$activeProduct" color="blue">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M20 7 10 17l-5-5" />
                            <path d="M21 12a9 9 0 1 1-5.3-8.23" />
                        </svg>
                    </x-slot:icon>
                </x-metric-card>

                <x-metric-card title="Produk Barang" :value="$totalBarang" color="amber">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M3 7h18l-2 13H5L3 7z" />
                            <path d="M8 7a4 4 0 018 0" />
                        </svg>
                    </x-slot:icon>
                </x-metric-card>

                <x-metric-card title="Produk Jasa" :value="$totalJasa" color="purple">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="7" width="18" height="13" rx="2" />
                            <path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                            <path d="M3 12h18M10 12v2h4v-2" />
                        </svg>
                    </x-slot:icon>
                </x-metric-card>
            </div>

            <section
                class="flex min-h-[400px] flex-1 flex-col rounded-xl border border-surface-border bg-surface-card p-4 shadow-subtle sm:p-5">
                <div class="mb-4 flex shrink-0 items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-ink-main">Daftar Produk</h2>
                    <span class="text-xs text-ink-subtle">{{ $products->total() }} produk</span>
                </div>

                @if ($products->count())
                    <div class="grid grid-cols-1 content-start gap-3 sm:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5">
                        @foreach ($products as $product)
                            <button type="button" onclick="openAsyncDrawer('{{ route('product.show', $product->id) }}')"
                                class="group flex min-w-0 items-center gap-3 rounded-xl border border-surface-border bg-white p-3 text-left transition hover:border-brand-200 hover:shadow-card-hover focus:outline-none sm:items-start sm:flex-col">
                                <div
                                    class="aspect-square w-20 shrink-0 overflow-hidden rounded-lg bg-surface-ivory sm:w-full">
                                    @if ($product->image_url)
                                        <img src="{{ asset('storage/' . $product->image_url) }}"
                                            alt="{{ $product->name }}" loading="lazy"
                                            class="h-full w-full object-cover transition duration-200 group-hover:scale-[1.02]">
                                    @else
                                        <svg width="30" height="30" viewBox="0 0 24 24" fill="none"
                                            stroke="#888780" stroke-width="1.5">
                                            <rect x="3" y="3" width="18" height="18" rx="3" />
                                            <circle cx="8.5" cy="8.5" r="1.5" />
                                            <path d="m21 15-5-5L5 21" />
                                        </svg>
                                    @endif
                                </div>

                                <div class="min-w-0 flex-1 sm:w-full">
                                    <p class="line-clamp-2 text-sm font-semibold text-ink-main">{{ $product->name }}</p>
                                    <p class="mt-2 text-sm font-bold text-brand-800">Rp
                                        {{ number_format($product->price, 0, ',', '.') }}</p>
                                    <p class="mt-1 text-xs text-ink-subtle">
                                        {{ match ($product->product_kind) {
                                            'retail' => 'Retail',
                                            'menu' => 'Menu',
                                            'service' => 'Jasa',
                                            default => ucfirst($product->product_kind),
                                        } }}
                                    </p>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-5 overflow-x-auto">{{ $products->links() }}</div>
                @else
                    <div class="flex flex-1 flex-col items-center justify-center px-4 py-10 text-center">
                        <div
                            class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-brand-800">
                            <svg width="27" height="27" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.5">
                                <path d="M3 7h18l-2 13H5L3 7z" />
                                <path d="M8 7a4 4 0 018 0" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-base font-semibold text-ink-main">Belum Ada Produk</h3>
                        <p class="mt-1 max-w-sm text-sm text-ink-muted">Belum ada produk yang tersedia. Tambahkan produk
                            untuk mulai mengelola katalog bisnis Anda.</p>
                        @if ($canManageProduct)
                            <button type="button" onclick="openAsyncModal('{{ route('product.create') }}')"
                                class="mt-4 inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900">
                                Tambah Produk
                            </button>
                        @endif
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            let INVENTORY_ITEMS = [];
            let MODIFIER_GROUPS = [];
            let CURRENT_PRODUCT = null;

            window.ACTIONS = window.ACTIONS || {};
            window.INIT = window.INIT || {};

            /* ================= FORM: INIT & HELPERS ================= */
            window.INIT['product-form'] = function(root) {
                const form = root.querySelector('form[data-async-form]');
                if (!form) return;

                INVENTORY_ITEMS = JSON.parse(root.dataset.inventoryItems || '[]');
                MODIFIER_GROUPS = JSON.parse(root.dataset.modifierGroups || '[]');

                const trackStock = form.querySelector('#field_track_stock');
                const compositionSection = form.querySelector('#compositionSection');
                const compositionList = form.querySelector('#compositionList');
                const compositionEmpty = form.querySelector('#compositionEmpty');
                const btnAddComposition = form.querySelector('#btnAddComposition');

                trackStock?.addEventListener('change', () => toggleInventoryPanel(form));
                btnAddComposition?.addEventListener('click', () => addCompositionRow(form));

                // Image upload
                bindImageUpload(form);

                // Bind hapus variant existing
                form.querySelectorAll('.remove-variant-btn').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        btn.closest('.variant-row').remove();
                        updateVariantEmpty(form);
                    });
                });

                // Bind hapus composition existing
                form.querySelectorAll('.remove-composition-btn').forEach((btn) => {
                    btn.addEventListener('click', () => {
                        btn.closest('.composition-row').remove();
                        updateCompositionEmpty(form);
                    });
                });

                // Format ulang angka
                window.reformatNumberInputs(root);

                toggleInventoryPanel(form);
                toggleMinStockField(form);
                updateVariantEmpty(form);
                updateCompositionEmpty(form);
            };

            function toggleInventoryPanel(form) {
                const kind = form.querySelector('#field_product_kind')?.value;
                const isMenu = kind === 'menu';
                const trackStock = form.querySelector('#field_track_stock');
                const compositionSection = form.querySelector('#compositionSection');
                const prepGroup = form.querySelector('#preparationTimeGroup');

                if (compositionSection) {
                    compositionSection.style.display = (isMenu && trackStock?.checked) ? 'block' : 'none';
                }
                if (prepGroup) prepGroup.style.display = isMenu ? '' : 'none';
            }

            function toggleMinStockField(form) {
                const kind = form.querySelector('#field_product_kind')?.value;
                const minStockGroup = form.querySelector('#minStockGroup');
                const minStockField = form.querySelector('#field_min_stock');
                if (!kind || !minStockGroup || !minStockField) return;

                const isService = kind === 'service';
                minStockGroup.style.display = isService ? 'none' : '';
                minStockField.disabled = isService;
                if (isService) minStockField.value = 0;
            }

            /* ================= COMPOSITION / BOM ================= */
            function updateCompositionEmpty(form) {
                const list = form.querySelector('#compositionList');
                const empty = form.querySelector('#compositionEmpty');
                if (!list || !empty) return;
                const rows = list.querySelectorAll('.composition-row');
                empty.style.display = rows.length === 0 ? 'flex' : 'none';
            }

            function inventoryOptionsHtml(selectedId = '') {
                let html = `<option value="">Pilih Inventory</option>`;
                INVENTORY_ITEMS.forEach((item) => {
                    const sel = String(item.id) === String(selectedId) ? 'selected' : '';
                    html +=
                        `<option value="${item.id}" data-unit="${item.unit_name ?? ''}" ${sel}>${escapeHtml(item.name)}</option>`;
                });
                return html;
            }

            function addCompositionRow(form, data = {}) {
                const list = form.querySelector('#compositionList');
                if (!list) return;

                const index = list.querySelectorAll('.composition-row').length;
                const row = document.createElement('div');
                row.className =
                    'composition-row grid grid-cols-1 sm:grid-cols-[minmax(0,1fr)_120px_40px] gap-3 items-start rounded-lg border border-surface-border bg-white p-3';
                row.innerHTML = `
                    <div class="min-w-0">
                        <label class="mb-1.5 block text-xs font-medium text-ink-muted">Bahan / Inventory</label>
                        <select name="inventory_items[${index}][inventory_item_id]"
                            class="inventory-select w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                            ${inventoryOptionsHtml(data.inventory_item_id ?? '')}
                        </select>
                        <div class="mt-2 text-xs text-ink-muted">Satuan: <span class="unit-name font-medium text-ink">-</span></div>
                    </div>
                    <div class="min-w-0">
                        <label class="mb-1.5 block text-xs font-medium text-ink-muted">Jumlah</label>
                        <input type="number" name="inventory_items[${index}][quantity]"
                            class="composition-quantity w-full rounded-lg border border-surface-border bg-white px-3 py-2.5 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                            value="${data.quantity ?? ''}" min="0" step="any" placeholder="Jumlah">
                    </div>
                    <div class="flex justify-end sm:pt-6">
                        <button type="button"
                            class="remove-composition-btn inline-flex h-10 w-10 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>
                            </svg>
                        </button>
                    </div>
                `;
                list.appendChild(row);

                const select = row.querySelector('.inventory-select');
                const unitName = row.querySelector('.unit-name');
                const removeBtn = row.querySelector('.remove-composition-btn');

                const updateUnit = () => {
                    const opt = select.options[select.selectedIndex];
                    unitName.textContent = opt?.dataset.unit || '-';
                };
                select.addEventListener('change', updateUnit);
                removeBtn.addEventListener('click', () => {
                    row.remove();
                    updateCompositionEmpty(form);
                });

                updateUnit();
                updateCompositionEmpty(form);
            }

            /* ================= VARIANTS ================= */
            function updateVariantEmpty(form) {
                const list = form.querySelector('#variantList');
                const empty = form.querySelector('#variantEmpty');
                if (!list || !empty) return;
                const rows = list.querySelectorAll('.variant-row');
                empty.classList.toggle('hidden', rows.length > 0);
                empty.classList.toggle('flex', rows.length === 0);
            }

            function variantRowHtml(v = {}, i) {
                return `
                    <div class="variant-row grid grid-cols-1 gap-2 rounded-lg border border-surface-border bg-white p-3 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)_120px_40px] sm:items-start">
                        <input type="hidden" name="variants[${i}][id]" value="${escapeHtml(v.id ?? '')}">
                        <div>
                            <label class="mb-1 block text-xs font-medium text-ink-muted">Nama Pilihan</label>
                            <input type="text" name="variants[${i}][name]" value="${escapeHtml(v.name ?? '')}"
                                placeholder="Contoh: Regular, Large"
                                class="variant-name w-full rounded-lg border border-surface-border bg-white px-3 py-2 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-ink-muted">Kode</label>
                            <input type="text" name="variants[${i}][sku]" value="${escapeHtml(v.sku ?? '')}"
                                placeholder="Contoh: RGL-01"
                                class="w-full rounded-lg border border-surface-border bg-white px-3 py-2 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        </div>
                        <div>
                            <label class="mb-1 block text-xs font-medium text-ink-muted">Tambahan Harga</label>
                            <input type="text" name="variants[${i}][price_adjustment]" value="${Number(v.price_adjustment ?? 0)}"
                                placeholder="0" data-number-format inputmode="numeric" autocomplete="off"
                                class="w-full rounded-lg border border-surface-border bg-white px-3 py-2 text-sm outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        </div>
                        <div class="flex justify-end sm:pt-4">
                            <button type="button"
                                class="remove-variant-btn inline-flex h-10 w-10 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6M10 11v5M14 11v5"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                `;
            }

            function addVariantRow(form) {
                const list = form.querySelector('#variantList');
                if (!list) return;
                const i = list.querySelectorAll('.variant-row').length;
                list.insertAdjacentHTML('beforeend', variantRowHtml({}, i));
                const last = list.querySelector('.variant-row:last-child');
                last.querySelector('.remove-variant-btn').addEventListener('click', () => {
                    last.remove();
                    updateVariantEmpty(form);
                });
                updateVariantEmpty(form);
            }

            /* ================= IMAGE UPLOAD ================= */
            function bindImageUpload(form) {
                const area = form.querySelector('#imageUploadArea');
                const input = form.querySelector('#field_image_url');
                const preview = form.querySelector('#imagePreview');
                const previewWrapper = form.querySelector('#imagePreviewWrapper');
                const uploadContent = form.querySelector('.image-upload-content');
                const removeBtn = form.querySelector('#removeImage');

                if (!area || !input) return;

                area.addEventListener('click', (e) => {
                    if (e.target.closest('.image-remove')) return;
                    input.click();
                });

                input.addEventListener('change', () => {
                    const file = input.files[0];
                    if (file) showImagePreview(preview, previewWrapper, uploadContent, file);
                });

                removeBtn?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    input.value = '';
                    if (preview) {
                        preview.removeAttribute('src');
                        preview.style.display = 'none';
                    }
                    previewWrapper?.classList.add('hidden');
                    uploadContent?.classList.remove('hidden');
                });

                area.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    area.classList.add('dragover');
                });
                area.addEventListener('dragleave', () => area.classList.remove('dragover'));
                area.addEventListener('drop', (e) => {
                    e.preventDefault();
                    area.classList.remove('dragover');
                    const file = e.dataTransfer.files[0];
                    if (!file) return;
                    const dt = new DataTransfer();
                    dt.items.add(file);
                    input.files = dt.files;
                    showImagePreview(preview, previewWrapper, uploadContent, file);
                });
            }

            function showImagePreview(preview, wrapper, uploadContent, file) {
                if (!file) return;
                const allowed = ['image/jpeg', 'image/png', 'image/webp'];
                if (!allowed.includes(file.type)) {
                    showToast({
                        type: 'error',
                        title: 'Format Tidak Didukung',
                        message: 'Format harus JPG, PNG, atau WEBP.',
                    });
                    return;
                }
                if (file.size > 2 * 1024 * 1024) {
                    showToast({
                        type: 'error',
                        title: 'Ukuran Terlalu Besar',
                        message: 'Ukuran file maksimal 2MB.',
                    });
                    return;
                }

                const reader = new FileReader();
                reader.onload = (ev) => {
                    if (!preview) return;
                    preview.src = ev.target.result;
                    preview.style.display = '';
                    wrapper?.classList.remove('hidden');
                    uploadContent?.classList.add('hidden');
                };
                reader.readAsDataURL(file);
            }

            /* ================= ACTIONS ================= */
            window.ACTIONS['open-edit-product'] = (btn, id) => {
                window.closeAsyncDrawer();
                setTimeout(() => window.openAsyncModal(`/product/${id}/edit`), 200);
            };

            window.ACTIONS['add-variant'] = (btn) => {
                const form = btn.closest('form');
                if (form) addVariantRow(form);
            };

            window.ACTIONS['remove-variant'] = (btn) => {
                btn.closest('.variant-row')?.remove();
                const form = btn.closest('form');
                if (form) updateVariantEmpty(form);
            };

            window.ACTIONS['add-composition'] = (btn) => {
                const form = btn.closest('form');
                if (form) addCompositionRow(form);
            };

            window.ACTIONS['remove-composition'] = (btn) => {
                btn.closest('.composition-row')?.remove();
                const form = btn.closest('form');
                if (form) updateCompositionEmpty(form);
            };

            window.ACTIONS['category-edit'] = (btn, id) => {
                const text = document.querySelector(`[data-category-text="${id}"]`);
                const input = document.querySelector(`[data-category-input="${id}"]`);
                const actions = document.querySelector(`[data-category-actions="${id}"]`);
                const editAct = document.querySelector(`[data-category-actions-edit="${id}"]`);

                text?.classList.add('hidden');
                input?.classList.remove('hidden');
                actions?.classList.add('hidden');
                editAct?.classList.remove('hidden');
                editAct?.classList.add('flex');
                input?.focus();
                input?.select();
            };

            window.ACTIONS['category-cancel'] = (btn, id) => {
                const text = document.querySelector(`[data-category-text="${id}"]`);
                const input = document.querySelector(`[data-category-input="${id}"]`);
                const actions = document.querySelector(`[data-category-actions="${id}"]`);
                const editAct = document.querySelector(`[data-category-actions-edit="${id}"]`);

                input?.classList.add('hidden');
                text?.classList.remove('hidden');
                if (input && text) input.value = text.innerText.trim();
                actions?.classList.remove('hidden');
                editAct?.classList.add('hidden');
                editAct?.classList.remove('flex');
            };

            window.ACTIONS['category-save'] = async (btn, id) => {
                const text = document.querySelector(`[data-category-text="${id}"]`);
                const input = document.querySelector(`[data-category-input="${id}"]`);
                if (!text || !input) return;

                const newName = input.value.trim();
                const oldName = text.innerText.trim();
                if (!newName) {
                    input.focus();
                    return;
                }
                if (newName === oldName) {
                    window.ACTIONS['category-cancel'](btn, id);
                    return;
                }

                const ok = await window.confirmSubmit({
                    dataset: {
                        confirm: 'Apakah Anda yakin ingin mengubah nama kategori ini?'
                    }
                });
                if (!ok) return;

                const token = document.querySelector('meta[name="csrf-token"]')?.content ||
                    document.querySelector('input[name="_token"]')?.value || '';

                const body = new URLSearchParams();
                body.append('_method', 'PATCH');
                body.append('_token', token);
                body.append('name', newName);

                const res = await fetch(`/category/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body,
                    redirect: 'manual',
                });

                if (res.type === 'opaqueredirect' || res.redirected || res.status === 302 || res.ok) {
                    window.location.reload();
                }
            };

            /* ============ MODIFIER ============ */
            window.ACTIONS['modifier-edit'] = (btn, id) => {
                document.querySelector(`[data-modifier-edit-form="${id}"]`)?.classList.remove('hidden');
            };

            window.ACTIONS['modifier-edit-cancel'] = (btn, id) => {
                document.querySelector(`[data-modifier-edit-form="${id}"]`)?.classList.add('hidden');
            };

            window.ACTIONS['modifier-option-add'] = (btn, groupId) => {
                const form = document.querySelector(`[data-modifier-option-form="${groupId}"]`);
                if (!form) return;

                // reset ke mode tambah
                form.action = `/product/modifier-groups/${groupId}/options`;
                form.querySelector('[data-option-method]').value = 'POST';
                form.querySelector('[data-option-id]').value = '';
                form.querySelector('[data-option-name]').value = '';
                form.querySelector('[data-option-price]').value = 0;
                form.querySelector('[data-option-submit-label]').textContent = 'Tambah';

                form.classList.remove('hidden');
                form.querySelector('[data-option-name]')?.focus();
            };

            window.ACTIONS['modifier-option-edit'] = (btn, optionId, scope) => {
                const groupId = btn.dataset.group;
                const form = document.querySelector(`[data-modifier-option-form="${groupId}"]`);
                if (!form) return;

                // mode edit
                form.action = `/product/modifier-options/${optionId}`;
                form.querySelector('[data-option-method]').value = 'PUT';
                form.querySelector('[data-option-id]').value = optionId;
                form.querySelector('[data-option-name]').value = btn.dataset.name || '';
                form.querySelector('[data-option-price]').value = btn.dataset.price || 0;
                form.querySelector('[data-option-submit-label]').textContent = 'Simpan Perubahan';

                form.classList.remove('hidden');
                form.querySelector('[data-option-name]')?.focus();
            };

            window.ACTIONS['modifier-option-cancel'] = (btn, groupId) => {
                const form = document.querySelector(`[data-modifier-option-form="${groupId}"]`);
                if (!form) return;

                form.classList.add('hidden');
                form.reset();
                form.querySelector('[data-option-method]').value = 'POST';
                form.querySelector('[data-option-id]').value = '';
                form.querySelector('[data-option-submit-label]').textContent = 'Tambah';
            };

            /* ============ VARIANT OVERVIEW ============ */
            window.ACTIONS['open-edit-product'] = (btn, id) => {
                window.closeAsyncModal();
                window.closeAsyncDrawer();
                setTimeout(() => window.openAsyncModal(`/product/${id}/edit`), 200);
            };
        })();
    </script>
@endpush
