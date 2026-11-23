@extends('layouts.app')

@section('title', 'Kelola Toko')

@section('content')
    <div class="min-w-0 space-y-6">

        {{-- HEADER --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-base font-bold tracking-tight text-ink-main sm:text-lg">
                    Kelola Toko
                </h1>
                <p class="mt-1 text-xs text-ink-muted">
                    Kelola dan pantau seluruh toko yang terdaftar di PointKita.
                </p>
            </div>

            <form method="GET" class="w-full sm:w-80">
                <label for="storeSearch" class="sr-only">Cari toko atau pemilik</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-subtle"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                        stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>

                    <input id="storeSearch" type="search" name="q" value="{{ request('q') }}"
                        placeholder="Cari toko atau pemilik..."
                        class="w-full rounded-xl border border-surface-border bg-surface-card py-2.5 pl-9 pr-4 text-xs text-ink-main shadow-subtle outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                </div>
            </form>
        </header>

        {{-- STATISTICS --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-metric-card title="Total Toko" :value="number_format($stores->total(), 0, ',', '.')" color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 10h18M5 10V21h14V10M3 10l2-7h14l2 7" />
                        <path d="M9 21v-6h6v6" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Seluruh toko yang terdaftar
                </x-slot:description>
            </x-metric-card>

            <x-metric-card title="Pemilik Toko" :value="number_format($stores->total(), 0, ',', '.')" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4" />
                        <path d="M5 21v-2a7 7 0 0 1 14 0v2" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Pengguna dengan akses pemilik usaha
                </x-slot:description>
            </x-metric-card>

            <x-metric-card title="Member Toko" :value="number_format($stores->sum('members_count'), 0, ',', '.')" color="purple">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3" />
                        <path d="M3 21v-1a6 6 0 0 1 12 0v1M16 11a3 3 0 1 0 0-6M18 21v-1a6 6 0 0 0-3-5.2" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Total keanggotaan di seluruh toko
                </x-slot:description>
            </x-metric-card>

            <x-metric-card title="Ditampilkan" :value="number_format($stores->count(), 0, ',', '.')" color="orange">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="16" rx="2" />
                        <path d="M3 10h18M9 10v10" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Toko pada halaman ini
                </x-slot:description>
            </x-metric-card>
        </div>

        {{-- STORE TABLE --}}
        <section class="min-w-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">
            <div
                class="flex flex-col gap-2 border-b border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div>
                    <h2 class="text-sm font-bold text-ink-main">Daftar Toko</h2>
                    <p class="mt-1 text-xs text-ink-muted">
                        Informasi toko, pemilik, dan jumlah anggota.
                    </p>
                </div>

                <span class="text-xs text-ink-muted">
                    {{ number_format($stores->total(), 0, ',', '.') }} toko
                </span>
            </div>

            @if ($stores->count())
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[850px] border-collapse text-left">
                        <thead class="border-b border-surface-border bg-surface-ivory/70">
                            <tr class="text-[11px] font-semibold uppercase tracking-wide text-ink-muted">
                                <th class="px-5 py-3">Toko</th>
                                <th class="px-4 py-3">Pemilik</th>
                                <th class="px-4 py-3">Jenis Usaha</th>
                                <th class="px-4 py-3">Member</th>
                                <th class="px-4 py-3">Dibuat</th>
                                <th class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-surface-border">
                            @foreach ($stores as $store)
                                <tr data-id="{{ $store->id }}" class="transition hover:bg-surface-ivory/60">

                                    <td class="px-5 py-4">
                                        <div class="flex min-w-0 items-center gap-3">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-ivory text-ink-subtle">
                                                @if ($store->logo_url)
                                                    <img src="{{ asset('storage/' . $store->logo_url) }}"
                                                        alt="{{ $store->name }}" loading="lazy"
                                                        class="h-full w-full object-cover">
                                                @else
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path d="M3 21h18" />
                                                        <path d="M5 21V8l7-5 7 5v13" />
                                                        <path d="M9 21v-6h6v6" />
                                                    </svg>
                                                @endif
                                            </div>

                                            <span class="max-w-[200px] truncate text-xs font-semibold text-ink-main">
                                                {{ $store->name }}
                                            </span>
                                        </div>
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($store->owner)
                                            <div class="flex max-w-[200px] flex-col gap-1">
                                                <span class="truncate text-xs font-semibold text-ink-main">
                                                    {{ $store->owner->name }}
                                                </span>
                                                <span class="truncate text-[11px] text-ink-muted">
                                                    {{ $store->owner->email }}
                                                </span>
                                            </div>
                                        @else
                                            <span class="text-xs text-ink-subtle">-</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        @if ($store->businessType)
                                            <span
                                                class="inline-flex max-w-[150px] items-center rounded-lg border border-surface-border bg-surface-ivory px-2.5 py-1.5 text-[11px] font-medium text-ink-muted">
                                                {{ $store->businessType->name }}
                                            </span>
                                        @else
                                            <span class="text-xs text-ink-subtle">-</span>
                                        @endif
                                    </td>

                                    <td class="px-4 py-4">
                                        <span
                                            class="inline-flex items-center gap-1.5 text-xs font-semibold tabular-nums text-ink-main">
                                            <svg class="h-4 w-4 text-ink-subtle" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                                <circle cx="9" cy="7" r="4" />
                                                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                                            </svg>
                                            {{ number_format($store->members_count, 0, ',', '.') }}
                                        </span>
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-4 text-xs text-ink-muted">
                                        {{ $store->created_at?->locale('id')->translatedFormat('d M Y') ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 text-center">
                                        <button type="button" onclick="openStoreDetail(@js((string) $store->id))"
                                            title="Lihat detail" aria-label="Lihat detail toko {{ $store->name }}"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-surface-border bg-surface-card text-ink-muted transition hover:border-brand-200 hover:bg-brand-50 hover:text-brand-800 focus:outline-none focus:ring-2 focus:ring-brand-200">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                stroke-linejoin="round">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-5 py-14 text-center">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-50 text-brand-800">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 21h18" />
                            <path d="M5 21V8l7-5 7 5v13" />
                            <path d="M9 21v-6h6v6" />
                        </svg>
                    </div>

                    <h3 class="mt-4 text-sm font-bold text-ink-main">
                        {{ request('q') ? 'Toko tidak ditemukan' : 'Belum ada toko' }}
                    </h3>

                    <p class="mt-1 max-w-sm text-xs leading-5 text-ink-muted">
                        {{ request('q')
                            ? 'Tidak ada toko atau pemilik yang sesuai dengan pencarian. Coba kata kunci lain.'
                            : 'Belum ada toko yang terdaftar dalam sistem PointKita.' }}
                    </p>

                    @if (request('q'))
                        <a href="{{ url()->current() }}"
                            class="mt-4 inline-flex items-center gap-2 rounded-xl border border-surface-border px-3 py-2 text-xs font-semibold text-ink-muted transition hover:bg-surface-ivory">
                            Hapus pencarian
                        </a>
                    @endif
                </div>
            @endif

            {{-- PAGINATION --}}
            @if ($stores->total() > 0)
                <div
                    class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                    <p class="text-xs text-ink-muted">
                        Menampilkan
                        <span class="font-semibold text-ink-main">{{ $stores->firstItem() ?? 0 }}</span>
                        -
                        <span class="font-semibold text-ink-main">{{ $stores->lastItem() ?? 0 }}</span>
                        dari
                        <span
                            class="font-semibold text-ink-main">{{ number_format($stores->total(), 0, ',', '.') }}</span>
                        toko
                    </p>

                    @if ($stores->hasPages())
                        <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                            @if ($stores->onFirstPage())
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                </span>
                            @else
                                <a href="{{ $stores->previousPageUrl() }}" aria-label="Halaman sebelumnya"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-brand-50 hover:text-brand-800">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path d="m15 18-6-6 6-6" />
                                    </svg>
                                </a>
                            @endif

                            @foreach ($stores->getUrlRange(max(1, $stores->currentPage() - 2), min($stores->lastPage(), $stores->currentPage() + 2)) as $page => $url)
                                @if ($page == $stores->currentPage())
                                    <span aria-current="page"
                                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-brand-700 bg-brand-700 px-3 text-xs font-semibold text-white">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}"
                                        class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-surface-border px-3 text-xs font-medium text-ink-muted transition hover:bg-brand-50 hover:text-brand-800">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            @if ($stores->hasMorePages())
                                <a href="{{ $stores->nextPageUrl() }}" aria-label="Halaman berikutnya"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-brand-50 hover:text-brand-800">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </a>
                            @else
                                <span
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <path d="m9 18 6-6-6-6" />
                                    </svg>
                                </span>
                            @endif
                        </nav>
                    @endif
                </div>
            @endif
        </section>
    </div>

    {{-- DETAIL DRAWER --}}
    <div id="drawerOverlay" aria-hidden="true"
        class="pointer-events-none fixed inset-0 z-40 bg-gray-950/40 opacity-0 backdrop-blur-[2px] transition-opacity duration-300">
    </div>

    <aside id="drawer" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="drawerTitle"
        class="pointer-events-none fixed inset-y-0 right-0 z-50 flex w-full max-w-xl translate-x-full flex-col border-l border-surface-border bg-surface-card shadow-2xl transition-transform duration-300 ease-in-out">

        <div class="flex items-start justify-between gap-4 border-b border-surface-border px-5 py-4 sm:px-6">
            <div class="min-w-0">
                <h2 id="drawerTitle" class="truncate text-base font-bold text-ink-main">
                    Detail Toko
                </h2>
                <p id="drawerSub" class="mt-1 text-xs text-ink-muted">
                    Informasi toko dan pemilik.
                </p>
            </div>

            <button id="drawerClose" type="button" onclick="closeStoreDetail()" aria-label="Tutup detail toko"
                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-surface-border text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main focus:outline-none focus:ring-2 focus:ring-brand-200">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="m18 6-12 12M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div id="drawerBody" class="min-h-0 flex-1 overflow-y-auto px-5 py-5 sm:px-6">
            <p class="text-xs text-ink-muted">Pilih toko untuk melihat detail.</p>
        </div>

        <div id="drawerFooter" class="hidden border-t border-surface-border px-5 py-4 sm:px-6"></div>
    </aside>

    {{-- DATA UNTUK DRAWER --}}
    <script>
        const stores = @json($storeData);
        let currentStoreId = null;
        let previousFocusedElement = null;

        function openStoreDetail(id) {
            id = String(id);

            const store = stores[id];

            if (!store) {
                console.warn('Data toko tidak ditemukan:', id);
                return;
            }

            const drawer = document.getElementById('drawer');
            const overlay = document.getElementById('drawerOverlay');
            const drawerTitle = document.getElementById('drawerTitle');
            const drawerSub = document.getElementById('drawerSub');
            const drawerBody = document.getElementById('drawerBody');

            if (!drawer || !overlay || !drawerTitle || !drawerSub || !drawerBody) {
                console.error('Elemen drawer toko tidak lengkap.');
                return;
            }

            previousFocusedElement = document.activeElement;
            currentStoreId = id;

            const storeName = store.name || '-';
            const ownerName = store.owner?.name || '-';
            const ownerEmail = store.owner?.email || '-';
            const businessType = store.business_type || '-';
            const address = store.address || '-';
            const phone = store.phone || '-';
            const membersCount = Number(store.members_count) || 0;
            const createdAt = store.created_at || '-';

            drawerTitle.textContent = storeName;
            drawerSub.textContent = `${businessType} · Informasi toko dan pemilik`;

            const logoHtml = store.logo_url ?
                `<img src="${escapeHtml(@js(asset('storage')) + '/' + String(store.logo_url).replace(/^\/+/, ''))}" alt="${escapeHtml(storeName)}" class="h-full w-full object-cover">` :
                `<svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 21h18"/><path d="M5 21V8l7-5 7 5v13"/><path d="M9 21v-6h6v6"/></svg>`;

            function infoItem(label, value, full = false) {
                return `
                    <div class="min-w-0 rounded-xl border border-surface-border bg-surface-card p-3 ${full ? 'sm:col-span-2' : ''}">
                        <p class="text-[11px] font-medium text-ink-muted">${escapeHtml(label)}</p>
                        <p class="mt-1 break-words text-xs font-semibold leading-5 text-ink-main">${escapeHtml(value)}</p>
                    </div>
                `;
            }

            drawerBody.innerHTML = `
                <section class="mb-6">
                    <div class="flex items-center gap-4 rounded-2xl border border-surface-border bg-surface-ivory/60 p-4">
                        <div class="flex h-14 w-14 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-surface-card text-ink-subtle">
                            ${logoHtml}
                        </div>
                        <div class="min-w-0">
                            <h3 class="break-words text-sm font-bold text-ink-main">${escapeHtml(storeName)}</h3>
                            <p class="mt-1 text-xs text-ink-muted">${escapeHtml(businessType)}</p>
                            <p class="mt-2 text-[11px] text-ink-subtle">Terdaftar ${escapeHtml(createdAt)}</p>
                        </div>
                    </div>
                </section>

                <section class="mb-6">
                    <h3 class="mb-3 text-xs font-bold uppercase tracking-wide text-ink-muted">Informasi Toko</h3>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        ${infoItem('Nama Toko', storeName)}
                        ${infoItem('Jenis Usaha', businessType)}
                        ${infoItem('Jumlah Member', `${formatNumber(membersCount)} member`)}
                        ${infoItem('Nomor Telepon', phone)}
                        ${infoItem('Alamat', address, true)}
                    </div>
                </section>

                <section>
                    <h3 class="mb-3 text-xs font-bold uppercase tracking-wide text-ink-muted">Informasi Pemilik</h3>
                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        ${infoItem('Nama Pemilik', ownerName)}
                        ${infoItem('Email Pemilik', ownerEmail)}
                    </div>
                </section>
            `;

            document.querySelectorAll('tbody tr.selected').forEach(row => {
                row.classList.remove('selected');
            });

            document.querySelector(`tr[data-id="${CSS.escape(id)}"]`)?.classList.add('selected');

            overlay.classList.remove('pointer-events-none', 'opacity-0');
            overlay.classList.add('pointer-events-auto', 'opacity-100');

            drawer.classList.remove('pointer-events-none', 'translate-x-full');
            drawer.classList.add('pointer-events-auto', 'translate-x-0');
            drawer.setAttribute('aria-hidden', 'false');

            document.body.classList.add('overflow-hidden');

            document.getElementById('drawerClose')?.focus();
        }

        function closeStoreDetail() {
            const drawer = document.getElementById('drawer');
            const overlay = document.getElementById('drawerOverlay');

            if (!drawer || !overlay) return;

            drawer.classList.add('pointer-events-none', 'translate-x-full');
            drawer.classList.remove('pointer-events-auto', 'translate-x-0');
            drawer.setAttribute('aria-hidden', 'true');

            overlay.classList.add('pointer-events-none', 'opacity-0');
            overlay.classList.remove('pointer-events-auto', 'opacity-100');

            document.body.classList.remove('overflow-hidden');

            document.querySelectorAll('tbody tr.selected').forEach(row => {
                row.classList.remove('selected');
            });

            currentStoreId = null;

            if (previousFocusedElement && typeof previousFocusedElement.focus === 'function') {
                previousFocusedElement.focus();
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('drawerOverlay')?.addEventListener('click', closeStoreDetail);

            document.addEventListener('keydown', function(event) {
                if (event.key === 'Escape' && currentStoreId !== null) {
                    closeStoreDetail();
                }
            });
        });
    </script>
@endsection
