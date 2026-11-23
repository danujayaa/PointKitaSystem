<div id="optionModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-ink-main/50 p-3 backdrop-blur-sm sm:p-5">

    <div
        class="my-auto flex max-h-[92vh] w-full max-w-md flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-2xl">

        {{-- HEADER --}}
        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-surface-border px-5 py-4">
            <div class="min-w-0">
                <h3 id="optionModalTitle" class="text-base font-bold text-ink-main">Pilih Varian</h3>
                <p id="optionModalSub" class="mt-1 text-sm text-ink-muted">Rp 0</p>
            </div>
            <button type="button" onclick="closeOptionModal()"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-ivory">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        {{-- BODY --}}
        <div id="optionModalBody" class="min-h-0 flex-1 space-y-4 overflow-y-auto px-5 py-4">
            {{-- diisi JS --}}
        </div>

        {{-- FOOTER --}}
        <div class="flex shrink-0 flex-col gap-3 border-t border-surface-border bg-surface-ivory/70 px-5 py-4">
            <div class="flex items-center justify-between">
                <span class="text-sm text-ink-muted">Total</span>
                <span id="optionModalTotal" class="text-lg font-bold text-brand-800">Rp 0</span>
            </div>

            <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                <button type="button" onclick="closeOptionModal()"
                    class="rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                    Batal
                </button>
                <button type="button" id="optionModalConfirm" onclick="confirmAddToCart()"
                    class="rounded-lg bg-brand-800 px-5 py-2.5 text-sm font-bold text-white hover:bg-brand-900 disabled:cursor-not-allowed disabled:opacity-60">
                    Tambah ke Keranjang
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        let CURRENT_OPTION_PRODUCT = null;
        let CURRENT_OPTION_STATE = null;

        function openOptionModal(product) {
            CURRENT_OPTION_PRODUCT = product;
            CURRENT_OPTION_STATE = {
                variant_id: null,
                variant_name: null,
                variant_adjustment: 0,
                modifier_option_ids: [],
                modifier_total: 0,
            };

            renderOptionModal();

            const modal = document.getElementById('optionModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeOptionModal() {
            const modal = document.getElementById('optionModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
            CURRENT_OPTION_PRODUCT = null;
            CURRENT_OPTION_STATE = null;
        }

        function renderOptionModal() {
            const p = CURRENT_OPTION_PRODUCT;
            if (!p || !CURRENT_OPTION_STATE) return;

            const currentNotes = document.getElementById('optionModalNotes')?.value ?? '';
            document.getElementById('optionModalTitle').textContent = p.name;
            document.getElementById('optionModalSub').textContent = formatRupiah(p.price);

            let html = '';

            // === VARIAN ===
            if (p.has_variants && Array.isArray(p.variants) && p.variants.length) {
                html += `
                    <div>
                        <p class="mb-2 text-sm font-semibold text-ink-main">
                            Pilihan Ukuran / Rasa <span class="text-red-600">*</span>
                        </p>
                        <div class="space-y-1">
                            ${p.variants.map(v => {
                                const checked = CURRENT_OPTION_STATE.variant_id === v.id;
                                return `
                                        <label class="flex cursor-pointer items-center gap-2 rounded-lg border p-2.5 transition ${checked ? 'border-brand-500 bg-brand-50' : 'border-surface-border bg-white hover:bg-surface-ivory'}">
                                            <input type="radio" name="opt_variant" value="${v.id}"
                                                ${checked ? 'checked' : ''}
                                                onchange="selectVariant('${v.id}')"
                                                class="h-4 w-4 accent-brand-800">
                                            <span class="flex-1 text-sm font-medium text-ink-main">${escapeHtml(v.name)}</span>
                                            <span class="text-xs ${Number(v.price_adjustment) > 0 ? 'font-semibold text-brand-800' : 'text-ink-subtle'}">
                                                ${Number(v.price_adjustment) > 0 ? '+ ' + formatRupiah(v.price_adjustment) : 'Rp 0'}
                                            </span>
                                        </label>
                                    `;
                            }).join('')}
                        </div>
                    </div>
                `;
            }

            // === MODIFIER ===
            if (p.has_modifiers && Array.isArray(p.modifier_groups) && p.modifier_groups.length) {
                p.modifier_groups.forEach((group, gi) => {
                    const selected = CURRENT_OPTION_STATE.modifier_option_ids.filter(id =>
                        group.options.some(o => o.id === id)
                    );

                    const isSingleChoice = group.max_selection === 1;
                    const isRequired = group.is_required && group.min_selection > 0;

                    let hint = '';
                    if (isRequired) {
                        hint = isSingleChoice ?
                            'wajib pilih 1' :
                            `wajib pilih min. ${group.min_selection}`;
                    } else {
                        hint = isSingleChoice ? 'opsional' : `boleh pilih 0–${group.max_selection}`;
                    }

                    html += `
                        <div>
                            <p class="mb-2 text-sm font-semibold text-ink-main">
                                ${escapeHtml(group.name)}
                                ${isRequired ? '<span class="text-red-600">*</span>' : ''}
                                <span class="text-xs font-normal text-ink-subtle">(${hint})</span>
                            </p>
                            <div class="space-y-1">
                                ${group.options.map(opt => {
                                    const checked = CURRENT_OPTION_STATE.modifier_option_ids.includes(opt.id);
                                    const inputType = isSingleChoice ? 'radio' : 'checkbox';

                                    return `
                                            <label class="flex cursor-pointer items-center gap-2 rounded-lg border p-2.5 transition ${checked ? 'border-brand-500 bg-brand-50' : 'border-surface-border bg-white hover:bg-surface-ivory'}">
                                                <input type="${inputType}"
                                                    name="opt_group_${gi}"
                                                    value="${opt.id}"
                                                    ${checked ? 'checked' : ''}
                                                    onchange="toggleModifierOption('${group.id}', '${opt.id}')"
                                                    class="h-4 w-4 accent-brand-800">
                                                <span class="flex-1 text-sm font-medium text-ink-main">${escapeHtml(opt.name)}</span>
                                                <span class="text-xs ${Number(opt.price) > 0 ? 'font-semibold text-brand-800' : 'text-ink-subtle'}">
                                                    ${Number(opt.price) > 0 ? '+ ' + formatRupiah(opt.price) : 'Rp 0'}
                                                </span>
                                            </label>
                                        `;
                                }).join('')}
                            </div>
                        </div>
                    `;
                });
            }

            // Catatan
            html += `
                <div>
                    <label class="mb-2 block text-sm font-semibold text-ink-main">Catatan (opsional)</label>
                    <textarea id="optionModalNotes" rows="2" maxlength="200"
                        class="w-full resize-y rounded-lg border border-surface-border bg-white px-3 py-2 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100"
                        placeholder="Contoh: tanpa es, saus pisah"></textarea>
                </div>
            `;

            document.getElementById('optionModalBody').innerHTML = html;

            const notesField = document.getElementById('optionModalNotes');
            if (notesField) notesField.value = currentNotes;

            updateOptionModalTotal();
            validateOptionModal();
        }

        function selectVariant(variantId) {
            const p = CURRENT_OPTION_PRODUCT;
            if (!p || !CURRENT_OPTION_STATE) return;

            const v = p.variants.find(x => x.id === variantId);
            if (!v) return;

            CURRENT_OPTION_STATE.variant_id = variantId;
            CURRENT_OPTION_STATE.variant_name = v.name;
            CURRENT_OPTION_STATE.variant_adjustment = Number(v.price_adjustment);

            // Re-render untuk update highlight
            renderOptionModal();
        }

        function toggleModifierOption(groupId, optionId) {
            const p = CURRENT_OPTION_PRODUCT;
            if (!p || !CURRENT_OPTION_STATE) return;

            const group = p.modifier_groups.find(g => g.id === groupId);
            if (!group) return;

            const opt = group.options.find(o => o.id === optionId);
            if (!opt) return;

            let ids = [...CURRENT_OPTION_STATE.modifier_option_ids];
            const isSingleChoice = group.max_selection === 1;

            if (isSingleChoice) {
                // Radio: uncheck yang lain dalam grup, toggle yang diklik
                const groupOptionIds = group.options.map(o => o.id);
                ids = ids.filter(id => !groupOptionIds.includes(id));

                if (!CURRENT_OPTION_STATE.modifier_option_ids.includes(optionId)) {
                    ids.push(optionId);
                }
            } else {
                // Checkbox: toggle
                if (ids.includes(optionId)) {
                    ids = ids.filter(id => id !== optionId);
                } else {
                    // Cek max_selection
                    const currentInGroup = ids.filter(id => group.options.some(o => o.id === id)).length;
                    if (currentInGroup >= group.max_selection) {
                        alert(`Maksimal ${group.max_selection} pilihan untuk "${group.name}".`);
                        return;
                    }
                    ids.push(optionId);
                }
            }

            CURRENT_OPTION_STATE.modifier_option_ids = ids;

            // Hitung total modifier
            let total = 0;
            ids.forEach(id => {
                p.modifier_groups.forEach(g => {
                    const o = g.options.find(x => x.id === id);
                    if (o) total += Number(o.price);
                });
            });
            CURRENT_OPTION_STATE.modifier_total = total;

            renderOptionModal();
        }

        function updateOptionModalTotal() {
            const p = CURRENT_OPTION_PRODUCT;
            if (!p || !CURRENT_OPTION_STATE) return;

            const total = Number(p.price) +
                Number(CURRENT_OPTION_STATE.variant_adjustment) +
                Number(CURRENT_OPTION_STATE.modifier_total);

            document.getElementById('optionModalTotal').textContent = formatRupiah(total);
        }

        function validateOptionModal() {
            const p = CURRENT_OPTION_PRODUCT;
            const btn = document.getElementById('optionModalConfirm');

            if (!p || !CURRENT_OPTION_STATE) {
                if (btn) btn.disabled = true;
                return;
            }

            let valid = true;

            // Varian wajib
            if (p.has_variants && !CURRENT_OPTION_STATE.variant_id) {
                valid = false;
            }

            // Modifier wajib per grup
            (p.modifier_groups || []).forEach(group => {
                if (!group.is_required) return;

                const selected = CURRENT_OPTION_STATE.modifier_option_ids.filter(id =>
                    group.options.some(o => o.id === id)
                );

                if (selected.length < group.min_selection) {
                    valid = false;
                }
            });

            if (btn) btn.disabled = !valid;
        }

        function confirmAddToCart() {
            const p = CURRENT_OPTION_PRODUCT;
            if (!p || !CURRENT_OPTION_STATE) return;

            // Validasi ulang
            if (p.has_variants && !CURRENT_OPTION_STATE.variant_id) {
                showToast({
                    type: 'warning',
                    title: 'Pilih Varian',
                    message: 'Pilih ukuran/rasa dulu.',
                });
                return;
            }

            for (const group of (p.modifier_groups || [])) {
                if (!group.is_required) continue;

                const selected = CURRENT_OPTION_STATE.modifier_option_ids.filter(id =>
                    group.options.some(o => o.id === id)
                );

                if (selected.length < group.min_selection) {
                    alert(`"${group.name}" wajib dipilih minimal ${group.min_selection}.`);
                    return;
                }
            }

            const notes = document.getElementById('optionModalNotes')?.value.trim() || null;

            addToCartDirect(
                p,
                CURRENT_OPTION_STATE.variant_id,
                CURRENT_OPTION_STATE.modifier_option_ids,
                CURRENT_OPTION_STATE.variant_name,
                CURRENT_OPTION_STATE.variant_adjustment,
                CURRENT_OPTION_STATE.modifier_total,
                notes
            );

            closeOptionModal();
        }

        function makeCartKey(productId, variantId, modifierIds, notes) {
            const mods = [...(modifierIds ?? [])].sort().join(',');
            const noteKey = notes ? '::' + notes : '';
            return `${productId}::${variantId ?? 'none'}::${mods}${noteKey}`;
        }

        function addToCartDirect(product, variantId, modifierIds, variantName, variantAdjustment, modifierTotal, notes) {
            const key = makeCartKey(product.id, variantId, modifierIds, notes);

            const price = Number(product.price) +
                Number(variantAdjustment ?? 0) +
                Number(modifierTotal ?? 0);

            // Nama tampil
            const parts = [product.name];
            if (variantName) parts.push(variantName);
            if (modifierIds?.length) {
                const modNames = modifierIds.map(id => {
                    return (product.modifier_groups || [])
                        .flatMap(g => g.options)
                        .find(o => o.id === id)?.name;
                }).filter(Boolean);
                if (modNames.length) parts.push(modNames.join(', '));
            }

            const displayName = parts.join(' · ');

            // Kalau sudah ada → tambah qty
            if (cart[key]) {
                const newQty = Number(cart[key].qty) + 1;

                if (product.product_kind !== 'service' && product.track_stock &&
                    newQty > Number(product.stock || 0)) {
                    showToast({
                        type: 'warning',
                        title: 'Stok Tidak Cukup',
                        message: 'Jumlah melebihi stok.',
                    });
                    return;
                }

                cart[key].qty = newQty;
                renderCart();
                return;
            }

            // Cek stok
            if (product.product_kind !== 'service' && product.track_stock &&
                Number(product.stock) <= 0) {
                showToast({
                    type: 'warning',
                    title: 'Stok Habis',
                    message: 'Produk ini tidak dapat ditambahkan karena stok habis.',
                });
                return;
            }

            cart[key] = {
                cart_key: key,
                product_id: product.id,
                product_variant_id: variantId ?? null,
                variant_name: variantName ?? null,
                variant_adjustment: Number(variantAdjustment ?? 0),
                modifier_option_ids: modifierIds ?? [],
                modifier_total: Number(modifierTotal ?? 0),
                notes: notes ?? null,
                name: displayName,
                base_name: product.name,
                base_price: Number(product.price),
                price: price,
                qty: 1,
                image_url: product.image_url,
                stock: product.stock,
                track_stock: product.track_stock,
                product_kind: product.product_kind,
            };

            renderCart();
        }
    </script>
@endpush
