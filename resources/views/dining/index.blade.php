@extends('layouts.app')

@section('title', 'Meja & Area')

@section('content')
    <div class="min-w-0 space-y-5">

        {{-- HEADER --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-ink-main sm:text-2xl">Meja & Area</h1>
                <p class="mt-1 text-sm text-ink-muted">Kelola area dan meja untuk layanan dine-in.</p>
            </div>
        </header>

        {{-- TABS --}}
        <div class="border-b border-surface-border">
            <nav class="flex gap-1" role="tablist">
                <a href="{{ route('dining.index', ['tab' => 'table']) }}"
                    class="inline-flex items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition
                    {{ $activeTab === 'table'
                        ? 'border-brand-800 text-brand-800'
                        : 'border-transparent text-ink-muted hover:text-ink-main' }}">
                    Meja
                    <span class="rounded-full bg-surface-ivory px-2 py-0.5 text-xs">
                        {{ $tables->count() }}
                    </span>
                </a>
                <a href="{{ route('dining.index', ['tab' => 'area']) }}"
                    class="inline-flex items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition
                    {{ $activeTab === 'area'
                        ? 'border-brand-800 text-brand-800'
                        : 'border-transparent text-ink-muted hover:text-ink-main' }}">
                    Area
                    <span class="rounded-full bg-surface-ivory px-2 py-0.5 text-xs">
                        {{ $areas->count() }}
                    </span>
                </a>
            </nav>
        </div>

        {{-- PANEL --}}
        <section class="rounded-2xl border border-surface-border bg-surface-card shadow-subtle">
            @if ($activeTab === 'table')
                {{-- HEADER TABEL --}}
                <div
                    class="flex flex-col gap-3 border-b border-surface-border p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                    <div>
                        <h2 class="text-base font-bold text-ink-main">Daftar Meja</h2>
                        <p class="mt-1 text-sm text-ink-muted">Meja yang tersedia untuk pelanggan dine-in.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2">
                        {{-- Filter area --}}
                        <form method="GET" action="{{ route('dining.index') }}" class="flex items-center gap-2">
                            <input type="hidden" name="tab" value="table">
                            <select name="area_id" onchange="this.form.submit()"
                                class="rounded-lg border border-surface-border bg-white px-3 py-2 text-sm text-ink-main outline-none focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                                <option value="">Semua area</option>
                                @foreach ($areas as $area)
                                    <option value="{{ $area->id }}" @selected((string) $selectedAreaId === (string) $area->id)>
                                        {{ $area->name }}
                                    </option>
                                @endforeach
                            </select>
                        </form>

                        @if ($canManageTableArea)
                            <button type="button" onclick="openAsyncModal('{{ route('dining.table.create') }}')"
                                class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M12 5v14M5 12h14" />
                                </svg>
                                Tambah Meja
                            </button>
                        @endif
                    </div>
                </div>

                {{-- TABEL --}}
                @if ($tables->count())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-surface-ivory/70">
                                <tr class="text-left text-xs uppercase tracking-wide text-ink-muted">
                                    <th class="px-5 py-3.5">Meja</th>
                                    <th class="px-4 py-3.5">Area</th>
                                    <th class="px-4 py-3.5">Kapasitas</th>
                                    <th class="px-4 py-3.5">Status</th>
                                    <th class="px-4 py-3.5">Urutan</th>
                                    @if ($canManageTableArea)
                                        <th class="px-5 py-3.5">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-border">
                                @foreach ($tables as $table)
                                    <tr class="hover:bg-surface-ivory/50">
                                        <td class="px-5 py-4 font-semibold text-ink-main">
                                            {{ $table->table_number }}
                                        </td>
                                        <td class="px-4 py-4 text-ink-muted">
                                            {{ $table->area?->name ?? '-' }}
                                        </td>
                                        <td class="px-4 py-4 text-ink-muted">
                                            {{ $table->capacity }} orang
                                        </td>
                                        <td class="px-4 py-4">
                                            @php
                                                $statusMap = [
                                                    'available' => [
                                                        'label' => 'Tersedia',
                                                        'classes' => 'bg-brand-50 text-brand-800',
                                                    ],
                                                    'occupied' => [
                                                        'label' => 'Dipakai',
                                                        'classes' => 'bg-amber-50 text-amber-800',
                                                    ],
                                                    'reserved' => [
                                                        'label' => 'Dipesan',
                                                        'classes' => 'bg-blue-50 text-blue-700',
                                                    ],
                                                    'cleaning' => [
                                                        'label' => 'Dibersihkan',
                                                        'classes' => 'bg-surface-subtle text-ink-muted',
                                                    ],
                                                ];
                                                $st = $statusMap[$table->status] ?? [
                                                    'label' => $table->status,
                                                    'classes' => 'bg-surface-subtle text-ink-muted',
                                                ];
                                            @endphp
                                            <span
                                                class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $st['classes'] }}">
                                                {{ $st['label'] }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-4 text-ink-muted">{{ $table->sort_order }}</td>
                                        @if ($canManageTableArea)    
                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-1">
                                                    <button type="button"
                                                        onclick="openAsyncModal('{{ route('dining.table.edit', $table->id) }}')"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-brand-50 hover:text-brand-800">
                                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6">
                                                            <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                                        </svg>
                                                    </button>

                                                    <button type="button" data-action="reset-table"
                                                        data-id="{{ $table->id }}" data-number="{{ $table->table_number }}"
                                                        title="Kosongkan meja (reset ke Tersedia)"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-amber-100 text-amber-600 hover:bg-amber-50">
                                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6">
                                                            <path d="M2 8a6 6 0 1 0 2-4.5" />
                                                            <polyline points="2,2 2,5 5,5" />
                                                        </svg>
                                                    </button>

                                                    <form action="{{ route('dining.table.destroy', $table->id) }}"
                                                        data-confirm="Nonaktifkan meja {{ $table->table_number }}?"
                                                        method="POST">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                                stroke="currentColor" stroke-width="1.6">
                                                                <polyline points="3,5 13,5" />
                                                                <path d="M5 5V3h6v2" />
                                                                <path d="M4 5l1 9h6l1-9" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-5 py-16 text-center">
                        <p class="text-sm text-ink-muted">Belum ada meja.</p>
                    </div>
                @endif
            @else
                {{-- TAB AREA --}}
                <div
                    class="flex flex-col gap-3 border-b border-surface-border p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                    <div>
                        <h2 class="text-base font-bold text-ink-main">Daftar Area</h2>
                        <p class="mt-1 text-sm text-ink-muted">Area seperti Indoor, Outdoor, VIP, Lantai 1, dll.</p>
                    </div>
                    @if ($canManageTableArea)
                        <button type="button" onclick="openAsyncModal('{{ route('dining.area.create') }}')"
                            class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M12 5v14M5 12h14" />
                            </svg>
                            Tambah Area
                        </button>
                    @endif
                </div>

                @if ($areas->count())
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-surface-ivory/70">
                                <tr class="text-left text-xs uppercase tracking-wide text-ink-muted">
                                    <th class="px-5 py-3.5">Nama Area</th>
                                    <th class="px-4 py-3.5">Jumlah Meja</th>
                                    <th class="px-4 py-3.5">Urutan</th>
                                    @if ($canManageTableArea)
                                        <th class="px-5 py-3.5">Aksi</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-surface-border">
                                @foreach ($areas as $area)
                                    <tr class="hover:bg-surface-ivory/50">
                                        <td class="px-5 py-4 font-semibold text-ink-main">{{ $area->name }}</td>
                                        <td class="px-4 py-4 text-ink-muted">{{ $area->tables_count }} meja</td>
                                        <td class="px-4 py-4 text-ink-muted">{{ $area->sort_order }}</td>
                                        @if ($canManageTableArea)
                                            <td class="px-5 py-4">
                                                <div class="flex items-center gap-1">
                                                    <button type="button"
                                                        onclick="openAsyncModal('{{ route('dining.area.edit', $area->id) }}')"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-brand-50 hover:text-brand-800">
                                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6">
                                                            <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                                        </svg>
                                                    </button>

                                                    <form data-confirm="Nonaktifkan area {{ $area->name }}?"
                                                        action="{{ route('dining.area.destroy', $area->id) }}"
                                                        method="POST">
                                                        @csrf @method('DELETE')
                                                        <button type="submit"
                                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                                stroke="currentColor" stroke-width="1.6">
                                                                <polyline points="3,5 13,5" />
                                                                <path d="M5 5V3h6v2" />
                                                                <path d="M4 5l1 9h6l1-9" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="px-5 py-16 text-center">
                        <p class="text-sm text-ink-muted">Belum ada area.</p>
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            window.ACTIONS = window.ACTIONS || {};

            const CSRF = document.querySelector('meta[name="csrf-token"]')?.content || '';

            function submitForm(url, method, extra = {}) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = url;

                const fields = {
                    _token: CSRF,
                    _method: method,
                    ...extra
                };
                Object.entries(fields).forEach(([k, v]) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = k;
                    input.value = v;
                    form.appendChild(input);
                });

                document.body.appendChild(form);
                form.submit();
            }

            window.ACTIONS['reset-table'] = (btn, id) => {
                const number = btn.dataset.number || '';
                window.confirmSubmit({
                    dataset: {
                        confirm: `Reset status meja "${number}" ke Tersedia?`
                    }
                }).then((ok) => {
                    if (ok) submitForm(`/dining/table/${id}/status`, 'PATCH', {
                        status: 'available'
                    });
                });
            };
        })();
    </script>
@endpush
