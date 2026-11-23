<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Pilih Tipe Bisnis — Setup POS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-[#FAF9F5] font-['Plus_Jakarta_Sans'] text-stone-800 antialiased">

    @include('components.toast')

    <form action="{{ route('store.store') }}" method="POST" id="bizForm">
        @csrf

        <input type="hidden" name="business_type_id" id="businessTypeInput">
        <input type="hidden" name="payment_methods" id="paymentInput">

        <main class="mx-auto min-h-screen w-full max-w-6xl px-4 py-8 sm:px-6 sm:py-12 lg:px-8">

            {{-- HEADER --}}
            <header class="mb-2 sm:mb-10">
                <div class="mt-2 max-w-2xl">
                    <h1 class="mt-4 text-3xl font-extrabold tracking-tight text-[#224229] sm:text-4xl lg:text-5xl">
                        Siapkan toko Anda
                    </h1>

                    <p class="mt-4 max-w-xl text-sm leading-7 text-stone-500 sm:text-base">
                        Lengkapi informasi dasar toko untuk mulai menggunakan PointKita sebagai sistem POS Anda.
                    </p>
                </div>
            </header>

            {{-- FORM CARD --}}
            <div class="overflow-hidden rounded-3xl border border-stone-200 bg-white shadow-sm">

                {{-- INFORMASI TOKO --}}
                <section class="p-5 sm:p-8 lg:p-10">
                    <div class="mb-7 flex items-center gap-4">
                        <span
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-50 text-[#416B27]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                <path d="M4 20V9.5L12 4L20 9.5V20" stroke="currentColor" stroke-width="1.7"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M9 20V14H15V20" stroke="currentColor" stroke-width="1.7"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>

                        <div>
                            <h2 class="text-lg font-bold text-stone-800 sm:text-xl">Informasi Toko</h2>
                            <p class="mt-1 text-sm text-stone-500">Informasi dasar mengenai bisnis Anda.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-x-6 gap-y-6 md:grid-cols-2">

                        {{-- NAMA TOKO --}}
                        <div class="md:col-span-2">
                            <label for="storeNameInput" class="mb-2 block text-sm font-semibold text-stone-700">
                                Nama Bisnis <span class="text-red-500">*</span>
                            </label>

                            <div
                                class="flex items-center gap-3 rounded-xl border border-stone-200 bg-white px-4 transition focus-within:border-[#5A8A3A] focus-within:ring-4 focus-within:ring-[#5A8A3A]/10">
                                <svg class="h-5 w-5 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none">
                                    <path d="M4 10H20M5 10V19H19V10M3 10L5 5H19L21 10M9 19V14H15V19"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>

                                <input type="text" name="name" id="storeNameInput" maxlength="100" required
                                    placeholder="Contoh: Toko Sumber Rejeki" autocomplete="organization"
                                    value="{{ old('name') }}"
                                    class="min-w-0 w-full border-0 bg-transparent py-3.5 text-sm text-stone-800 outline-none ring-0 placeholder:text-stone-400 focus:border-0 focus:ring-0">
                            </div>

                            @error('name')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- JENIS BISNIS --}}
                        <div class="md:col-span-2">
                            <div class="mb-3">
                                <label class="block text-sm font-semibold text-stone-700">
                                    Jenis Bisnis <span class="text-red-500">*</span>
                                </label>
                                <p class="mt-1 text-xs leading-5 text-stone-500">
                                    Pilih jenis bisnis yang paling sesuai dengan toko Anda.
                                </p>
                            </div>

                            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($businessTypes as $type)
                                    <button type="button"
                                        class="business-card group relative flex min-h-36 items-start gap-4 rounded-2xl border border-stone-200 bg-white p-4 text-left transition hover:border-[#5A8A3A]/50 hover:bg-green-50/30 focus:outline-none focus:ring-4 focus:ring-[#5A8A3A]/10"
                                        data-type="{{ $type->slug }}" data-id="{{ $type->id }}"
                                        data-features="{{ $type->description }}" aria-pressed="false">
                                        <span
                                            class="business-check absolute right-3 top-3 hidden h-6 w-6 items-center justify-center rounded-full bg-[#5A8A3A] text-white">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none">
                                                <path d="M5 12.5L9.5 17L19 7.5" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </span>

                                        <span
                                            class="business-card-icon flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-stone-600 transition">
                                            @if ($type->slug === 'restoran')
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                                    <path
                                                        d="M7 3V10M4.5 3V7.5C4.5 9.16 5.62 10.5 7 10.5C8.38 10.5 9.5 9.16 9.5 7.5V3M7 10.5V21M15.5 3V21M15.5 3C18 5 19 7.5 19 10C19 11.1 18.1 12 17 12H15.5"
                                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            @elseif ($type->slug === 'cafe')
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                                    <path d="M5 9H17V14C17 17.31 14.31 20 11 20C7.69 20 5 17.31 5 14V9Z"
                                                        stroke="currentColor" stroke-width="1.7"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M17 11H19C20.1 11 21 11.9 21 13C21 14.1 20.1 15 19 15H17M8 5C8 4 9 3.5 9 2.5M12 5C12 4 13 3.5 13 2.5"
                                                        stroke="currentColor" stroke-width="1.7"
                                                        stroke-linecap="round" />
                                                </svg>
                                            @else
                                                <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                                    <path d="M4 10H20V20H4V10ZM3 10L5 5H19L21 10M8 14H16"
                                                        stroke="currentColor" stroke-width="1.7"
                                                        stroke-linejoin="round" stroke-linecap="round" />
                                                </svg>
                                            @endif
                                        </span>

                                        <span class="business-card-content min-w-0 flex-1 pr-5">
                                            <strong class="block text-sm font-bold text-stone-800">
                                                {{ $type->name }}
                                            </strong>
                                            <small class="mt-2 block text-xs leading-5 text-stone-500">
                                                {{ \Illuminate\Support\Str::limit($type->description, 70) }}
                                            </small>
                                        </span>

                                        <span
                                            class="business-radio absolute bottom-4 right-4 h-4 w-4 rounded-full border-2 border-stone-300"></span>
                                    </button>
                                @endforeach
                            </div>

                            <div id="infoBox"
                                class="mt-4 hidden items-start gap-3 rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" viewBox="0 0 24 24"
                                    fill="none">
                                    <circle cx="12" cy="12" r="9" stroke="currentColor"
                                        stroke-width="1.7" />
                                    <path d="M12 10.5V16" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" />
                                    <circle cx="12" cy="7.5" r="1" fill="currentColor" />
                                </svg>

                                <div>
                                    <strong class="text-sm font-semibold text-blue-900">Fitur yang akan
                                        disesuaikan</strong>
                                    <p id="infoText" class="mt-1 text-sm leading-6 text-blue-800"></p>
                                </div>
                            </div>

                            @error('business_type_id')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- NOMOR TELEPON --}}
                        <div>
                            <label for="phone" class="mb-2 block text-sm font-semibold text-stone-700">
                                Nomor Telepon Bisnis
                            </label>

                            <div
                                class="flex items-center gap-3 rounded-xl border border-stone-200 px-4 transition focus-within:border-[#5A8A3A] focus-within:ring-4 focus-within:ring-[#5A8A3A]/10">
                                <svg class="h-5 w-5 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M6.5 3.5H9L10.5 7L8.5 8.5C9.5 11 11 12.5 13.5 13.5L15 11.5L18.5 13V15.5C18.5 17.43 16.93 19 15 19C9.48 19 5 14.52 5 9C5 7.07 6.57 5.5 8.5 5.5"
                                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>

                                <input type="tel" name="phone" id="phone" placeholder="08xxxxxxxxxx"
                                    autocomplete="tel" value="{{ old('phone') }}"
                                    class="w-full min-w-0 border-0 bg-transparent py-3.5 text-sm outline-none ring-0 placeholder:text-stone-400 focus:ring-0">
                            </div>

                            @error('phone')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- EMAIL --}}
                        <div>
                            <label for="email" class="mb-2 block text-sm font-semibold text-stone-700">
                                Email Bisnis
                            </label>

                            <div
                                class="flex items-center gap-3 rounded-xl border border-stone-200 px-4 transition focus-within:border-[#5A8A3A] focus-within:ring-4 focus-within:ring-[#5A8A3A]/10">
                                <svg class="h-5 w-5 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none">
                                    <rect x="3.5" y="5" width="17" height="14" rx="2"
                                        stroke="currentColor" stroke-width="1.7" />
                                    <path d="M4.5 7L12 13L19.5 7" stroke="currentColor" stroke-width="1.7"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                                <input type="email" name="email" id="email" placeholder="contoh@email.com"
                                    autocomplete="email" value="{{ old('email') }}"
                                    class="w-full min-w-0 border-0 bg-transparent py-3.5 text-sm outline-none ring-0 placeholder:text-stone-400 focus:ring-0">
                            </div>

                            @error('email')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- ALAMAT --}}
                        <div class="md:col-span-2">
                            <label for="address" class="mb-2 block text-sm font-semibold text-stone-700">
                                Alamat Bisnis
                            </label>

                            <div
                                class="flex items-start gap-3 rounded-xl border border-stone-200 px-4 transition focus-within:border-[#5A8A3A] focus-within:ring-4 focus-within:ring-[#5A8A3A]/10">
                                <svg class="mt-3.5 h-5 w-5 shrink-0 text-stone-400" viewBox="0 0 24 24"
                                    fill="none">
                                    <path
                                        d="M12 21C15.5 16.5 18 13.33 18 9.5C18 6.19 15.31 3.5 12 3.5C8.69 3.5 6 6.19 6 9.5C6 13.33 8.5 16.5 12 21Z"
                                        stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                                    <circle cx="12" cy="9.5" r="2.5" stroke="currentColor"
                                        stroke-width="1.7" />
                                </svg>

                                <textarea name="address" id="address" rows="3" placeholder="Contoh: Jl. Pemuda No. 10, Semarang"
                                    class="w-full min-w-0 resize-y border-0 bg-transparent py-3.5 text-sm leading-6 outline-none ring-0 placeholder:text-stone-400 focus:ring-0">{{ old('address') }}</textarea>
                            </div>

                            @error('address')
                                <p class="mt-2 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="timezone" class="mb-2 block text-sm font-semibold text-stone-700">
                                Zona Waktu
                            </label>
                            <select name="timezone" id="timezone"
                                class="w-full rounded-xl border border-stone-200 px-4 py-3.5 text-sm outline-none focus:border-[#5A8A3A] focus:ring-4 focus:ring-[#5A8A3A]/10">
                                @foreach (['Asia/Jakarta' => 'WIB (Asia/Jakarta)', 'Asia/Makassar' => 'WITA (Asia/Makassar)', 'Asia/Jayapura' => 'WIT (Asia/Jayapura)'] as $value => $label)
                                    <option value="{{ $value }}" @selected(old('timezone', 'Asia/Jakarta') === $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </section>

                <div class="h-px bg-stone-100"></div>

                {{-- METODE PEMBAYARAN --}}
                <section class="p-5 sm:p-8 lg:p-10">
                    <div class="mb-7 flex items-center gap-4">
                        <span
                            class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-green-50 text-[#416B27]">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                <rect x="3" y="5" width="18" height="14" rx="2" stroke="currentColor"
                                    stroke-width="1.7" />
                                <path d="M3 10H21M7 15H10" stroke="currentColor" stroke-width="1.7"
                                    stroke-linecap="round" />
                            </svg>
                        </span>

                        <div>
                            <h2 class="text-lg font-bold text-stone-800 sm:text-xl">Metode Pembayaran</h2>
                            <p class="mt-1 text-sm text-stone-500">Pilih metode pembayaran yang tersedia di toko Anda.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($paymentMethods as $method)
                            <button type="button"
                                class="payment-card group flex min-h-24 items-center gap-3 rounded-2xl border border-stone-200 bg-white p-4 text-left transition hover:border-[#5A8A3A]/50 hover:bg-green-50/30 focus:outline-none focus:ring-4 focus:ring-[#5A8A3A]/10"
                                data-id="{{ $method->id }}" aria-pressed="false">
                                <span
                                    class="payment-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-stone-100 text-stone-600 transition">
                                    @if ($method->code === 'tunai')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                            <rect x="3" y="6" width="18" height="12" rx="2"
                                                stroke="currentColor" stroke-width="1.7" />
                                            <circle cx="12" cy="12" r="3" stroke="currentColor"
                                                stroke-width="1.7" />
                                            <path d="M6.5 9.5H6.51M17.5 14.5H17.51" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" />
                                        </svg>
                                    @elseif ($method->code === 'qris')
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                            <rect x="4" y="4" width="6" height="6" stroke="currentColor"
                                                stroke-width="1.7" />
                                            <rect x="14" y="4" width="6" height="6" stroke="currentColor"
                                                stroke-width="1.7" />
                                            <rect x="4" y="14" width="6" height="6" stroke="currentColor"
                                                stroke-width="1.7" />
                                            <path d="M14 14H17V17H20V20H14V14Z" stroke="currentColor"
                                                stroke-width="1.7" stroke-linejoin="round" />
                                        </svg>
                                    @else
                                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none">
                                            <rect x="3" y="5" width="18" height="14" rx="2"
                                                stroke="currentColor" stroke-width="1.7" />
                                            <path d="M3 10H21" stroke="currentColor" stroke-width="1.7" />
                                        </svg>
                                    @endif
                                </span>

                                <span class="payment-content min-w-0 flex-1">
                                    <strong
                                        class="block text-sm font-bold text-stone-800">{{ $method->name }}</strong>
                                    <small class="mt-1 block text-xs leading-5 text-stone-500">Aktifkan untuk transaksi
                                        toko</small>
                                </span>

                                <span
                                    class="payment-check flex h-5 w-5 shrink-0 items-center justify-center rounded-full border-2 border-stone-300 text-white transition">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 12.5L9.5 17L19 7.5" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <p class="mt-5 flex items-start gap-2.5 text-xs leading-6 text-stone-500">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-stone-400" viewBox="0 0 24 24" fill="none">
                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.6" />
                            <path d="M12 10.5V16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                            <circle cx="12" cy="7.5" r="1" fill="currentColor" />
                        </svg>
                        Anda dapat menambahkan atau mengubah metode pembayaran setelah toko selesai dibuat.
                    </p>
                </section>

                {{-- FOOTER --}}
                <footer
                    class="flex flex-col gap-5 border-t border-stone-100 bg-[#FAF9F5] px-5 py-6 sm:flex-row sm:items-center sm:justify-end sm:px-8 lg:px-10">

                    <button type="button" id="btnSubmit" disabled
                        onclick="openConfirm({
                            title: 'Buat Toko',
                            message: 'Apakah Anda yakin ingin membuat toko ini?',
                            action: () => document.getElementById('bizForm').submit()
                        })"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-stone-300 px-6 py-3.5 text-sm font-bold text-white transition disabled:cursor-not-allowed disabled:opacity-70 sm:w-auto">
                        Buat Toko
                    </button>
                </footer>
            </div>

            <p class="mt-6 text-center text-xs text-stone-400">
                © 2025 PointKita · Kelola bisnis tanpa ribet.
            </p>
        </main>
    </form>

    <x-confirm-modal />

    <script src="{{ asset('js/confirm.js') }}"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const bizCards = document.querySelectorAll('.business-card');
            const paymentCards = document.querySelectorAll('.payment-card');

            const btnSubmit = document.getElementById('btnSubmit');
            const businessInput = document.getElementById('businessTypeInput');
            const paymentInput = document.getElementById('paymentInput');

            const infoBox = document.getElementById('infoBox');
            const infoText = document.getElementById('infoText');
            const storeName = document.getElementById('storeNameInput');

            // Inisialisasi dari old() jika ada
            let selectedPayments = parseOldPayments(@json(old('payment_methods')));

            // Set hidden input payment default
            paymentInput.value = JSON.stringify(selectedPayments);

            /* ============================================================
             * BUSINESS TYPE
             * ============================================================ */
            bizCards.forEach(card => {
                card.addEventListener('click', function() {
                    bizCards.forEach(item => resetBusinessCard(item));

                    applyBusinessCardSelected(this);
                    businessInput.value = this.dataset.id;

                    infoText.textContent = this.dataset.features || '';
                    infoBox.classList.remove('hidden');
                    infoBox.classList.add('flex');

                    updateSubmitState();
                });
            });

            function resetBusinessCard(item) {
                item.classList.remove('selected');
                item.setAttribute('aria-pressed', 'false');
                item.classList.remove(
                    'border-[#5A8A3A]', 'bg-green-50/70',
                    'ring-2', 'ring-[#5A8A3A]/10'
                );
                item.classList.add('border-stone-200');

                item.querySelector('.business-check')?.classList.add('hidden');
                item.querySelector('.business-check')?.classList.remove('flex');

                item.querySelector('.business-card-icon')?.classList.remove(
                    'bg-green-100', 'text-[#416B27]'
                );
                item.querySelector('.business-card-icon')?.classList.add(
                    'bg-stone-100', 'text-stone-600'
                );

                item.querySelector('.business-radio')?.classList.remove(
                    'border-[#5A8A3A]', 'bg-[#5A8A3A]', 'ring-4', 'ring-[#5A8A3A]/10'
                );
                item.querySelector('.business-radio')?.classList.add('border-stone-300');
            }

            function applyBusinessCardSelected(item) {
                item.classList.add(
                    'selected', 'border-[#5A8A3A]', 'bg-green-50/70',
                    'ring-2', 'ring-[#5A8A3A]/10'
                );
                item.classList.remove('border-stone-200');
                item.setAttribute('aria-pressed', 'true');

                item.querySelector('.business-check')?.classList.remove('hidden');
                item.querySelector('.business-check')?.classList.add('flex');

                item.querySelector('.business-card-icon')?.classList.remove(
                    'bg-stone-100', 'text-stone-600'
                );
                item.querySelector('.business-card-icon')?.classList.add(
                    'bg-green-100', 'text-[#416B27]'
                );

                item.querySelector('.business-radio')?.classList.remove('border-stone-300');
                item.querySelector('.business-radio')?.classList.add(
                    'border-[#5A8A3A]', 'bg-[#5A8A3A]', 'ring-4', 'ring-[#5A8A3A]/10'
                );
            }

            /* ============================================================
             * PAYMENT METHODS (multi-select)
             * ============================================================ */
            paymentCards.forEach(card => {
                card.addEventListener('click', function() {
                    const id = this.dataset.id;

                    if (selectedPayments.includes(id)) {
                        selectedPayments = selectedPayments.filter(v => v !== id);
                        resetPaymentCard(this);
                    } else {
                        selectedPayments.push(id);
                        applyPaymentCardSelected(this);
                    }

                    paymentInput.value = JSON.stringify(selectedPayments);
                    updateSubmitState();
                });
            });

            function resetPaymentCard(item) {
                item.classList.remove(
                    'selected', 'border-[#5A8A3A]', 'bg-green-50/70',
                    'ring-2', 'ring-[#5A8A3A]/10'
                );
                item.classList.add('border-stone-200');
                item.setAttribute('aria-pressed', 'false');

                item.querySelector('.payment-check')?.classList.remove(
                    'border-[#5A8A3A]', 'bg-[#5A8A3A]'
                );
                item.querySelector('.payment-check')?.classList.add('border-stone-300');

                item.querySelector('.payment-icon')?.classList.remove(
                    'bg-green-100', 'text-[#416B27]'
                );
                item.querySelector('.payment-icon')?.classList.add(
                    'bg-stone-100', 'text-stone-600'
                );
            }

            function applyPaymentCardSelected(item) {
                item.classList.add(
                    'selected', 'border-[#5A8A3A]', 'bg-green-50/70',
                    'ring-2', 'ring-[#5A8A3A]/10'
                );
                item.classList.remove('border-stone-200');
                item.setAttribute('aria-pressed', 'true');

                item.querySelector('.payment-check')?.classList.remove('border-stone-300');
                item.querySelector('.payment-check')?.classList.add(
                    'border-[#5A8A3A]', 'bg-[#5A8A3A]'
                );

                item.querySelector('.payment-icon')?.classList.remove(
                    'bg-stone-100', 'text-stone-600'
                );
                item.querySelector('.payment-icon')?.classList.add(
                    'bg-green-100', 'text-[#416B27]'
                );
            }

            /* ============================================================
             * SUBMIT STATE
             * ============================================================ */
            storeName.addEventListener('input', updateSubmitState);

            function updateSubmitState() {
                const hasStoreName = storeName.value.trim().length > 0;
                const hasBusiness = businessInput.value !== '';
                const hasPayment = selectedPayments.length > 0;

                const canSubmit = hasStoreName && hasBusiness && hasPayment;
                btnSubmit.disabled = !canSubmit;

                btnSubmit.classList.toggle('bg-[#224229]', canSubmit);
                btnSubmit.classList.toggle('hover:bg-[#416B27]', canSubmit);
                btnSubmit.classList.toggle('shadow-md', canSubmit);
                btnSubmit.classList.toggle('bg-stone-300', !canSubmit);
                btnSubmit.classList.toggle('cursor-not-allowed', !canSubmit);
            }

            /* ============================================================
             * RESTORE OLD() — business type
             * ============================================================ */
            const oldBusinessType = @json(old('business_type_id'));

            if (oldBusinessType) {
                const matchedCard = Array.from(bizCards).find(
                    card => card.dataset.id === oldBusinessType
                );

                if (matchedCard) {
                    applyBusinessCardSelected(matchedCard);
                    businessInput.value = oldBusinessType;
                    infoText.textContent = matchedCard.dataset.features || '';
                    infoBox.classList.remove('hidden');
                    infoBox.classList.add('flex');
                } else {
                    console.warn(
                        '[Store Form] business_type_id lama tidak cocok dengan card manapun.',
                        oldBusinessType
                    );
                }
            }

            /* ============================================================
             * RESTORE OLD() — payment methods
             * ============================================================ */
            if (selectedPayments.length > 0) {
                paymentCards.forEach(card => {
                    if (selectedPayments.includes(card.dataset.id)) {
                        applyPaymentCardSelected(card);
                    }
                });
            }

            /* ============================================================
             * INIT
             * ============================================================ */
            updateSubmitState();

            /* ============================================================
             * HELPER
             * ============================================================ */
            function parseOldPayments(raw) {
                if (!raw) return [];

                try {
                    const parsed = JSON.parse(raw);
                    if (Array.isArray(parsed)) {
                        return parsed.filter(id => typeof id === 'string' && id.length > 0);
                    }
                } catch (e) {
                    console.warn('[Store Form] payment_methods lama tidak valid JSON.', raw);
                }

                return [];
            }
        });
    </script>

</body>

</html>
