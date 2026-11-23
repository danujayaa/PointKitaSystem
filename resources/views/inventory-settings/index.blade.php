@extends('layouts.app')

@section('title', 'Pengaturan Inventori')

@section('content')
<div class="min-w-0 space-y-5">
    <header>
        <h1 class="text-xl font-bold tracking-tight text-ink-main sm:text-2xl">Pengaturan Inventori</h1>
        <p class="mt-1 text-sm text-ink-muted">Kelola kategori dan satuan inventori.</p>
    </header>

    {{-- TABS --}}
    <div class="border-b border-surface-border">
        <nav class="flex gap-1" role="tablist">
            <a href="{{ route('inventory-settings.index', ['tab' => 'category']) }}"
                class="inline-flex items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition
                {{ $activeTab === 'category' ? 'border-brand-800 text-brand-800' : 'border-transparent text-ink-muted hover:text-ink-main' }}">
                Kategori
                <span class="rounded-full bg-surface-ivory px-2 py-0.5 text-xs">{{ $categories->total() }}</span>
            </a>
            <a href="{{ route('inventory-settings.index', ['tab' => 'unit']) }}"
                class="inline-flex items-center gap-2 border-b-2 px-4 py-3 text-sm font-semibold transition
                {{ $activeTab === 'unit' ? 'border-brand-800 text-brand-800' : 'border-transparent text-ink-muted hover:text-ink-main' }}">
                Satuan
                <span class="rounded-full bg-surface-ivory px-2 py-0.5 text-xs">{{ $units->total() }}</span>
            </a>
        </nav>
    </div>

    <section class="rounded-2xl border border-surface-border bg-surface-card shadow-subtle">
        @if ($activeTab === 'category')
            {{-- HEADER --}}
            <div class="flex flex-col gap-3 border-b border-surface-border p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <div>
                    <h2 class="text-base font-bold text-ink-main">Kategori Inventori</h2>
                    <p class="mt-1 text-sm text-ink-muted">Kelompokkan item inventori.</p>
                </div>
                @if ($canManageCategory)
                    <button type="button" onclick="openAsyncModal('{{ route('inventory-settings.category.create') }}')"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Kategori
                    </button>
                @endif
            </div>

            @if ($categories->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-ivory/70">
                            <tr class="text-left text-xs uppercase tracking-wide text-ink-muted">
                                <th class="px-5 py-3.5">Nama</th>
                                <th class="px-4 py-3.5">Tipe</th>
                                <th class="px-4 py-3.5">Kode</th>
                                @if ($canManageCategory)
                                    <th class="px-5 py-3.5">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @foreach ($categories as $category)
                                <tr class="hover:bg-surface-ivory/50">
                                    <td class="px-5 py-4 font-semibold text-ink-main">{{ $category->name }}</td>
                                    <td class="px-4 py-4 text-ink-muted">
                                        {{ $categoryTypes[$category->type] ?? ucfirst($category->type) }}
                                    </td>
                                    <td class="px-4 py-4 text-ink-muted">{{ $category->code ?? '-' }}</td>
                                    @if ($canManageCategory)
                                        <td class="px-5 py-4">
                                            <div class="flex items-center justify-end gap-2">
                                                <button type="button"
                                                    onclick="openAsyncModal('{{ route('inventory-settings.category.edit', $category->id) }}')"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-brand-50 hover:text-brand-800">
                                                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
                                                        <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                                    </svg>
                                                </button>

                                                <form method="POST"
                                                    action="{{ route('inventory-settings.category.destroy', $category->id) }}"
                                                    data-confirm="Nonaktifkan kategori {{ $category->name }}?">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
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
                <footer class="border-t border-surface-border px-5 py-4">
                    {{ $categories->appends(['tab' => 'category'])->links() }}
                </footer>
            @else
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-ink-muted">Belum ada kategori.</p>
                </div>
            @endif
        @else
            {{-- HEADER UNIT --}}
            <div class="flex flex-col gap-3 border-b border-surface-border p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <div>
                    <h2 class="text-base font-bold text-ink-main">Satuan</h2>
                    <p class="mt-1 text-sm text-ink-muted">Satuan ukur untuk item inventori.</p>
                </div>
                @if ($canManageUnit)
                    <button type="button" onclick="openAsyncModal('{{ route('inventory-settings.unit.create') }}')"
                        class="inline-flex h-10 items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Satuan
                    </button>
                @endif
            </div>

            @if ($units->count())
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-surface-ivory/70">
                            <tr class="text-left text-xs uppercase tracking-wide text-ink-muted">
                                <th class="px-5 py-3.5">Nama</th>
                                <th class="px-4 py-3.5">Kode</th>
                                <th class="px-4 py-3.5">Simbol</th>
                                <th class="px-5 py-3.5">Satuan Dasar</th>
                                @if ($canManageUnit)
                                    <th class="px-5 py-3.5">Aksi</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @foreach ($units as $unit)
                                <tr class="hover:bg-surface-ivory/50">
                                    <td class="px-5 py-4 font-semibold text-ink-main">{{ $unit->name }}</td>
                                    <td class="px-4 py-4 text-ink-muted">{{ $unit->code }}</td>
                                    <td class="px-4 py-4 text-ink-muted">{{ $unit->symbol ?? '-' }}</td>
                                    <td class="px-4 py-4 text-ink-muted">
                                        @if ($unit->baseUnit)
                                            {{ $unit->baseUnit->name }}
                                            <span class="text-xs text-ink-subtle">
                                                ({{ rtrim(rtrim(number_format((float) $unit->conversion_factor, 4, ',', '.'), '0'), ',') ?: '0' }}×)
                                            </span>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    @if ($canManageUnit)
                                        <td class="px-5 py-4">
                                            <div class="flex items-center gap-2">
                                                <button type="button"
                                                    onclick="openAsyncModal('{{ route('inventory-settings.unit.edit', $unit->id) }}')"
                                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-brand-50 hover:text-brand-800">
                                                    <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
                                                        <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                                    </svg>
                                                </button>

                                                <form method="POST"
                                                    action="{{ route('inventory-settings.unit.destroy', $unit->id) }}"
                                                    data-confirm="Nonaktifkan satuan {{ $unit->name }}?">
                                                    @csrf @method('DELETE')
                                                    <button type="submit"
                                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-100 text-red-600 hover:bg-red-50">
                                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6">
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
                <footer class="border-t border-surface-border px-5 py-4">
                    {{ $units->appends(['tab' => 'unit'])->links() }}
                </footer>
            @else
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-ink-muted">Belum ada satuan.</p>
                </div>
            @endif
        @endif
    </section>
</div>

@endsection
