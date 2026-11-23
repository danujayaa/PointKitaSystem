
@extends('layouts.app')

@section('title', 'Kelola Menu')

@section('content')
<div class="min-w-0 space-y-6">

    {{-- Header --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-xl font-semibold tracking-tight text-ink-main sm:text-2xl">
                Kelola Menu
            </h1>
            <p class="mt-1 text-sm text-ink-muted">
                Atur halaman, submenu, akses, dan kesiapan menu PointKita.
            </p>
        </div>

        <button
            type="button"
            onclick="openModalTambah()"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 sm:w-auto"
        >
            <svg class="h-4 w-4" viewBox="0 0 14 14" fill="none"
                stroke="currentColor" stroke-width="2" aria-hidden="true">
                <path d="M7 1v12M1 7h12" />
            </svg>
            Tambah Halaman
        </button>
    </div>

    {{-- Table --}}
    <div class="overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">
        <div class="flex flex-col gap-1 border-b border-surface-border px-4 py-4 sm:px-6">
            <h2 class="text-base font-semibold text-ink-main">
                Daftar Halaman
            </h2>
            <p class="text-sm text-ink-muted">
                Kelola menu utama dan submenu berdasarkan section.
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[950px] border-collapse text-left text-sm">
                <thead class="bg-surface-ivory">
                    <tr class="border-b border-surface-border">
                        <th class="px-5 py-3.5 font-semibold text-ink-muted">Halaman</th>
                        <th class="px-5 py-3.5 font-semibold text-ink-muted">Section</th>
                        <th class="px-5 py-3.5 font-semibold text-ink-muted">Route</th>
                        <th class="px-5 py-3.5 font-semibold text-ink-muted">Jenis</th>
                        <th class="px-5 py-3.5 font-semibold text-ink-muted">Role Akses</th>
                        <th class="px-5 py-3.5 font-semibold text-ink-muted">Status</th>
                        <th class="px-5 py-3.5 text-center font-semibold text-ink-muted">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-surface-border">
                    @forelse ($pageSections as $section)

                        {{-- Section row --}}
                        <tr class="bg-brand-50/60">
                            <td colspan="7" class="px-5 py-3">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-sm font-bold text-brand-800">
                                        {{ $section->name }}
                                    </span>
                                    <span class="rounded-full border border-brand-100 bg-white px-2 py-0.5 text-xs font-medium text-ink-muted">
                                        {{ $section->pages->count() }} menu
                                    </span>
                                </div>
                            </td>
                        </tr>

                        @forelse ($section->pages as $menu)

                            {{-- Parent menu --}}
                            <tr class="transition hover:bg-surface-ivory/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-surface-border bg-white text-brand-800">
                                            <x-page-icon :name="$menu->icon" />
                                        </div>

                                        <div class="min-w-0">
                                            <div class="font-semibold text-ink-main">
                                                {{ $menu->name }}
                                            </div>

                                            @if ($menu->children->isNotEmpty())
                                                <div class="mt-0.5 text-xs text-ink-muted">
                                                    {{ $menu->children->count() }} submenu
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <td class="px-5 py-4 text-ink-muted">
                                    {{ $section->name }}
                                </td>

                                <td class="px-5 py-4">
                                    @if ($menu->route_name)
                                        <code class="inline-block max-w-56 break-all rounded-md bg-surface-ivory px-2 py-1 text-xs text-ink-main">
                                            {{ $menu->route_name }}
                                        </code>
                                    @else
                                        <span class="text-ink-subtle">—</span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    @if ($menu->children->isNotEmpty())
                                        <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-800">
                                            Parent
                                        </span>
                                    @else
                                        <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                            Halaman
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4">
                                    <span class="text-sm font-medium text-ink-main">
                                        {{ $menu->panel }}
                                    </span>
                                </td>

                                <td class="px-5 py-4">
                                    @if ($menu->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                            <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-5 py-4 text-center">
                                    <button
                                        type="button"
                                        onclick="openModalEdit(@js($menu))"
                                        title="Edit {{ $menu->name }}"
                                        aria-label="Edit {{ $menu->name }}"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border bg-white text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-500"
                                    >
                                        <svg class="h-4 w-4" viewBox="0 0 16 16"
                                            fill="none" stroke="currentColor" stroke-width="1.6"
                                            aria-hidden="true">
                                            <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                        </svg>
                                    </button>
                                </td>
                            </tr>

                            {{-- Child menus --}}
                            @foreach ($menu->children as $child)
                                <tr class="bg-surface-ivory/40 transition hover:bg-brand-50/40">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-2 pl-5">
                                            <svg class="h-4 w-4 shrink-0 text-ink-subtle"
                                                viewBox="0 0 16 16" fill="none"
                                                stroke="currentColor" stroke-width="1.5"
                                                aria-hidden="true">
                                                <path d="M3 2v8a4 4 0 004 4h6" />
                                            </svg>

                                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg border border-surface-border bg-white text-ink-muted">
                                                <x-page-icon :name="$child->icon" />
                                            </div>

                                            <span class="font-medium text-ink-main">
                                                {{ $child->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-5 py-3.5 text-ink-muted">
                                        {{ $section->name }}
                                    </td>

                                    <td class="px-5 py-3.5">
                                        @if ($child->route_name)
                                            <code class="inline-block max-w-56 break-all rounded-md bg-white px-2 py-1 text-xs text-ink-main">
                                                {{ $child->route_name }}
                                            </code>
                                        @else
                                            <span class="text-ink-subtle">—</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5">
                                        <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                            Submenu
                                        </span>
                                    </td>

                                    <td class="px-5 py-3.5">
                                        <span class="text-sm font-medium text-ink-main">
                                            {{ $child->panel }}
                                        </span>
                                    </td>

                                    <td class="px-5 py-3.5">
                                        @if ($child->is_active)
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-3.5 text-center">
                                        <button
                                            type="button"
                                            onclick="openModalEdit(@js($child))"
                                            title="Edit {{ $child->name }}"
                                            aria-label="Edit {{ $child->name }}"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border bg-white text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-500"
                                        >
                                            <svg class="h-4 w-4" viewBox="0 0 16 16"
                                                fill="none" stroke="currentColor" stroke-width="1.6"
                                                aria-hidden="true">
                                                <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach

                        @empty
                            <tr>
                                <td colspan="7" class="px-5 py-10 text-center">
                                    <div class="mx-auto flex max-w-sm flex-col items-center">
                                        <div class="flex h-12 w-12 items-center justify-center rounded-2xl bg-surface-ivory text-ink-muted">
                                            <svg class="h-6 w-6" viewBox="0 0 24 24"
                                                fill="none" stroke="currentColor" stroke-width="1.5"
                                                aria-hidden="true">
                                                <rect x="4" y="4" width="16" height="16" rx="2" />
                                                <path d="M8 9h8M8 13h8M8 17h4" />
                                            </svg>
                                        </div>
                                        <p class="mt-3 font-semibold text-ink-main">
                                            Belum ada halaman
                                        </p>
                                        <p class="mt-1 text-sm text-ink-muted">
                                            Section ini belum memiliki menu.
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-semibold text-ink-main">
                                    Belum ada data section
                                </p>
                                <p class="mt-1 text-sm text-ink-muted">
                                    Tambahkan section terlebih dahulu untuk mengelompokkan halaman.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="border-t border-surface-border px-4 py-3 sm:px-6">
            <p class="text-xs text-ink-muted">
                Total {{ $pageSections->sum(fn ($section) => $section->pages->count()) }} menu utama
                @if ($pageSections->isNotEmpty())
                    · {{ $pageSections->sum(fn ($section) => $section->pages->sum(fn ($menu) => $menu->children->count())) }} submenu
                @endif
            </p>
        </div>
    </div>
</div>

{{-- Modal tambah/edit --}}
@include('superadmin.page.modals.form-modal')

<script>
    const ROUTE_STORE = @json(route('superadmin.page.store'));
    const ROUTE_UPDATE_BASE = @json(url('superadmin/page'));

    function openModalTambah() {
        const form = document.getElementById('page');

        form.reset();
        form.action = ROUTE_STORE;

        document.getElementById('modalTitle').textContent = 'Tambah Halaman';
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('pageStatusFields').classList.add('hidden');

        document.getElementById('btnSimpan').onclick = function () {
            if (!form.reportValidity()) return;

            openConfirm({
                title: 'Simpan Halaman',
                message: 'Apakah Anda yakin akan menyimpan halaman berikut?',
                action: () => form.submit()
            });
        };

        showPageModal();
    }

    function openModalEdit(page) {
        if (!page) return;

        const form = document.getElementById('page');

        document.getElementById('field_name').value = page.name ?? '';
        document.getElementById('field_section_id').value = page.section_id ?? '';
        document.getElementById('field_panel').value = page.panel ?? 'user';
        document.getElementById('field_parent_id').value = page.parent_id ?? '';
        document.getElementById('field_route_name').value = page.route_name ?? '';
        document.getElementById('field_icon').value = page.icon ?? '';
        document.getElementById('field_sort_order').value = page.sort_order ?? 0;
        document.getElementById('field_is_active').value = page.is_active ? '1' : '0';
        document.getElementById('field_is_ready').value = page.is_ready ? '1' : '0';

        document.getElementById('pageStatusFields').classList.remove('hidden');

        document.getElementById('modalTitle').textContent = 'Edit Halaman';
        form.action = `${ROUTE_UPDATE_BASE}/${encodeURIComponent(page.id)}`;
        document.getElementById('formMethod').value = 'PUT';

        document.getElementById('btnSimpan').onclick = function () {
            if (!form.reportValidity()) return;

            openConfirm({
                title: 'Simpan Perubahan',
                message: 'Apakah Anda yakin akan menyimpan perubahan halaman ini?',
                action: () => form.submit()
            });
        };

        showPageModal();
    }

    function showPageModal() {
        const overlay = document.getElementById('modalOverlay');

        overlay.classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
    }

    function closeModal() {
        document.getElementById('modalOverlay').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    document.getElementById('modalOverlay')?.addEventListener('click', function (event) {
        if (event.target === this) closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') closeModal();
    });
</script>
@endsection
