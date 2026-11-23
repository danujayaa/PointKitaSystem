@extends('layouts.app')

@section('title', 'Kelola Toko')

@section('content')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Toko - PointKita</title>
    </head>

    <body>
        <div class="topbar">
            <div class="topbar-left">
                <h1 class="topbar-title">
                    Kelola Toko
                </h1>

                <p class="topbar-greeting">
                    Kelola dan pantau seluruh toko yang terdaftar di PointKita.
                </p>
            </div>

            <div class="topbar-right">
                <div class="search-wrap">
                    <svg class="search-icon" width="14" height="14" viewBox="0 0 16 16" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <circle cx="7" cy="7" r="4.5" />
                        <line x1="10.5" y1="10.5" x2="14" y2="14" />
                    </svg>
                    <form method="GET">
                        <input type="text" name="q" class="search-input" placeholder="Cari toko atau pemilik..."
                            value="{{ request('q') }}">
                    </form>
                </div>
            </div>
        </div>


        {{-- ==========================================================
            STATISTICS
        =========================================================== --}}
        <div class="page-content">

            <div class="metrics">
                <div class="metric-card">
                    <div class="metric-icon green">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">

                            <path d="M3 21h18" />
                            <path d="M5 21V8l7-5 7 5v13" />
                            <path d="M9 21v-6h6v6" />
                            <path d="M9 10h.01" />
                            <path d="M15 10h.01" />
                        </svg>
                    </div>

                    <div>
                        <div class="metric-label">
                            Total Toko
                        </div>
                        <div class="metric-value">
                            {{ number_format($stores->total(), 0, ',', '.') }}
                        </div>
                    </div>
                </div>


                <div class="metric-card">
                    <div class="metric-icon blue">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="7" r="4" />
                            <path d="M4 21a8 8 0 0 1 16 0" />
                        </svg>
                    </div>
                    <div>
                        <div class="metric-label">
                            Pemilik Toko
                        </div>

                        <div class="metric-value">
                            {{ number_format($stores->total(), 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon purple">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                            <circle cx="9" cy="7" r="4" />
                            <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                            <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                        </svg>
                    </div>

                    <div>
                        <div class="metric-label">
                            Member Toko
                        </div>

                        <div class="metric-value">
                            {{ number_format($stores->sum('members_count'), 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div class="metric-card">
                    <div class="metric-icon orange">
                        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </div>

                    <div>
                        <div class="metric-label">
                            Ditampilkan
                        </div>
                        <div class="metric-value">
                            {{ number_format($stores->count(), 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- ==========================================================
                MAIN CARD
            =========================================================== --}}
            <section class="panel">
                {{-- HEADER --}}
                <div class="panel-header">
                    <div>
                        <span class="panel-title">
                            Daftar Toko
                        </span>
                    </div>
                </div>

                {{-- ======================================================
                    TABLE
                ======================================================= --}}
                <div class="table-wrapper">
                    @if ($stores->count())
                        <div class="table-scroll">
                            <table>
                                <thead>
                                    <tr>
                                        <th>TOKO</th>
                                        <th>PEMILIK</th>
                                        <th>JENIS USAHA</th>
                                        <th>MEMBER</th>
                                        <th>DIBUAT</th>
                                        <th>AKSI</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($stores as $store)
                                        <tr>
                                            <td>
                                                <div style="display:flex;align-items:center;">
                                                    <div class="store-avatar">
                                                        @if ($store->logo_url)
                                                            <img src="{{ asset('storage/' . $store->logo_url) }}"
                                                                alt="{{ $store->name }}">
                                                        @else
                                                            <svg width="19" height="19" viewBox="0 0 24 24"
                                                                fill="none" stroke="currentColor" stroke-width="1.7"
                                                                stroke-linecap="round" stroke-linejoin="round">
                                                                <path d="M3 21h18" />
                                                                <path d="M5 21V8l7-5 7 5v13" />
                                                                <path d="M9 21v-6h6v6" />
                                                            </svg>
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="store-name">
                                                            {{ $store->name }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @if ($store->owner)
                                                    <div class="owner-info">
                                                        <span class="owner-name">
                                                            {{ $store->owner->name }}
                                                        </span>
                                                        <span class="owner-email">
                                                            {{ $store->owner->email }}
                                                        </span>
                                                    </div>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                @if ($store->businessType)
                                                    <span class="business-badge">
                                                        {{ $store->businessType->name }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">
                                                        -
                                                    </span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="member-count">
                                                    <svg width="15" height="15" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="1.8"
                                                        stroke-linecap="round" stroke-linejoin="round">
                                                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2" />
                                                        <circle cx="9" cy="7" r="4" />
                                                        <path d="M22 21v-2a4 4 0 0 0-3-3.87" />
                                                        <path d="M16 3.13a4 4 0 0 1 0 7.75" />
                                                    </svg>
                                                    {{ number_format($store->members_count, 0, ',', '.') }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="created-date">
                                                    {{ $store->created_at?->locale('id')->translatedFormat('d M Y') }}
                                                </div>
                                            </td>
                                            <td>
                                                <div class="action-btns">
                                                    <button
                                                        type="button"
                                                        class="action-btn"
                                                        onclick="openStoreDetail('{{ $store->id }}')"
                                                        title="Lihat detail"
                                                    >
                                                        <svg
                                                            width="16"
                                                            height="16"
                                                            viewBox="0 0 24 24"
                                                            fill="none"
                                                            stroke="currentColor"
                                                            stroke-width="1.8"
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                        >
                                                            <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z" />
                                                            <circle cx="12" cy="12" r="3" />
                                                        </svg>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-state-content">
                                <div class="empty-state-icon">
                                    <svg width="42" height="42" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="M3 21h18" />
                                        <path d="M5 21V8l7-5 7 5v13" />
                                        <path d="M9 21v-6h6v6" />
                                    </svg>
                                </div>

                                @if (request('q'))
                                    <div class="empty-state-title">
                                        Toko tidak ditemukan
                                    </div>
                                    <div class="empty-state-text">
                                        Tidak ada toko yang sesuai dengan pencarian.
                                    </div>
                                @else
                                    <div class="empty-state-title">
                                        Belum ada toko
                                    </div>
                                    <div class="empty-state-text">
                                        Belum ada toko yang terdaftar dalam sistem.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ======================================================
                    PAGINATION
                ======================================================= --}}
                {{-- @if ($stores->hasPages()) --}}
                <div class="panel-footer">
                    <span class="pag-info">Menampilkan {{ $stores->firstItem() ?? 0 }} - {{ $stores->lastItem() ?? 0 }}
                        dari total {{ $stores->total() }} toko</span>
                    <div class="pag-btns">
                        @if ($stores->onFirstPage())
                            <span class="pag-btn disabled">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path d="M8 2L4 6l4 4" />
                                </svg>
                            </span>
                        @else
                            <a href="{{ $stores->previousPageUrl() }}" class="pag-btn">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path d="M8 2L4 6l4 4" />
                                </svg>
                            </a>
                        @endif

                        @foreach ($stores->getUrlRange(max(1, $stores->currentPage() - 2), min($stores->lastPage(), $stores->currentPage() + 2)) as $page => $url)
                            @if ($page == $stores->currentPage())
                                <span class="pag-btn active">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="pag-btn">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                        @if ($stores->hasMorePages())
                            <a href="{{ $stores->nextPageUrl() }}" class="pag-btn">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path d="M4 2l4 4-4 4" />
                                </svg>
                            </a>
                        @else
                            <span class="pag-btn disabled">
                                <svg width="12" height="12" viewBox="0 0 12 12" fill="none"
                                    stroke="currentColor" stroke-width="1.8">
                                    <path d="M4 2l4 4-4 4" />
                                </svg>
                            </span>
                        @endif
                    </div>
                </div>
            </section>
        </div>

        {{-- ==============================================================
            DETAIL DRAWER
        =============================================================== --}}
        <div class="drawer-overlay" id="drawerOverlay"></div>
        <div class="drawer" id="drawer">
            <div class="drawer-header">
                <div>
                    <div class="drawer-title" id="drawerTitle">Detail Toko</div>
                    <div class="drawer-sub" id="drawerSub">Informasi toko dan pemilik.</div>
                </div>
                <button class="drawer-close" onclick="closeStoreDetail()">
                    <svg width="13" height="13" viewBox="0 0 13 13" fill="none" stroke="currentColor"
                        stroke-width="1.8">
                        <line x1="1" y1="1" x2="12" y2="12" />
                        <line x1="12" y1="1" x2="1" y2="12" />
                    </svg>
                </button>
            </div>
            <div class="drawer-body" id="drawerBody"></div>
            <div class="drawer-footer" id="drawerFooter">
                {{-- <form
                    id="completeOrderForm"
                    method="POST"
                    style="display:inline;"
                >
                    @csrf
                    @method('PATCH')

                    <button
                        type="button"
                        id="btnCompleteOrder"
                        class="btn-complete"
                        title="Pesanan Selesai"
                    >
                        <svg width="14" height="14"
                            viewBox="0 0 16 16"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.6"
                            stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M3 8.5 6.5 12 13 4.5" />
                        </svg>

                        <span>Pesanan Selesai</span>
                    </button>
                </form>

                <button class="btn-cancel" id="btnCancelOrder">
                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                        stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="8" r="6.5" />
                        <line x1="5.5" y1="5.5" x2="10.5" y2="10.5" />
                        <line x1="10.5" y1="5.5" x2="5.5" y2="10.5" />
                    </svg>

                    Batalkan
                </button> --}}

            </div>
        </div>
        <script>

        const stores = @json($storeData);

        let currentStoreId = null;
        
        /**
         * Membuka drawer detail toko.
         */
        function openStoreDetail(id) {
            id = String(id);

            const store = stores[id];

            if (!store) {
                console.warn('Data toko tidak ditemukan:', id);
                return;
            }

            currentStoreId = id;

            const drawer = document.getElementById('drawer');
            const overlay = document.getElementById('drawerOverlay');
            const drawerTitle = document.getElementById('drawerTitle');
            const drawerSub = document.getElementById('drawerSub');
            const drawerBody = document.getElementById('drawerBody');
            const drawerFooter = document.getElementById('drawerFooter');

            if (
                !drawer ||
                !overlay ||
                !drawerTitle ||
                !drawerSub ||
                !drawerBody
            ) {
                console.error('Elemen drawer toko tidak lengkap.');
                return;
            }

            // =====================================================
            // DATA
            // =====================================================

            const storeName = store.name || '-';
            const ownerName = store.owner?.name || '-';
            const ownerEmail = store.owner?.email || '-';
            const businessType = store.business_type || '-';
            const address = store.address || '-';
            const phone = store.phone || '-';

            const membersCount = Number(store.members_count) || 0;
            const createdAt = store.created_at || '-';

            // =====================================================
            // HEADER
            // =====================================================

            drawerTitle.textContent = storeName;

            drawerSub.textContent = `${businessType} · Informasi toko dan pemilik`;

            // =====================================================
            // LOGO
            // =====================================================

            let logoHtml = `
                <svg
                    width="25"
                    height="25"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.7"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                >
                    <path d="M3 21h18" />
                    <path d="M5 21V8l7-5 7 5v13" />
                    <path d="M9 21v-6h6v6" />
                </svg>
            `;

            if (store.logo_url) {
                logoHtml = `
                    <img
                        src="/storage/${escapeHtml(store.logo_url)}"
                        alt="${escapeHtml(storeName)}"
                    >
                `;
            }

            // =====================================================
            // BODY
            // =====================================================

            drawerBody.innerHTML = `

                <div class="drawer-section">
                    <div class="store-detail-profile">
                        <div class="store-detail-avatar">
                            ${logoHtml}
                        </div>

                        <div class="store-detail-profile-info">
                            <h4>
                                ${escapeHtml(storeName)}
                            </h4>

                            <span>
                                ${escapeHtml(businessType)}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="drawer-section">
                    <div class="drawer-section-title">
                        Informasi Toko
                    </div>

                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">
                                Nama Toko
                            </div>

                            <div class="info-val">
                                ${escapeHtml(storeName)}
                            </div>
                        </div>

                        <div class="info-item">
                            <div class="info-label">
                                Jenis Usaha
                            </div>

                            <div class="info-val">
                                ${escapeHtml(businessType)}
                            </div>

                        </div>

                        <div class="info-item">

                            <div class="info-label">
                                Jumlah Member
                            </div>

                            <div class="info-val">
                                ${membersCount.toLocaleString('id-ID')} member
                            </div>

                        </div>

                        <div class="info-item">

                            <div class="info-label">
                                Nomor Telepon
                            </div>

                            <div class="info-val">
                                ${escapeHtml(phone)}
                            </div>

                        </div>

                        <div class="info-item info-item-full">

                            <div class="info-label">
                                Alamat
                            </div>

                            <div class="info-val">
                                ${escapeHtml(address)}
                            </div>

                        </div>

                        <div class="info-item info-item-full">

                            <div class="info-label">
                                Terdaftar
                            </div>

                            <div class="info-val">
                                ${escapeHtml(createdAt)}
                            </div>

                        </div>

                    </div>

                </div>


                <div class="drawer-section">

                    <div class="drawer-section-title">
                        Informasi Pemilik
                    </div>

                    <div class="info-grid">

                        <div class="info-item">

                            <div class="info-label">
                                Nama Pemilik
                            </div>

                            <div class="info-val">
                                ${escapeHtml(ownerName)}
                            </div>

                        </div>

                        <div class="info-item">

                            <div class="info-label">
                                Email Pemilik
                            </div>

                            <div class="info-val">
                                ${escapeHtml(ownerEmail)}
                            </div>

                        </div>

                    </div>

                </div>

            `;

            // Footer kosong untuk sekarang.
            if (drawerFooter) {
                drawerFooter.style.display = 'none';
                drawerFooter.innerHTML = '';
            }

            document
                .querySelectorAll('tbody tr')
                .forEach(row => {
                    row.classList.remove('selected');
                });

            const row = document.querySelector(
                `tr[data-id="${CSS.escape(id)}"]`
            );

            if (row) {
                row.classList.add('selected');
            }


            // =====================================================
            // OPEN DRAWER
            // =====================================================

            overlay.classList.add('open');
            drawer.classList.add('open');

            drawer.setAttribute('aria-hidden', 'false');

            document.body.classList.add('drawer-open');
        }

        /**
         * Menutup drawer.
         */
        function closeStoreDetail() {

            const drawer = document.getElementById('drawer');
            const overlay = document.getElementById('drawerOverlay');

            if (!drawer || !overlay) {
                return;
            }

            drawer.classList.remove('open');
            overlay.classList.remove('open');

            drawer.setAttribute('aria-hidden', 'true');

            document.body.classList.remove('drawer-open');

            currentStoreId = null;

            document
                .querySelectorAll('tbody tr.selected')
                .forEach(row => {
                    row.classList.remove('selected');
                });
        }

        /**
         * Tutup drawer menggunakan tombol Escape.
         */
        document.addEventListener('DOMContentLoaded', function () {
            document
                .getElementById('drawerOverlay')
                ?.addEventListener('click', closeStoreDetail);

            document
                .getElementById('drawerClose')
                ?.addEventListener('click', closeStoreDetail);

        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeStoreDetail();
            }

        });
    </script>
    </body>

    </html>
@endsection
