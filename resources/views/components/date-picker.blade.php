@props([
    'name' => 'date',
    'id' => null,
    'value' => null,
    'label' => 'Tanggal',
])

@php
    $id = $id ?? $name;
    $uid = $id . '_' . \Illuminate\Support\Str::random(6);
@endphp

{{--
    Reusable Date Picker (plain CSS, no Tailwind / no Alpine required)
    ----------------------------------------------------------------
    Usage:
        <x-date-picker name="date" />
        <x-date-picker name="date" :value="request('date')" label="Filter Tanggal" />

    Submitted value: hidden input named {{ $name }} with format "Y-m-d",
    so it binds straight to a date-castable column or a request('date') filter.
--}}

<div class="dtp" id="dtp-{{ $uid }}" data-uid="{{ $uid }}">
    <input type="hidden" name="{{ $name }}" id="{{ $id }}" class="dtp-hidden-input"
        value="{{ $value }}">

    <button type="button" class="dtp-trigger">
        <span class="dtp-trigger-value">
            <svg class="dtp-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="3" />
                <path d="M16 2v4M8 2v4M3 10h18" />
            </svg>
            <span
                class="dtp-display-date">{{ $value ? \Carbon\Carbon::parse($value)->translatedFormat('d M Y') : 'Pilih tanggal' }}</span>
        </span>
    </button>

    <div class="dtp-panel">
        <div class="dtp-panel-header">
            <button type="button" class="dtp-nav-btn" data-action="prev" aria-label="Bulan sebelumnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M15 6l-6 6 6 6" />
                </svg>
            </button>

            <div class="dtp-custom-select" data-type="month">
                <button type="button" class="dtp-custom-select-btn">
                    <span class="dtp-custom-select-value"></span>
                    <svg class="dtp-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <path d="M6 9l6 6 6-6" />
                    </svg>
                </button>
                <div class="dtp-custom-select-list"></div>
            </div>
            <div class="dtp-custom-select dtp-custom-select--year" data-type="year">
                <button type="button" class="dtp-custom-select-btn">
                    <span class="dtp-custom-select-value"></span>
                    <svg class="dtp-chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2.5">
                        <path d="M6 9l6 6 6-6" />
                    </svg>
                </button>
                <div class="dtp-custom-select-list"></div>
            </div>

            <button type="button" class="dtp-nav-btn" data-action="next" aria-label="Bulan berikutnya">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
                    <path d="M9 6l6 6-6 6" />
                </svg>
            </button>
        </div>

        <div class="dtp-weekdays">
            <span>Su</span><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span>
        </div>

        <div class="dtp-days-grid"></div>

        <div class="dtp-panel-footer">
            <button type="button" class="dtp-btn dtp-btn-secondary" data-action="today">Hari ini</button>
            <button type="button" class="dtp-btn dtp-btn-primary" data-action="done">Pilih</button>
        </div>
    </div>
</div>

