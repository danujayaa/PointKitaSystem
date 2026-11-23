<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk — PointKita</title>
    <meta content="web_standard" name="shell-type" />
    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet" />
    <link href="https://fonts.googleapis.com" rel="preconnect" />
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect" />
    <link
        href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <style>
        .login-error {
            padding: 12px 14px;
            border: 1px solid #F2C6C6;
            border-radius: 10px;
            background: #FCEBEB;
            color: #A32D2D;
            font-size: 13px;
        }

        .login-success {
            padding: 12px 14px;
            border: 1px solid #C0DD97;
            border-radius: 10px;
            background: #EAF3DE;
            color: #27500A;
            font-size: 13px;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-surface-ivory font-sans">
    @include('components.toast')
    <main class="min-h-screen w-full flex flex-col items-center justify-center">
        <div class="w-full max-w-6xl overflow-hidden rounded-xl border border-surface-border bg-white shadow-terminal">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                <!-- Sisi Kiri: Brand Showcase & POS Terminal Live Preview -->
                {{-- Sisi Kiri: Brand Showcase & POS Terminal Live Preview --}}
                <section class="hidden lg:flex flex-col gap-8 bg-brand-50 p-6 sm:p-8 lg:col-span-5 lg:p-10">

                    <div class="flex flex-col gap-4">
                        {{-- Logo --}}
                        <a class="flex items-center group" href="/">
                            <img src="{{ asset('img/logo.svg') }}" alt="Logo PointKita">
                        </a>

                        {{-- Heading --}}
                        <h1
                            class="text-3xl font-bold leading-tight tracking-tight text-ink-main sm:text-4xl">
                            Kendali Toko Lebih Cepat, Rapi &amp; Aman.
                        </h1>

                        <p class="mt-3 text-sm leading-6 text-ink-muted">
                            Kelola kasir, inventori stok, dan laporan omzet harian
                            secara real-time tanpa ribet.
                        </p>
                    </div>

                    {{-- Gambar UMKM: mengisi ruang yang tersedia --}}
                    <div class="relative min-h-48 flex-1 overflow-hidden rounded-xl shadow-subtle">
                        <img src="{{ asset('img/umkm.jpg') }}" alt="Suasana operasional UMKM"
                            class="absolute inset-0 h-full w-full object-cover object-center" loading="lazy">

                        <div
                            class="absolute inset-0 flex items-end bg-gradient-to-t from-brand-950/80 via-brand-900/20 to-transparent p-4">
                            <span class="flex items-center gap-1.5 text-xs font-medium text-white">
                                Solusi praktis untuk operasional UMKM
                            </span>
                        </div>
                    </div>
                </section>
                <!-- Sisi Kanan: Formulir Login Masuk Akun -->
                <section class="flex flex-col justify-center bg-white p-6 sm:p-10 lg:col-span-7 lg:p-12">
                    <div class="p-1 rounded-xl bg-surface-container flex gap-1 mb-space-lg"
                        style="background-color: #F0F4F1; border: 1px solid #DFE7E1;">

                        <button
                            class="flex-1 py-2.5 px-4 rounded-lg font-sans-clean text-[14px] font-semibold text-center transition-all bg-brand-800 text-white flex items-center justify-center gap-2"
                            id="tabOwner" type="button">
                            <span class="material-symbols-outlined text-[18px]">storefront</span>
                            Pemilik Usaha
                        </button>

                        <button
                            class="flex-1 py-2.5 px-4 rounded-lg font-sans-clean text-[14px] font-semibold text-center transition-all text-on-surface-variant flex items-center justify-center gap-2"
                            id="tabCashier" type="button">
                            <span class="material-symbols-outlined text-[18px]">badge</span>
                            Pegawai Outlet
                        </button>

                    </div>
                    <div>
                        {{-- Pesan sukses --}}
                        @if (session('success'))
                            <div class="login-success mb-5" role="status">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- Pesan error login --}}
                        @if (session('error'))
                            <div class="login-error mb-5" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- Pesan validasi --}}
                        @if ($errors->any())
                            <div class="login-error mb-5" role="alert">
                                <p class="mb-1 font-semibold">Login belum berhasil.</p>
                                <ul class="list-inside list-disc space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        <form class="flex flex-col gap-5" method="POST" action="{{ route('login') }}" id="ownerForm">
                            @csrf
                            <!-- Field: Email -->
                            <div class="flex flex-col gap-1.5">
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label class="text-sm font-semibold text-ink-main" for="identifier">
                                        Email
                                    </label>
                                    <span
                                        class="text-on-surface-variant font-normal font-label-sm text-label-sm">Contoh:
                                        nama@tokokita.com</span>
                                </div>

                                <div class="relative flex items-center">
                                    <span
                                        class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3 pointer-events-none">mail</span>
                                    <input
                                        class="w-full h-12 pl-10 pr-4 rounded-lg bg-surface text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest transition-all placeholder:text-outline border border-surface-border"
                                        id="identifier" placeholder="Masukkan Email terdaftar" required=""
                                        type="email" name="email"
                                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" />
                                </div>
                                @error('email')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <!-- Field: Password -->
                            <div class="flex flex-col gap-1.5">
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label class="text-sm font-semibold text-ink-main" for="password">Kata Sandi
                                        Akun</label>
                                    <a class="text-xs font-semibold text-brand-800 hover:text-brand-600 hover:underline"
                                        href="{{ route('password.request') }}">Lupa Kata Sandi?</a>
                                </div>
                                <div class="relative flex items-center">
                                    <span
                                        class="material-symbols-outlined text-[20px] text-on-surface-variant absolute left-3 pointer-events-none">lock</span>
                                    <input
                                        class="w-full h-12 pl-10 pr-4 rounded-lg bg-surface text-on-surface font-body-md text-body-md focus:bg-surface-container-lowest transition-all placeholder:text-outline border border-surface-border"
                                        id="password" placeholder="Masukkan kata sandi" required="" type="password"
                                        name="password"
                                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" />
                                    <button
                                        class="absolute right-3 text-brand-800 text-on-surface-variant hover:text-on-surface transition-colors p-1 flex items-center justify-center"
                                        id="togglePassword" type="button">
                                        <span class="material-symbols-outlined text-[20px]"
                                            id="eyeIcon">visibility</span>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <!-- Checkbox Ingat Saya -->
                            <div class="flex items-center justify-between pt-1">
                                <label class="flex items-center gap-2.5 cursor-pointer">
                                    <input {{ old('remember') ? 'checked' : '' }}
                                        class="w-4 h-4 rounded bg-surface-container text-primary-container focus:ring-0 focus:outline-none cursor-pointer"
                                        type="checkbox" name="remember" value="1" />
                                    <span class="font-body-sm text-body-sm text-on-surface-variant">Ingat
                                        saya</span>
                                </label>
                            </div>
                            <!-- Tombol Submit Utama -->

                            <button
                                class="mt-1 flex min-h-12 w-full items-center justify-center gap-2
                                rounded-lg bg-brand-800 px-4 py-3 text-sm font-semibold text-white
                                shadow-subtle
                                transition-all duration-300 ease-out
                                hover:-translate-y-0.5 hover:bg-brand-900 hover:shadow-card-hover
                                active:translate-y-0 active:scale-[0.98]
                                focus-visible:outline-none focus-visible:ring-2
                                focus-visible:ring-brand-400 focus-visible:ring-offset-2"
                                type="submit">
                                <span
                                    class="material-symbols-outlined text-[20px] transition-transform duration-300 group-hover:scale-110">
                                    login
                                </span>

                                Masuk
                            </button>
                        </form>

                        <form class="hidden flex flex-col gap-5" id="cashierForm" method="POST"
                            action="{{ route('login.cashier') }}">
                            @csrf
                            {{-- Field: Kode Toko --}}
                            <div class="flex flex-col gap-1.5">
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label class="text-sm font-semibold text-ink-main" for="outletId">
                                        Kode Toko / Outlet ID
                                    </label>
                                    <span class="text-on-surface-variant font-normal font-label-sm text-label-sm">
                                        Contoh: PK-7889
                                    </span>
                                </div>

                                <div class="relative flex items-center">
                                    <span
                                        class="material-symbols-outlined absolute left-3 pointer-events-none text-[20px] text-on-surface-variant">
                                        store
                                    </span>

                                    <input
                                        class="w-full h-12 pl-10 pr-4 rounded-lg bg-surface text-on-surface font-body-md text-body-md
                                        transition-all placeholder:text-outline border border-surface-border
                                        focus:bg-surface-container-lowest focus:outline-none
                                        focus-visible:ring-2 focus-visible:ring-brand-400"
                                        id="outletId" name="store_code" placeholder="Masukkan kode toko"
                                        type="text" autocomplete="off" required />
                                </div>
                            </div>

                            {{-- Field: PIN Pegawai --}}
                            <div class="flex flex-col gap-1.5">
                                <div class="mb-2 flex items-center justify-between gap-3">
                                    <label class="text-sm font-semibold text-ink-main" for="cashierPin">
                                        PIN Pegawai
                                    </label>
                                    <span class="text-on-surface-variant font-normal font-label-sm text-label-sm">
                                        6 angka
                                    </span>
                                </div>

                                <div class="relative flex items-center">
                                    <span
                                        class="material-symbols-outlined absolute left-3 pointer-events-none text-[20px] text-on-surface-variant">
                                        pin
                                    </span>

                                    <input
                                        class="w-full h-12 pl-10 pr-4 rounded-lg bg-surface text-on-surface font-body-md text-body-md
                                        tracking-[0.5em] text-center transition-all placeholder:text-outline
                                        border border-surface-border focus:bg-surface-container-lowest
                                        focus:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                                        id="cashierPin" name="pin" maxlength="6" inputmode="numeric"
                                        pattern="[0-9]{6}" placeholder="••••••" type="password" autocomplete="off"
                                        required />
                                </div>
                            </div>

                            {{-- Numpad PIN --}}
                            <div class="grid grid-cols-3 gap-2 pt-1">
                                @foreach (['1', '2', '3', '4', '5', '6', '7', '8', '9'] as $number)
                                    <button
                                        class="numpad-btn h-11 rounded-lg border border-surface-border bg-surface
                                        text-on-surface text-base font-semibold
                                        transition-all duration-200 hover:bg-surface-container
                                        hover:border-brand-300 active:scale-[0.97]
                                        focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-brand-400"
                                        type="button">
                                        {{ $number }}
                                    </button>
                                @endforeach

                                <button
                                    class="h-11 rounded-lg border border-surface-border bg-surface
                                    text-on-surface-variant text-xs font-semibold
                                    transition-all duration-200 hover:bg-surface-container
                                    active:scale-[0.97]"
                                    id="numpadClear" type="button">
                                    Hapus
                                </button>

                                <button
                                    class="numpad-btn h-11 rounded-lg border border-surface-border bg-surface
                                    text-on-surface text-base font-semibold
                                    transition-all duration-200 hover:bg-surface-container
                                    hover:border-brand-300 active:scale-[0.97]"
                                    type="button">
                                    0
                                </button>

                                <button
                                    class="h-11 flex items-center justify-center rounded-lg border border-surface-border
                                    bg-surface text-on-surface-variant transition-all duration-200
                                    hover:bg-surface-container active:scale-[0.97]"
                                    id="numpadBack" type="button" aria-label="Hapus satu angka">
                                    <span class="material-symbols-outlined text-[20px]">
                                        backspace
                                    </span>
                                </button>
                            </div>

                            {{-- Submit --}}
                            <button
                                class="mt-1 flex min-h-12 w-full items-center justify-center gap-2
                                rounded-lg bg-brand-800 px-4 py-3 text-sm font-semibold text-white
                                shadow-subtle transition-all duration-300 ease-out
                                hover:-translate-y-0.5 hover:bg-brand-900 hover:shadow-card-hover
                                active:translate-y-0 active:scale-[0.98]
                                focus-visible:outline-none focus-visible:ring-2
                                focus-visible:ring-brand-400 focus-visible:ring-offset-2"
                                type="submit">
                                <span class="material-symbols-outlined text-[20px]">
                                    point_of_sale
                                </span>
                                Masuk
                            </button>
                        </form>
                    </div>
                    <div>

                        <div
                            class="mt-7 flex flex-col items-center justify-between gap-3 border-t border-surface-border pt-5 text-center sm:flex-row sm:text-left">
                            <p class="text-sm text-ink-muted">
                                Belum memiliki toko?
                                <a href="{{ route('register') }}"
                                    class="ml-1 font-semibold text-brand-800 hover:underline">
                                    Daftar sekarang
                                </a>
                            </p>
                        </div>

                        <p class="mt-6 text-start text-xs leading-5 text-ink-subtle">
                            © 2025 PointKita. Hak cipta dilindungi.
                        </p>
                </section>
            </div>
        </div>
    </main>
    <script>
        (function initLoginInteractions() {
            // Toggle Password Visibility
            const togglePasswordBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eyeIcon');

            if (togglePasswordBtn && passwordInput && eyeIcon) {
                togglePasswordBtn.addEventListener('click', function() {
                    const isPass = passwordInput.getAttribute('type') === 'password';
                    passwordInput.setAttribute('type', isPass ? 'text' : 'password');
                    eyeIcon.textContent = isPass ? 'visibility_off' : 'visibility';
                });
            }

            const tabOwner = document.getElementById('tabOwner');
            const tabCashier = document.getElementById('tabCashier');
            const ownerForm = document.getElementById('ownerForm');
            const cashierForm = document.getElementById('cashierForm');

            if (tabOwner && tabCashier && ownerForm && cashierForm) {
                const activeClasses = [
                    'bg-brand-800',
                    'text-white',
                ];

                const inactiveClasses = [
                    'text-on-surface-variant',
                ];

                function setActiveTab(activeTab, inactiveTab, activeForm, inactiveForm) {
                    activeTab.classList.add(...activeClasses);
                    activeTab.classList.remove(...inactiveClasses);

                    inactiveTab.classList.remove(...activeClasses);
                    inactiveTab.classList.add(...inactiveClasses);

                    activeForm.classList.remove('hidden');
                    inactiveForm.classList.add('hidden');
                }

                tabOwner.addEventListener('click', function() {
                    setActiveTab(tabOwner, tabCashier, ownerForm, cashierForm);
                });

                tabCashier.addEventListener('click', function() {
                    setActiveTab(tabCashier, tabOwner, cashierForm, ownerForm);
                });
            }

            // Numpad Touch Input for Cashier PIN
            const pinInput = document.getElementById('cashierPin');
            const numpadButtons = document.querySelectorAll('.numpad-btn');
            const numpadClear = document.getElementById('numpadClear');
            const numpadBack = document.getElementById('numpadBack');

            if (pinInput) {
                numpadButtons.forEach(btn => {
                    btn.addEventListener('click', function() {
                        if (pinInput.value.length < 6) {
                            pinInput.value += this.innerText.trim();
                        }
                    });
                });

                if (numpadClear) {
                    numpadClear.addEventListener('click', function() {
                        pinInput.value = '';
                    });
                }

                if (numpadBack) {
                    numpadBack.addEventListener('click', function() {
                        pinInput.value = pinInput.value.slice(0, -1);
                    });
                }
            }
        })();
    </script>
</body>

</html>
