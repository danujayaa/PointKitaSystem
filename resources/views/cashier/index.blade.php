@extends('layouts.app')

@section('title', 'Kasir')

@section('content')
    <div class="min-h-[calc(100vh-2rem)] bg-surface-ivory">
        <div class="mx-auto max-w-[1800px]">
            {{-- HEADER --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold tracking-tight text-ink-main">
                    Kasir
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Pilih produk dan proses transaksi pelanggan.
                </p>
            </div>

            @if ($usesTable)
                <div class="mt-4 mb-4 flex flex-wrap gap-2" id="orderTypeSwitcher">
                    <button type="button" data-order-type="dine_in" onclick="setOrderType('dine_in')"
                        class="order-type-btn rounded-lg border px-4 py-2 text-sm font-semibold transition">
                        Dine-in (Makan di Tempat)
                    </button>
                    <button type="button" data-order-type="takeaway" onclick="setOrderType('takeaway')"
                        class="order-type-btn rounded-lg border px-4 py-2 text-sm font-semibold transition">
                        Takeaway (Bawa Pulang)
                    </button>
                </div>

                {{-- Info meja — SELALU tampil, tombol dinamis --}}
                <div id="selectedTableInfo" class="mb-3 flex items-center justify-between gap-3 rounded-xl border border-surface-border bg-surface-ivory px-4 py-3">
                    <div class="flex min-w-0 items-center gap-3">
                        <div id="selectedTableIcon" class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-white text-ink-muted">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                <path d="M4 10h16M6 10v10M18 10v10M4 6h16v4H4z" />
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <p id="selectedTableLabel" class="text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                Meja
                            </p>
                            <p id="selectedTableName" class="mt-0.5 truncate text-sm font-semibold text-ink-main">
                                Belum pilih meja
                            </p>
                        </div>
                    </div>

                    <button type="button" id="tableActionBtn" onclick="openTablePicker()"
                        class="shrink-0 rounded-lg bg-brand-800 px-3 py-2 text-xs font-semibold text-white hover:bg-brand-900">
                        Pilih Meja
                    </button>
                </div>
            @endif

            {{-- MAIN LAYOUT --}}
            <div
                class="grid grid-cols-1 items-start gap-5 xl:min-h-[calc(100dvh-8rem)] xl:grid-cols-[minmax(0,1fr)_380px] xl:items-stretch">
                {{-- PRODUCT PANEL --}}
                <section
                    class="flex min-w-0 flex-col overflow-hidden rounded-xl border border-surface-border bg-surface-card shadow-subtle xl:min-h-0">
                    {{-- SEARCH --}}
                    <div class="border-b border-surface-border p-4 sm:p-5">
                        <label for="productSearch" class="mb-2 block text-sm font-semibold text-ink-main">
                            Cari produk
                        </label>

                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3.5 top-1/2 h-5 w-5 -translate-y-1/2 text-ink-subtle"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                                aria-hidden="true">
                                <circle cx="11" cy="11" r="7"></circle>
                                <path d="m16 16 4 4"></path>
                            </svg>

                            <input id="productSearch" type="search" placeholder="Cari nama produk..." autocomplete="off"
                                class="w-full rounded-lg border border-surface-border bg-surface-ivory py-3 pl-11 pr-4 text-sm text-ink-main outline-none transition placeholder:text-ink-subtle focus:border-brand-500 focus:ring-2 focus:ring-brand-100">
                        </div>

                        {{-- CATEGORY FILTER --}}
                        <div id="categoryTabs" class="mt-4 flex gap-2 overflow-x-auto pb-2">
                            {{-- Semua kategori --}}
                            <button type="button" data-category="" onclick="setCategory(null, this)"
                                class="shrink-0 rounded-lg border border-brand-800 bg-brand-800 px-4 py-2
                                text-sm font-semibold text-white transition-colors duration-200 hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                                Semua
                            </button>

                            {{-- Kategori lainnya --}}
                            @foreach ($categories as $category)
                                <button type="button" data-category="{{ $category->id }}"
                                    onclick="setCategory('{{ $category->id }}', this)"
                                    class="shrink-0 rounded-lg border border-surface-border bg-surface-card
                                    px-4 py-2 text-sm font-medium text-ink-muted
                                    transition-colors duration-200
                                    hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                                    {{ $category->name }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- PRODUCT GRID --}}
                    <div class="flex-1 p-4 pb-24 sm:p-5 sm:pb-24 xl:min-h-0 xl:overflow-y-auto xl:pb-5">
                        <div id="prodGrid" class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-3 2xl:grid-cols-4">

                            @forelse ($products as $product)
                                @php
                                    $stock = (float) ($product['stock'] ?? 0);
                                    $kind = $product['product_kind'] ?? 'retail';
                                    $isService = $kind === 'service';
                                    $isOut = !$isService && (!empty($product['track_stock']) ? $stock <= 0 : false);
                                @endphp

                                <button type="button"
                                    class="product-card group min-w-0 overflow-hidden rounded-xl border border-surface-border bg-surface-card text-left transition hover:border-brand-300 hover:shadow-card-hover disabled:cursor-not-allowed disabled:opacity-60"
                                    data-product-id="{{ $product['id'] }}" data-category="{{ $product['category_id'] }}"
                                    @disabled($isOut) onclick="addToCart('{{ $product['id'] }}')">

                                    <div class="aspect-square w-20 shrink-0 overflow-hidden rounded-lg bg-surface-ivory sm:w-full">
                                        @if ($product['image_url'])
                                            <img src="{{ asset('storage/' . $product['image_url']) }}"
                                                alt="{{ $product['name'] }}"
                                                class="h-full w-full object-cover transition duration-200 group-hover:scale-105"
                                                loading="lazy">
                                        @else
                                            <div class="flex h-full items-center justify-center text-ink-subtle">
                                                <svg class="h-9 w-9" viewBox="0 0 24 24" fill="none"
                                                    stroke="currentColor" stroke-width="1.4" aria-hidden="true">
                                                    <rect x="3" y="3" width="18" height="18" rx="3"></rect>
                                                    <circle cx="8.5" cy="8.5" r="1.5"></circle>
                                                    <path d="m21 15-5-5L5 21"></path>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="p-3">
                                        <p class="line-clamp-2 min-h-10 text-sm font-semibold text-ink-main">
                                            {{ $product['name'] }}
                                        </p>

                                        @if (!empty($product['has_variants']) || !empty($product['has_modifiers']))
                                            <div class="mt-1 flex flex-wrap gap-1">
                                                @if (!empty($product['has_variants']))
                                                    <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[10px] font-semibold text-blue-700">
                                                        {{ count($product['variants'] ?? []) }} pilihan
                                                    </span>
                                                @endif
                                                @if (!empty($product['has_modifiers']))
                                                    <span class="rounded bg-purple-50 px-1.5 py-0.5 text-[10px] font-semibold text-purple-700">
                                                        {{ count($product['modifier_groups'] ?? []) }} tambahan
                                                    </span>
                                                @endif
                                            </div>
                                        @endif

                                        <p class="mt-2 text-sm font-bold text-brand-800">
                                            Rp {{ number_format($product['price'], 0, ',', '.') }}
                                        </p>

                                        <div class="mt-2 flex items-center justify-between gap-2">
                                            <span class="text-xs text-ink-subtle">
                                                @switch($product['product_kind'] ?? null)
                                                    @case('service')
                                                        Jasa
                                                    @break

                                                    @case('menu')
                                                        @if (!empty($product['track_stock']))
                                                            Stok:
                                                            {{ number_format((float) ($product['stock'] ?? 0), 0, ',', '.') }}
                                                        @else
                                                            Tanpa stok
                                                        @endif
                                                    @break

                                                    @case('retail')
                                                        @if (!empty($product['track_stock']))
                                                            Stok:
                                                            {{ number_format((float) ($product['stock'] ?? 0), 0, ',', '.') }}
                                                        @else
                                                            Tanpa stok
                                                        @endif
                                                    @break

                                                    @default
                                                        -
                                                @endswitch
                                            </span>

                                            @if ($isOut)
                                                <span
                                                    class="rounded-md bg-red-50 px-2 py-1 text-xs font-semibold text-red-700">
                                                    Habis
                                                </span>
                                            @else
                                                <span
                                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800 transition group-hover:bg-brand-100">
                                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                        <path d="M12 5v14M5 12h14"></path>
                                                    </svg>
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </button>
                                @empty
                                    {{-- Empty state diatur oleh #productEmpty --}}
                                @endforelse
                            </div>

                            {{-- EMPTY STATE --}}
                            <div id="productEmpty"
                                class="{{ $products->isEmpty() ? 'flex' : 'hidden' }} h-full flex-col items-center justify-center px-4 py-12 text-center">

                                <div
                                    class="flex h-16 w-16 items-center justify-center rounded-2xl bg-surface-ivory text-ink-subtle">
                                    <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.5" aria-hidden="true">
                                        <rect x="3" y="3" width="18" height="18" rx="3"></rect>
                                        <path d="M7 8h10M7 12h10M7 16h6"></path>
                                    </svg>
                                </div>

                                <h3 id="productEmptyTitle" class="mt-4 font-semibold text-ink-main">
                                    Belum Ada Produk
                                </h3>

                                <p id="productEmptyText" class="mt-2 max-w-sm text-sm leading-6 text-ink-muted">
                                    Belum ada produk yang tersedia untuk ditampilkan. Silakan tambahkan produk terlebih dahulu.
                                </p>
                            </div>
                        </div>
                    </section>

                    {{-- TOMBOL KERANJANG MOBILE --}}
                    <button type="button" id="mobileCartButton" onclick="toggleMobileCart(true)"
                        class="fixed bottom-4 left-4 right-4 z-40 flex items-center justify-between
                                rounded-xl bg-brand-500 px-4 py-3.5 text-white shadow-xl
                                transition hover:bg-brand-600 xl:hidden">
                        <span class="flex items-center gap-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-white/15">
                                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="1.8">
                                    <path d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6" />
                                    <circle cx="10" cy="21" r="1" />
                                    <circle cx="18" cy="21" r="1" />
                                </svg>
                            </span>

                            <span class="text-left">
                                <span class="block text-sm font-semibold">Lihat Keranjang</span>
                                <span id="mobileCartCount" class="block text-xs text-white/80">
                                    0 item
                                </span>
                            </span>
                        </span>

                        <span id="mobileCartTotal" class="text-base font-bold">
                            Rp 0
                        </span>
                    </button>

                    <div id="mobileCartBackdrop" onclick="toggleMobileCart(false)"
                        class="fixed inset-0 z-40 hidden bg-ink-main/40 opacity-0
                    transition-opacity duration-300 xl:hidden">
                    </div>

                    <aside id="cashierCart"
                        class="fixed inset-x-0 bottom-0 z-50 flex max-h-[88dvh]
                                translate-y-full flex-col overflow-hidden rounded-t-2xl
                                border border-surface-border bg-surface-card shadow-2xl
                                transition-transform duration-300 ease-out
                                xl:static xl:z-auto xl:max-h-none xl:min-h-0
                                xl:w-[360px] xl:shrink-0 xl:translate-y-0
                                xl:rounded-xl xl:shadow-none
                                2xl:w-[400px]">

                        {{-- CART HEADER --}}
                        <div class="flex items-center justify-between border-b border-surface-border p-4 sm:p-5">
                            <div>
                                <h2 class="text-lg font-bold text-ink-main">Keranjang</h2>
                                <p class="mt-1 text-xs text-ink-muted">Daftar belanja pelanggan</p>
                            </div>

                            <span id="cartCount"
                                class="inline-flex min-w-8 items-center justify-center rounded-full bg-brand-50 px-2.5 py-1 text-sm font-bold text-brand-800">
                                0
                            </span>
                        </div>

                        {{-- CART ITEMS --}}
                        <div id="cartItems" class="min-h-48 flex-1 overflow-y-auto p-4 sm:p-5">
                        </div>

                        {{-- TOTALS --}}
                        <div class="border-t border-surface-border bg-surface-ivory/70 p-4 sm:p-5">
                            <div class="space-y-3 text-sm">
                                <div class="flex items-center justify-between gap-3">
                                    <span class="text-ink-muted">Subtotal</span>
                                    <span id="subtotal" class="font-semibold text-ink-main">Rp 0</span>
                                </div>

                                <div class="flex items-center justify-between gap-3">
                                    <span id="taxLabel" class="text-ink-muted">Pajak</span>
                                    <span id="taxVal" class="font-semibold text-ink-main">Rp 0</span>
                                </div>

                                <div id="discountRow" class="hidden flex items-center justify-between gap-3">
                                    <span class="text-ink-muted">Diskon</span>
                                    <span id="discountVal" class="font-semibold text-brand-800">− Rp 0</span>
                                </div>

                                <div class="border-t border-dashed border-surface-border pt-3">
                                    <div class="flex items-end justify-between gap-3">
                                        <span class="font-semibold text-ink-main">Total</span>
                                        <span id="totalVal" class="text-xl font-bold text-brand-800">Rp 0</span>
                                    </div>
                                </div>
                            </div>

                            <button type="button" id="btnBayar" onclick="openPayment()" disabled
                                class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-3.5 text-sm font-bold text-white transition hover:bg-brand-900 disabled:cursor-not-allowed disabled:bg-surface-subtle disabled:text-ink-subtle">
                                Proses Pembayaran
                            </button>

                            <button type="button" onclick="clearCart()"
                                class="mt-2 w-full rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-muted transition hover:border-red-200 hover:bg-red-50 hover:text-red-700">
                                Kosongkan Keranjang
                            </button>
                        </div>
                    </aside>
                </div>
            </div>
        </div>

        @include('cashier.modals.payment-modal')
        @include('cashier.modals.option-modal')
        @if ($usesTable)
            @include('cashier.modals.table-picker')
        @endif
    @endsection

    @push('scripts')
        <script>
            let cart = {};
            let selMethod = null;
            let paymentRenderId = 0;
            let isProcessing = false;
            let selectedMember = null;
            let isMemberBusy = false;
            let selectedTable = null;
            let orderType = @json($usesTable) ? 'dine_in' : 'retail';
            let activeTableAreaId = null;
            let selectedPromotion = null;
            let promotionCodeInput = '';
            // let availablePromotions = [];

            const products       = @json($products);
            const categories     = @json($categories);
            const tables         = @json($tables);
            const areas          = @json($areas);
            const usesTable      = @json($usesTable);
            const usesKitchen    = @json($usesKitchen);
            const usesModifier   = @json($usesModifier);
            const usesVariant    = @json($usesVariant);
            const taxEnabled     = @json((bool) $store->tax_enabled);
            const taxRate        = @json((float) $store->tax_rate);

            const paymentMethods = @json($paymentMethods['methods'] ?? []);
            const qrisSetting    = @json($paymentMethods['qris'] ?? []);
            const availablePromotions = @json($promotions ?? []);

            const checkoutUrl      = @json(route('cashier.checkout'));
            const memberSearchUrl  = @json(route('cashier.member.search'));
            const memberStoreUrl   = @json(route('cashier.member.store'));
            const csrfToken        = @json(csrf_token());
            const qrisDynamicUrl   = @json(route('qris.dynamic'));

            function getSubtotal() {
                return Object.values(cart)
                    .filter(item => Number(item.qty) > 0)
                    .reduce((sum, item) => sum + Number(item.price) * Number(item.qty), 0);
            }

            function calculateTax(subtotal) {
                if (!taxEnabled || taxRate <= 0) return 0;
                return Math.round(subtotal * taxRate / 100);
            }

            function getTotal() {
                const subtotal = getSubtotal();
                const tax = calculateTax(subtotal);
                const discount = calculatePromoDiscount(selectedPromotion, subtotal);
                return subtotal + tax - discount;
            }

            /*
            |--------------------------------------------------------------------------
            | CART
            |--------------------------------------------------------------------------
            */

            function addToCart(id) {
                const product = products.find(item => String(item.id) === String(id));
                if (!product) return;

                // Cek stok dasar
                if (product.product_kind !== 'service' && product.track_stock) {
                    if (Number(product.stock) <= 0) {
                        showToast({
                            type:'warning',
                            title:'Stok Produk Habis',
                            message:'Stok produk habis, silahkan dicek kembali'
                        })
                        return;
                    }
                }

                // Kalau tidak ada varian & modifier → langsung tambah
                if (!product.has_variants && !product.has_modifiers) {
                    return addToCartDirect(product, null, []);
                }

                // Buka modal pilih
                openOptionModal(product);
            }

            function changeQty(cartKey, delta) {
                if (!cart[cartKey]) return;

                const newQty = Number(cart[cartKey].qty) + Number(delta);

                if (newQty <= 0) {
                    delete cart[cartKey];
                } else {
                    if (cart[cartKey].product_kind !== 'service'
                        && cart[cartKey].track_stock
                        && newQty > Number(cart[cartKey].stock || 0)) {
                        showToast({
                            type: 'warning',
                            title: 'Stok Tidak Cukup',
                            message: 'Jumlah melebihi stok yang tersedia.',
                        });
                        return;
                    }

                    cart[cartKey].qty = newQty;
                }

                renderCart();
            }

            function clearCart() {
                if (!Object.keys(cart).length) return;

                cart = {};
                renderCart();
            }

            document.addEventListener('DOMContentLoaded', function() {
                renderCart();

                if (usesTable) {
                    setOrderType('dine_in');
                }
            });

            function renderCart() {
                const items = Object.values(cart).filter(item => Number(item.qty) > 0);

                const container = document.getElementById('cartItems');
                const cartCount = document.getElementById('cartCount');
                const btnBayar = document.getElementById('btnBayar');

                if (!container || !cartCount || !btnBayar) {
                    console.error('Elemen keranjang tidak ditemukan.');
                    return;
                }

                cartCount.textContent = items.reduce(
                    (sum, item) => sum + Number(item.qty),
                    0
                );

                if (!items.length) {
                    container.innerHTML = `
                        <div class="flex min-h-48 flex-col items-center justify-center text-center">
                            <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-subtle">
                                <svg class="h-7 w-7" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor"
                                    stroke-width="1.5" aria-hidden="true">
                                    <path d="M3 3h2l3 12h10l3-8H7"/>
                                    <circle cx="10" cy="20" r="1"/>
                                    <circle cx="18" cy="20" r="1"/>
                                </svg>
                            </div>

                            <p class="mt-3 text-sm font-semibold text-ink-main">
                                Belum ada item
                            </p>

                            <p class="mt-1 text-xs text-ink-subtle">
                                Pilih produk untuk memulai transaksi.
                            </p>
                        </div>
                    `;

                    btnBayar.disabled = true;
                    updateTotals(0);
                    updateMobileCartSummary();
                    return;
                }

                container.innerHTML = items.map(item => `
                    <div class="flex gap-3 border-b border-surface-border py-3 first:pt-0 last:border-b-0">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-lg bg-surface-ivory text-ink-subtle">
                            ${item.image_url
                                ? `<img src="/storage/${escapeHtml(item.image_url)}" alt="${escapeHtml(item.base_name)}" class="h-full w-full object-cover">`
                                : `<svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="m21 15-5-5L5 21"/></svg>`
                            }
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="line-clamp-2 text-sm font-semibold text-ink-main">${escapeHtml(item.name)}</p>
                            ${item.notes ? `<p class="mt-0.5 text-xs italic text-ink-subtle">Catatan: ${escapeHtml(item.notes)}</p>` : ''}
                            <p class="mt-1 text-xs text-ink-muted">${formatRupiah(item.price)} × ${item.qty}</p>
                            <p class="mt-1 text-sm font-bold text-brand-800">${formatRupiah(Number(item.price) * Number(item.qty))}</p>
                        </div>

                        <div class="flex shrink-0 items-center gap-1 self-center">
                            <button type="button" aria-label="Kurangi jumlah"
                                onclick="changeQty('${item.cart_key}', -1)"
                                class="flex h-7 w-7 items-center justify-center rounded-md border border-surface-border text-ink-muted hover:bg-surface-ivory">−</button>
                            <span class="min-w-5 text-center text-sm font-semibold text-ink-main">${item.qty}</span>
                            <button type="button" aria-label="Tambah jumlah"
                                onclick="changeQty('${item.cart_key}', 1)"
                                class="flex h-7 w-7 items-center justify-center rounded-md bg-brand-50 text-brand-800 hover:bg-brand-100">+</button>
                        </div>
                    </div>
                `).join('');

                updateTotals(getSubtotal());
                updateMobileCartSummary();
                btnBayar.disabled = false;
            }

            function updateTotals(subtotal) {
                const tax = calculateTax(subtotal);
                const discount = calculatePromoDiscount(selectedPromotion, subtotal);
                const total = subtotal + tax - discount;

                document.getElementById('taxLabel').textContent =
                    taxEnabled && taxRate > 0 ? `Pajak (${taxRate}%)` : 'Pajak';

                document.getElementById('subtotal').textContent = formatRupiah(subtotal);
                document.getElementById('taxVal').textContent = formatRupiah(tax);
                document.getElementById('totalVal').textContent = formatRupiah(total);

                const discountRow = document.getElementById('discountRow');
                const discountVal = document.getElementById('discountVal');

                if (discountRow && discountVal) {
                    if (discount > 0) {
                        discountRow.classList.remove('hidden');
                        discountRow.classList.add('flex');
                        discountVal.textContent = '− ' + formatRupiah(discount);
                    } else {
                        discountRow.classList.add('hidden');
                        discountRow.classList.remove('flex');
                    }
                }
            }

            /*
            |--------------------------------------------------------------------------
            | CATEGORY AND SEARCH
            |--------------------------------------------------------------------------
            */

            let activeCategoryId = null;
            let searchQuery = '';

            function renderProducts() {
                const grid = document.getElementById('prodGrid');
                const empty = document.getElementById('productEmpty');
                const title = document.getElementById('productEmptyTitle');
                const description = document.getElementById('productEmptyText');

                const filtered = products.filter(product => {
                    const categoryMatch = activeCategoryId === null ||
                        String(product.category_id) === String(activeCategoryId);

                    const searchMatch = String(product.name || '')
                        .toLowerCase()
                        .includes(searchQuery.toLowerCase());

                    return categoryMatch && searchMatch;
                });

                if (!filtered.length) {
                    grid.innerHTML = '';
                    empty.classList.remove('hidden');
                    empty.classList.add('flex');

                    const hasProducts = products.some(product => {
                        const categoryMatch = activeCategoryId === null ||
                            String(product.category_id) === String(activeCategoryId);

                        return categoryMatch;
                    });

                    title.textContent = hasProducts ? 'Produk Tidak Ditemukan' : 'Belum Ada Produk';
                    description.textContent = hasProducts ?
                        'Coba gunakan kata kunci pencarian yang berbeda.' :
                        activeCategoryId === null ?
                        'Belum ada produk yang tersedia untuk ditampilkan.' :
                        'Tidak ada produk pada kategori ini.';

                    return;
                }

                empty.classList.add('hidden');
                empty.classList.remove('flex');

                grid.innerHTML = filtered.map(product => {
                    const stock = Number(product.stock || 0);
                    const isOut = product.product_kind !== 'service' && stock <= 0;

                    return `
                        <button type="button"
                            data-product-id="${escapeHtml(product.id)}"
                            data-category="${escapeHtml(product.category_id ?? '')}"
                            ${isOut ? 'disabled' : ''}
                            onclick="addToCart('${escapeHtml(product.id)}')"
                            class="product-card group min-w-0 overflow-hidden rounded-xl border border-surface-border bg-surface-card text-left transition hover:border-brand-300 hover:shadow-card-hover disabled:cursor-not-allowed disabled:opacity-60">

                            <div class="aspect-square w-20 shrink-0 overflow-hidden rounded-lg bg-surface-ivory sm:w-full">
                                ${product.image_url
                                    ? `<img src="/storage/${escapeHtml(product.image_url)}" alt="${escapeHtml(product.name)}" class="h-full w-full object-cover transition duration-200 group-hover:scale-105" loading="lazy">`
                                    : `<div class="flex h-full items-center justify-center text-ink-subtle"><svg class="h-9 w-9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="m21 15-5-5L5 21"/></svg></div>`
                                }
                            </div>

                            <div class="p-3">
                                <p class="line-clamp-2 min-h-10 text-sm font-semibold text-ink-main">${escapeHtml(product.name)}</p>
                                <div class="mt-1 flex flex-wrap gap-1">
                                    ${product.has_variants ? `
                                        <span class="rounded bg-blue-50 px-1.5 py-0.5 text-[10px] font-semibold text-blue-700">
                                            ${product.variants.length} pilihan
                                        </span>
                                    ` : ''}
                                    ${product.has_modifiers ? `
                                        <span class="rounded bg-purple-50 px-1.5 py-0.5 text-[10px] font-semibold text-purple-700">
                                            ${product.modifier_groups.length} tambahan
                                        </span>
                                    ` : ''}
                                </div>
                                <p class="mt-2 text-sm font-bold text-brand-800">${formatRupiah(product.price)}</p>
                                <div class="mt-2 flex items-center justify-between gap-2">
                                    <span class="text-xs text-ink-subtle">${product.product_kind === 'service' ? 'Jasa' : `Stok: ${stock}`}</span>
                                    ${isOut
                                        ? `<span class="rounded-md bg-red-50 px-2 py-1 text-xs font-semibold text-red-700">Habis</span>`
                                        : `<span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800">+</span>`
                                    }
                                </div>
                            </div>
                        </button>
                    `;
                }).join('');
            }

            function setCategory(categoryId, button) {
                activeCategoryId =
                    categoryId === null || categoryId === '' ?
                    null :
                    String(categoryId);

                const categoryTabs = document.getElementById('categoryTabs');

                if (!categoryTabs || !button) return;

                // Reset seluruh tombol ke tampilan nonaktif
                categoryTabs.querySelectorAll('button').forEach(tab => {
                    tab.classList.remove(
                        'border-brand-800',
                        'bg-brand-800',
                        'text-white',
                        'font-semibold'
                    );

                    tab.classList.add(
                        'border-surface-border',
                        'bg-surface-card',
                        'text-ink-muted',
                        'font-medium'
                    );
                });

                // Aktifkan tombol yang dipilih
                button.classList.remove(
                    'border-surface-border',
                    'bg-surface-card',
                    'text-ink-muted',
                    'font-medium'
                );

                button.classList.add(
                    'border-brand-800',
                    'bg-brand-800',
                    'text-white',
                    'font-semibold'
                );

                renderProducts();
            }

            document.getElementById('productSearch')?.addEventListener('input', event => {
                searchQuery = event.target.value.trim();
                renderProducts();
            });

            function openPayment() {
                const items = Object.values(cart)
                    .filter(item => Number(item.qty) > 0);

                if (!items.length) return;

                if (!paymentMethods.length) {
                    showToast({
                        type: 'warning',
                        title: 'Pembayaran Tidak Tersedia',
                        message: 'Belum ada metode pembayaran yang tersedia.',
                    });
                    return;
                }

                selMethod = paymentMethods[0].id;
                selectedMember = null;

                renderPaymentModal();

                const overlay = document.getElementById('payOverlay');
                overlay.classList.remove('hidden');
                overlay.classList.add('flex');
            }

            /*
            |--------------------------------------------------------------------------
            | CASH AND PAYMENT SUCCESS
            |--------------------------------------------------------------------------
            */

            function calcChange() {
                const input = document.getElementById('cashInput');
                const changeVal = document.getElementById('changeVal');

                if (!input || !changeVal) return;

                const rawValue = input.value.replace(/\D/g, '');
                input.value = rawValue ? Number(rawValue).toLocaleString('id-ID') : '';

                const cash = Number(rawValue) || 0;
                changeVal.textContent = cash < getTotal() ?
                    '—' :
                    formatRupiah(cash - getTotal());
            }

            function showPaymentSuccess(data) {
                const payment = getSelectedPayment();
                const isCash = isCashPayment();
                const change = Number(data.change_amount || 0);

                const paymentName = escapeHtml(
                    payment?.payment_method?.name || 'Pembayaran'
                );

                const orderNumber = escapeHtml(data.order_number || '-');

                const amount = formatRupiah(
                    isCash ? change : data.total
                );

                const amountLabel = isCash
                    ? 'Kembalian'
                    : 'Total pembayaran';

                document.getElementById('payBody').innerHTML = `
                    <div class="px-5 py-8 sm:px-7">

                        <!-- Status -->
                        <div class="flex flex-col items-center text-center">

                            <div class="
                                flex h-16 w-16 items-center justify-center
                                rounded-full bg-brand-50 text-brand-800
                            ">
                                <svg
                                    class="h-8 w-8"
                                    viewBox="0 0 28 28"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2.2"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    aria-hidden="true"
                                >
                                    <path d="M5 14l6 6 12-10"/>
                                </svg>
                            </div>

                            <h3 class="mt-4 text-xl font-bold tracking-tight text-ink-main">
                                Pembayaran berhasil
                            </h3>

                            <p class="mt-1 text-sm text-ink-muted">
                                Transaksi berhasil diproses.
                            </p>

                        </div>

                        <!-- Nominal -->
                        <div class="mt-7 text-center">

                            <p class="text-3xl font-bold tracking-tight text-brand-800">
                                ${amount}
                            </p>

                            <p class="mt-1 text-sm text-ink-muted">
                                ${amountLabel}
                            </p>

                        </div>

                        <!-- Informasi transaksi -->
                        <div class="mt-7 rounded-xl border border-surface-border bg-surface-ivory p-4">

                            <div class="flex items-center justify-between gap-3">

                                <div class="min-w-0">
                                    <p class="text-xs text-ink-muted">
                                        Metode pembayaran
                                    </p>

                                    <p class="mt-1 truncate text-sm font-semibold text-ink-main">
                                        ${paymentName}
                                    </p>
                                </div>

                                <div class="
                                    flex h-9 w-9 shrink-0 items-center justify-center
                                    rounded-lg bg-white text-brand-800
                                ">
                                    <svg
                                        class="h-5 w-5"
                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        aria-hidden="true"
                                    >
                                        <rect x="3" y="5" width="18" height="14" rx="2"/>
                                        <path d="M3 10h18"/>
                                    </svg>
                                </div>

                            </div>

                            <div class="my-3 border-t border-dashed border-surface-border"></div>

                            <div class="flex items-center justify-between gap-3">

                                <div class="min-w-0">
                                    <p class="text-xs text-ink-muted">
                                        Nomor transaksi
                                    </p>

                                    <p class="mt-1 break-all text-sm font-semibold text-ink-main">
                                        ${orderNumber}
                                    </p>
                                </div>

                                <span class="
                                    shrink-0 rounded-full bg-brand-50
                                    px-2.5 py-1 text-xs font-semibold text-brand-800
                                ">
                                    Lunas
                                </span>

                            </div>

                        </div>

                    </div>
                `;

                document.getElementById('payFooter').innerHTML = `
                    <div class="border-t border-surface-border px-5 py-4 sm:px-7">

                        <button
                            type="button"
                            class="
                                w-full rounded-xl bg-brand-800 px-4 py-3
                                text-sm font-semibold text-white
                                transition-colors duration-150
                                hover:bg-brand-900
                                active:scale-[0.99]
                                focus:outline-none focus:ring-2
                                focus:ring-brand-500 focus:ring-offset-2
                            "
                            onclick="finishTx()"
                        >
                            Selesai
                        </button>

                    </div>
                `;
            }

            function finishTx() {
                showToast({
                    type: 'success',
                    title: 'Transaksi Selesai',
                    message: 'Data transaksi berhasil disimpan.',
                });

                setTimeout(() => {
                    window.location.reload();
                }, 1200);
            }

            function closePayment() {
                resetQrisPaymentAttempt();

                // Jangan tutup modal saat checkout sedang diproses.
                if (isProcessing) return;

                const overlay = document.getElementById('payOverlay');

                if (!overlay) return;

                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
            }

            function toggleMobileCart(show) {
                const cartPanel = document.getElementById('cashierCart');
                const backdrop = document.getElementById('mobileCartBackdrop');

                if (!cartPanel || !backdrop) return;

                if (show) {
                    backdrop.classList.remove('hidden');

                    requestAnimationFrame(() => {
                        backdrop.classList.remove('opacity-0');
                        cartPanel.classList.remove('translate-y-full');
                    });

                    document.body.classList.add('overflow-hidden');
                } else {
                    cartPanel.classList.add('translate-y-full');
                    backdrop.classList.add('opacity-0');
                    document.body.classList.remove('overflow-hidden');

                    setTimeout(() => {
                        backdrop.classList.add('hidden');
                    }, 300);
                }
            }

            function updateMobileCartSummary() {
                const items = Object.values(cart).filter(item => Number(item.qty) > 0);

                const count = items.reduce(
                    (sum, item) => sum + Number(item.qty),
                    0
                );

                const total = getTotal();

                const countElement = document.getElementById('mobileCartCount');
                const totalElement = document.getElementById('mobileCartTotal');

                if (countElement) {
                    countElement.textContent = `${count} item`;
                }

                if (totalElement) {
                    totalElement.textContent = `${formatRupiah(total)}`;
                }
            }
        </script>
    @endpush
