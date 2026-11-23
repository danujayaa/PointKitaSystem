<div id="tablePickerModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center overflow-y-auto bg-ink-main/50 p-3 backdrop-blur-sm sm:p-5">

    <div
        class="my-auto flex max-h-[92vh] w-full max-w-2xl flex-col overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-2xl">

        {{-- HEADER --}}
        <div class="flex shrink-0 items-start justify-between gap-3 border-b border-surface-border px-5 py-4">
            <div class="min-w-0">
                <h3 class="text-base font-bold text-ink-main">Pilih Meja</h3>
                <p class="mt-1 text-xs text-ink-muted">
                    Pilih meja yang akan ditempati pelanggan. Hanya meja kosong yang tampil.
                </p>
            </div>
            <button type="button" onclick="closeTablePicker()"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-ivory">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
        </div>

        {{-- FILTER AREA --}}
        <div class="flex shrink-0 gap-2 overflow-x-auto border-b border-surface-border px-5 py-3">
            <button type="button" data-area="" onclick="filterTableArea(null, this)"
                class="table-area-tab shrink-0 rounded-lg border border-brand-800 bg-brand-800 px-3 py-1.5 text-xs font-semibold text-white">
                Semua Area
            </button>
            @foreach ($areas as $area)
                <button type="button" data-area="{{ $area->id }}"
                    onclick="filterTableArea('{{ $area->id }}', this)"
                    class="table-area-tab shrink-0 rounded-lg border border-surface-border bg-white px-3 py-1.5 text-xs font-medium text-ink-muted hover:border-brand-300 hover:bg-brand-9000">
                    {{ $area->name }}
                </button>
            @endforeach
        </div>

        {{-- GRID MEJA --}}
        <div id="tableGrid" class="min-h-0 flex-1 overflow-y-auto p-5">
            {{-- diisi JS --}}
        </div>

        {{-- FOOTER --}}
        <div class="flex shrink-0 justify-end border-t border-surface-border bg-surface-ivory/70 px-5 py-4">
            <button type="button" onclick="closeTablePicker()"
                class="rounded-lg border border-surface-border bg-white px-4 py-2.5 text-sm font-semibold text-ink-muted hover:bg-surface-subtle">
                Batal
            </button>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        /* -------------------------------------------------------------------------- */
        /* MEJA                                                                       */
        /* -------------------------------------------------------------------------- */
        function setOrderType(type) {
            if (!usesTable) return;

            orderType = type;

            const buttons = document.querySelectorAll('.order-type-btn');
            const infoBar = document.getElementById('selectedTableInfo');

            // === RESET SEMUA TOMBOL — hapus semua class state ===
            buttons.forEach(btn => {
                btn.classList.remove(
                    'border-brand-800',
                    'bg-brand-800',
                    'text-white',
                    'border-surface-border',
                    'bg-white',
                    'text-ink-muted'
                );
            });

            buttons.forEach(btn => {
                if (btn.dataset.orderType === type) {
                    btn.classList.add('border-brand-800', 'bg-brand-800', 'text-white');
                } else {
                    btn.classList.add('border-surface-border', 'bg-white', 'text-ink-muted');
                }
            });

            if (infoBar) {
                if (type === 'takeaway') {
                    infoBar.classList.add('hidden');
                } else {
                    infoBar.classList.remove('hidden');
                }
            }

            if (type === 'takeaway') {
                clearSelectedTable();
            }
        }

        function openTablePicker() {
            renderTableGrid();
            const modal = document.getElementById('tablePickerModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.classList.add('overflow-hidden');
        }

        function closeTablePicker() {
            const modal = document.getElementById('tablePickerModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.classList.remove('overflow-hidden');
        }

        function filterTableArea(areaId, button) {
            activeTableAreaId = areaId === null || areaId === '' ? null : String(areaId);

            document.querySelectorAll('.table-area-tab').forEach(tab => {
                tab.classList.remove('border-brand-800', 'bg-brand-800', 'text-white', 'font-semibold');
                tab.classList.add('border-surface-border', 'bg-white', 'text-ink-muted', 'font-medium');
            });

            if (button) {
                button.classList.remove('border-surface-border', 'bg-white', 'text-ink-muted', 'font-medium');
                button.classList.add('border-brand-800', 'bg-brand-800', 'text-white', 'font-semibold');
            }

            renderTableGrid();
        }

        function renderTableGrid() {
            const grid = document.getElementById('tableGrid');
            if (!grid) return;

            const available = tables.filter(t =>
                t.status === 'available' &&
                (activeTableAreaId === null || String(t.dining_area_id) === activeTableAreaId)
            );

            if (!available.length) {
                grid.innerHTML = `
                    <div class="flex flex-col items-center justify-center py-12 text-center">
                        <p class="text-sm font-semibold text-ink-main">Tidak ada meja tersedia</p>
                        <p class="mt-1 text-xs text-ink-muted">Semua meja di area ini sedang terpakai.</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = `
                <div class="grid grid-cols-3 gap-3 sm:grid-cols-4">
                    ${available.map(t => `
                            <button type="button" onclick="selectTable('${t.id}')"
                                class="flex flex-col items-center justify-center gap-1 rounded-xl border border-surface-border bg-white p-4 transition hover:border-brand-400 hover:bg-brand-50">
                                <svg class="h-8 w-8 text-brand-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M4 10h16M6 10v10M18 10v10M4 6h16v4H4z" />
                                </svg>
                                <span class="text-sm font-bold text-ink-main">${escapeHtml(t.table_number)}</span>
                                <span class="text-xs text-ink-muted">${t.capacity} org</span>
                            </button>
                        `).join('')}
                </div>
            `;
        }

        function selectTable(tableId) {
            const table = tables.find(t => String(t.id) === String(tableId));
            if (!table) return;

            selectedTable = table;

            // Update UI
            const nameEl = document.getElementById('selectedTableName');
            const labelEl = document.getElementById('selectedTableLabel');
            const iconEl = document.getElementById('selectedTableIcon');
            const actionEl = document.getElementById('tableActionBtn');

            if (nameEl) {
                const areaName = table.area?.name ? ` · ${table.area.name}` : '';
                nameEl.textContent = `${table.table_number}${areaName} (${table.capacity} org)`;
            }

            if (labelEl) {
                labelEl.textContent = 'Meja Terpilih';
                labelEl.classList.remove('text-ink-muted');
                labelEl.classList.add('text-brand-800');
            }

            if (iconEl) {
                iconEl.classList.remove('bg-white', 'text-ink-muted');
                iconEl.classList.add('bg-white', 'text-brand-800');
            }

            if (actionEl) {
                actionEl.textContent = 'Ganti';
                actionEl.classList.remove('bg-brand-800', 'hover:bg-brand-900');
                actionEl.classList.add('bg-brand-800', 'text-brand-800', 'hover:bg-brand-900');
            }

            closeTablePicker();
        }

        function clearSelectedTable() {
            selectedTable = null;

            const nameEl   = document.getElementById('selectedTableName');
            const labelEl  = document.getElementById('selectedTableLabel');
            const iconEl   = document.getElementById('selectedTableIcon');
            const actionEl = document.getElementById('tableActionBtn');

            if (nameEl) {
                nameEl.textContent = 'Belum pilih meja';
            }

            if (labelEl) {
                labelEl.textContent = 'Meja';
                labelEl.classList.add('text-ink-muted');
                labelEl.classList.remove('text-brand-800');
            }

            if (iconEl) {
                iconEl.classList.add('text-ink-muted');
                iconEl.classList.remove('text-brand-800');
            }

            if (actionEl) {
                actionEl.textContent = 'Pilih Meja';
                actionEl.classList.add('bg-brand-800', 'hover:bg-brand-900');
                actionEl.classList.remove(
                    'bg-white',
                    'border',
                    'border-brand-200',
                    'text-brand-800',
                    'hover:bg-brand-50'
                );
            }
        }
    </script>
@endpush