@once
    @push('styles')
        <style>
            .dtp {
                position: relative;
                display: inline-block;
                width: 100%;
                max-width: 150px;
                font-family: inherit;
            }

            .dtp-trigger {
                width: 100%;
                display: flex;
                align-items: center;
                gap: 8px;
                background: #fff;
                border: 1px solid #E2E0D8;
                border-radius: 14px;
                padding: 10px 14px;
                cursor: pointer;
                font-size: 14px;
                color: #1e293b;
                position: relative;
                text-align: left;
            }

            .dtp-trigger:hover {
                border-color: #CACAC0;
            }

            .dtp-trigger:focus {
                outline: none;
                box-shadow: 0 0 0 4px #f5f5f5;
            }

            .dtp-trigger-value {
                display: flex;
                align-items: center;
                gap: 6px;
                flex: 1;
                font-weight: 600;
            }

            .dtp-icon {
                width: 16px;
                height: 16px;
                color: #3B6D11;
                flex-shrink: 0;
            }

            .dtp-icon-calendar {
                width: 20px;
                height: 20px;
                margin-left: auto;
            }

            .dtp-panel {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                z-index: 60;
                margin-top: 8px;
                width: 300px;
                max-width: 90vw;
                background: #fff;
                border: 1px solid #f1f5f9;
                border-radius: 20px;
                box-shadow: 0 20px 40px -12px rgba(79, 70, 229, 0.18);
                padding: 16px;
                box-sizing: border-box;
            }

            .dtp-panel.dtp-panel-open {
                display: block;
            }

            /* When there isn't enough room on the right, flip to align with the trigger's right edge */
            .dtp-panel--align-right {
                left: auto;
                right: 0;
            }

            /* When there isn't enough room below, open upward instead */
            .dtp-panel--align-top {
                top: auto;
                bottom: 100%;
                margin-top: 0;
                margin-bottom: 8px;
            }

            .dtp-panel-header {
                display: flex;
                align-items: center;
                gap: 6px;
                margin-bottom: 12px;
            }

            .dtp-nav-btn {
                width: 28px;
                height: 28px;
                border-radius: 999px;
                border: none;
                background: #EAF3DE;
                color: #639922;
                display: flex;
                align-items: center;
                justify-content: center;
                cursor: pointer;
                flex-shrink: 0;
            }

            .dtp-nav-btn:hover {
                background: #daedc1;
            }

            .dtp-nav-btn svg {
                width: 14px;
                height: 14px;
            }

            .dtp-custom-select {
                position: relative;
                flex: 1;
            }

            .dtp-custom-select--year {
                flex: 0 0 82px;
            }

            .dtp-custom-select-btn {
                width: 100%;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 6px;
                border: none;
                background: #EAF3DE;
                border-radius: 999px;
                padding: 6px 6px 6px 12px;
                font-size: 13px;
                font-weight: 600;
                color: #639922;
                cursor: pointer;
                transition: background .15s ease;
            }

            .dtp-custom-select-btn:hover {
                background: #daedc1;
            }

            .dtp-custom-select.dtp-custom-select-open .dtp-custom-select-btn {
                background: #EAF3DE;
                color: #639922;
                box-shadow: 0 0 0 2px #f5f5f5;
            }

            .dtp-chevron {
                width: 13px;
                height: 13px;
                color: #639922;
                flex-shrink: 0;
                transition: transform .15s ease, color .15s ease;
            }

            .dtp-custom-select.dtp-custom-select-open .dtp-chevron {
                transform: rotate(180deg);
                color: #639922;
            }

            .dtp-custom-select-list {
                display: none;
                position: absolute;
                top: calc(100% + 6px);
                left: 0;
                right: 0;
                z-index: 5;
                max-height: 190px;
                overflow-y: auto;
                background: #fff;
                border: 1px solid #eef2ff;
                border-radius: 14px;
                box-shadow: 0 16px 32px -10px rgba(79, 70, 229, 0.28);
                padding: 6px;
                opacity: 0;
                transform: translateY(-4px);
                transition: opacity .12s ease, transform .12s ease;
            }

            .dtp-custom-select.dtp-custom-select-open .dtp-custom-select-list {
                display: block;
                opacity: 1;
                transform: translateY(0);
            }

            .dtp-custom-select-list::-webkit-scrollbar {
                width: 6px;
            }

            .dtp-custom-select-list::-webkit-scrollbar-track {
                background: transparent;
            }

            .dtp-custom-select-list::-webkit-scrollbar-thumb {
                background: #e0e7ff;
                border-radius: 999px;
            }

            .dtp-custom-select-list::-webkit-scrollbar-thumb:hover {
                background: #c7d2fe;
            }

            .dtp-custom-option {
                display: block;
                width: 100%;
                text-align: left;
                border: none;
                background: transparent;
                border-radius: 9px;
                padding: 7px 10px;
                font-size: 13px;
                font-weight: 500;
                color: #334155;
                cursor: pointer;
            }

            .dtp-custom-option:hover {
                background: #f1f5f9;
            }

            .dtp-custom-option--active {
                background: #27500A;
                color: #fff;
                font-weight: 700;
            }

            .dtp-custom-option--active:hover {
                background: #27500A;
            }

            .dtp-weekdays {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                text-align: center;
                margin-bottom: 4px;
            }

            .dtp-weekdays span {
                font-size: 11px;
                font-weight: 600;
                color: #94a3b8;
            }

            .dtp-days-grid {
                display: grid;
                grid-template-columns: repeat(7, 1fr);
                row-gap: 4px;
            }

            .dtp-day {
                width: 32px;
                height: 32px;
                margin: 0 auto;
                border: none;
                background: transparent;
                border-radius: 999px;
                font-size: 13px;
                font-weight: 500;
                color: #334155;
                cursor: pointer;
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .dtp-day:hover:not(.dtp-day--muted) {
                background: #C8E29E;
            }

            .dtp-day--muted {
                color: #C8E29E;
                cursor: default;
            }

            .dtp-day--selected {
                background: #27500A;
                color: #fff;
            }

            .dtp-panel-footer {
                display: flex;
                gap: 10px;
                margin-top: 14px;
            }

            .dtp-btn {
                flex: 1;
                border: none;
                border-radius: 12px;
                padding: 10px;
                font-size: 13px;
                font-weight: 700;
                cursor: pointer;
            }

            .dtp-btn-secondary {
                color: #334155;
            }

            .dtp-btn-secondary:hover {
                background: #EEEDE8;
            }

            .dtp-btn-primary {
                background: #3B6D11;
                color: #fff;
            }

            .dtp-btn-primary:hover {
                opacity: .92;
            }
        </style>
    @endpush

    @push('scripts')
        <script>
            (function() {
                const MONTHS = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September',
                    'Oktober', 'November', 'Desember'
                ];

                function daysInMonth(year, month) {
                    return new Date(year, month + 1, 0).getDate();
                }

                function initDatePicker(root) {
                    const hiddenInput = root.querySelector('.dtp-hidden-input');
                    const trigger = root.querySelector('.dtp-trigger');
                    const panel = root.querySelector('.dtp-panel');
                    const monthSelectEl = root.querySelector('.dtp-custom-select[data-type="month"]');
                    const yearSelectEl = root.querySelector('.dtp-custom-select[data-type="year"]');
                    const daysGrid = root.querySelector('.dtp-days-grid');
                    const displayEl = root.querySelector('.dtp-display-date');

                    const initial = hiddenInput.value ? new Date(hiddenInput.value + 'T00:00:00') : new Date();
                    let selected = {
                        year: initial.getFullYear(),
                        month: initial.getMonth(),
                        day: initial.getDate()
                    };
                    let view = {
                        year: selected.year,
                        month: selected.month
                    };

                    const currentYear = new Date().getFullYear();
                    const years = [];
                    for (let y = currentYear - 80; y <= currentYear + 20; y++) years.push(y);

                    function buildCustomSelect(el, options, getValue, onPick) {
                        const btn = el.querySelector('.dtp-custom-select-btn');
                        const valueEl = el.querySelector('.dtp-custom-select-value');
                        const list = el.querySelector('.dtp-custom-select-list');

                        list.innerHTML = '';
                        options.forEach(opt => {
                            const optBtn = document.createElement('button');
                            optBtn.type = 'button';
                            optBtn.className = 'dtp-custom-option';
                            optBtn.textContent = opt.label;
                            optBtn.dataset.value = opt.value;
                            optBtn.addEventListener('click', (e) => {
                                e.stopPropagation();
                                onPick(opt.value);
                                closeAllCustomSelects();
                                syncCustomSelects();
                            });
                            list.appendChild(optBtn);
                        });

                        btn.addEventListener('click', (e) => {
                            e.stopPropagation();
                            const isOpen = el.classList.contains('dtp-custom-select-open');
                            closeAllCustomSelects();
                            if (!isOpen) {
                                el.classList.add('dtp-custom-select-open');
                                const active = list.querySelector('.dtp-custom-option--active');
                                if (active) active.scrollIntoView({
                                    block: 'center'
                                });
                            }
                        });

                        return {
                            valueEl,
                            list
                        };
                    }

                    function closeAllCustomSelects() {
                        root.querySelectorAll('.dtp-custom-select-open').forEach(el => el.classList.remove(
                            'dtp-custom-select-open'));
                    }

                    const monthUI = buildCustomSelect(
                        monthSelectEl,
                        MONTHS.map((m, i) => ({
                            value: i,
                            label: m
                        })),
                        () => {},
                        (val) => {
                            view.month = val;
                            render();
                        }
                    );
                    const yearUI = buildCustomSelect(
                        yearSelectEl,
                        years.map(y => ({
                            value: y,
                            label: y
                        })),
                        () => {},
                        (val) => {
                            view.year = val;
                            render();
                        }
                    );

                    function syncCustomSelects() {
                        monthUI.valueEl.textContent = MONTHS[view.month];
                        yearUI.valueEl.textContent = view.year;

                        monthUI.list.querySelectorAll('.dtp-custom-option').forEach(o => {
                            o.classList.toggle('dtp-custom-option--active', parseInt(o.dataset.value) === view
                                .month);
                        });
                        yearUI.list.querySelectorAll('.dtp-custom-option').forEach(o => {
                            o.classList.toggle('dtp-custom-option--active', parseInt(o.dataset.value) === view
                                .year);
                        });
                    }

                    function pad(n) {
                        return n.toString().padStart(2, '0');
                    }

                    function isoValue(d) {
                        return `${d.year}-${pad(d.month + 1)}-${pad(d.day)}`;
                    }

                    function formatDisplay(d) {
                        const date = new Date(d.year, d.month, d.day);
                        return date.toLocaleDateString('id-ID', {
                            day: '2-digit',
                            month: 'short',
                            year: 'numeric'
                        });
                    }

                    function syncHiddenInput() {
                        hiddenInput.value = isoValue(selected);
                        displayEl.textContent = formatDisplay(selected);
                        hiddenInput.dispatchEvent(new Event('change'));
                    }

                    function render() {
                        syncCustomSelects();

                        daysGrid.innerHTML = '';
                        const firstDayOfWeek = new Date(view.year, view.month, 1).getDay();
                        const totalDays = daysInMonth(view.year, view.month);
                        const prevMonthDays = daysInMonth(view.year, view.month - 1);

                        const cells = [];
                        for (let i = firstDayOfWeek - 1; i >= 0; i--) {
                            cells.push({
                                day: prevMonthDays - i,
                                muted: true
                            });
                        }
                        for (let d = 1; d <= totalDays; d++) {
                            cells.push({
                                day: d,
                                muted: false,
                                isSelected: selected.year === view.year && selected.month === view.month && selected
                                    .day === d,
                            });
                        }
                        let next = 1;
                        while (cells.length % 7 !== 0) {
                            cells.push({
                                day: next++,
                                muted: true
                            });
                        }

                        cells.forEach(cell => {
                            const btn = document.createElement('button');
                            btn.type = 'button';
                            btn.textContent = cell.day;
                            btn.className = 'dtp-day' + (cell.muted ? ' dtp-day--muted' : '') + (cell.isSelected ?
                                ' dtp-day--selected' : '');
                            if (!cell.muted) {
                                btn.addEventListener('click', () => {
                                    selected = {
                                        year: view.year,
                                        month: view.month,
                                        day: cell.day
                                    };
                                    syncHiddenInput();
                                    render();
                                });
                            } else {
                                btn.disabled = true;
                            }
                            daysGrid.appendChild(btn);
                        });
                    }

                    function positionPanel() {
                        // Reset first so measurements aren't skewed by a previous flip.
                        panel.classList.remove('dtp-panel--align-right', 'dtp-panel--align-top');

                        const triggerRect = trigger.getBoundingClientRect();
                        const panelWidth = panel.offsetWidth || 300;
                        const panelHeight = panel.offsetHeight || 380;
                        const margin = 8;

                        if (triggerRect.left + panelWidth > window.innerWidth - margin) {
                            panel.classList.add('dtp-panel--align-right');
                        }
                        if (triggerRect.bottom + panelHeight > window.innerHeight - margin) {
                            panel.classList.add('dtp-panel--align-top');
                        }
                    }

                    function openPanel() {
                        panel.classList.add('dtp-panel-open');
                        // Measure after it's visible so offsetWidth/offsetHeight are accurate.
                        positionPanel();
                    }

                    function closePanel() {
                        panel.classList.remove('dtp-panel-open');
                        closeAllCustomSelects();
                    }

                    trigger.addEventListener('click', (e) => {
                        e.stopPropagation();
                        const isOpen = panel.classList.contains('dtp-panel-open');
                        document.querySelectorAll('.dtp-panel-open').forEach(p => p.classList.remove(
                            'dtp-panel-open'));
                        if (!isOpen) openPanel();
                    });

                    window.addEventListener('resize', () => {
                        if (panel.classList.contains('dtp-panel-open')) positionPanel();
                    });

                    document.addEventListener('click', (e) => {
                        if (!root.contains(e.target)) closePanel();
                        if (!monthSelectEl.contains(e.target) && !yearSelectEl.contains(e.target))
                            closeAllCustomSelects();
                    });

                    root.querySelector('[data-action="prev"]').addEventListener('click', () => {
                        view.month--;
                        if (view.month < 0) {
                            view.month = 11;
                            view.year--;
                        }
                        render();
                    });
                    root.querySelector('[data-action="next"]').addEventListener('click', () => {
                        view.month++;
                        if (view.month > 11) {
                            view.month = 0;
                            view.year++;
                        }
                        render();
                    });

                    root.querySelector('[data-action="today"]').addEventListener('click', () => {
                        const now = new Date();
                        selected = {
                            year: now.getFullYear(),
                            month: now.getMonth(),
                            day: now.getDate()
                        };
                        view = {
                            year: selected.year,
                            month: selected.month
                        };
                        syncHiddenInput();
                        render();
                    });
                    root.querySelector('[data-action="done"]').addEventListener('click', () => {
                        syncHiddenInput();
                        closePanel();
                    });

                    if (hiddenInput.value) {
                        displayEl.textContent = formatDisplay(selected);
                    }

                    render();
                }

                function boot() {
                    document.querySelectorAll('.dtp').forEach(root => {
                        if (!root.dataset.dtpInit) {
                            root.dataset.dtpInit = '1';
                            initDatePicker(root);
                        }
                    });
                }

                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', boot);
                } else {
                    boot();
                }
            })
            ();
        </script>
    @endpush
@endonce
