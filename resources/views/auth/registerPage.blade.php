<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Daftar — PointKita</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200"
        rel="stylesheet">

    <link
        href="https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .register-error {
            padding: 12px 14px;
            border: 1px solid #F2C6C6;
            border-radius: 10px;
            background: #FCEBEB;
            color: #A32D2D;
            font-size: 13px;
        }

        .register-success {
            padding: 12px 14px;
            border: 1px solid #C0DD97;
            border-radius: 10px;
            background: #EAF3DE;
            color: #27500A;
            font-size: 13px;
        }

        .register-input {
            width: 100%;
            height: 48px;
            padding: 0 42px;
            border: 1px solid #E2E0D8;
            border-radius: 10px;
            background: #F7F6F2;
            color: #1E1E1C;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 13px;
            outline: none;
            transition: border-color .2s, background .2s, box-shadow .2s;
        }

        .register-input::placeholder {
            color: #888780;
        }

        .register-input:focus {
            border-color: #639922;
            background: #FFFFFF;
            box-shadow: 0 0 0 3px rgba(99, 153, 34, .12);
        }

        .register-input.input-error {
            border-color: #E24B4A;
            background: #FFFFFF;
        }

        .register-input.input-success {
            border-color: #639922;
            background: #FFFFFF;
        }

        .register-input::-ms-reveal,
        .register-input::-ms-clear {
            display: none;
        }

        .toggle-password {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 5px;
            color: #5F5E5A;
            transition: color .2s;
        }

        .toggle-password:hover {
            color: #27500A;
        }

        .email-check-message,
        .password-match {
            display: block;
            margin-top: 6px;
            font-size: 11px;
            line-height: 1.5;
        }

        .email-check-message:empty {
            display: none;
        }

        .email-check-message.checking {
            color: #888780;
        }

        .email-check-message.success,
        .password-match-success {
            color: #3B6D11;
        }

        .email-check-message.error,
        .password-match-error {
            color: #A32D2D;
        }

        .password-match {
            display: none;
        }

        .pw-strength {
            margin-top: 9px;
        }

        .pw-bars {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 5px;
        }

        .pw-bar {
            height: 4px;
            border-radius: 999px;
            background: #E2E0D8;
            transition: background .2s;
        }

        .pw-bar.weak {
            background: #E24B4A;
        }

        .pw-bar.medium {
            background: #BA7517;
        }

        .pw-bar.strong {
            background: #639922;
        }

        .pw-label {
            display: block;
            margin-top: 5px;
            font-size: 11px;
            font-weight: 600;
        }

        .terms-checkbox {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 2px;
            accent-color: #3B6D11;
            cursor: pointer;
        }

        .terms-error {
            color: #A32D2D;
        }

        .register-link {
            color: #27500A;
            font-weight: 600;
            transition: color .2s;
        }

        .register-link:hover {
            color: #639922;
            text-decoration: underline;
        }

        .register-submit {
            display: flex;
            min-height: 48px;
            width: 100%;
            align-items: center;
            justify-content: center;
            gap: 8px;
            border-radius: 10px;
            background: #27500A;
            padding: 12px 16px;
            color: #FFFFFF;
            font-size: 13px;
            font-weight: 600;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .06);
            transition: background .2s, transform .2s, box-shadow .2s;
        }

        .register-submit:hover {
            background: #1E3F08;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .08);
            transform: translateY(-1px);
        }

        .register-submit:active {
            transform: scale(.98);
        }

        .register-submit:focus-visible {
            outline: 2px solid #639922;
            outline-offset: 2px;
        }

        @media (max-width: 640px) {
            .register-main {
                padding: 16px;
            }

            .register-card {
                border-radius: 14px;
            }
        }
    </style>
</head>

<body class="min-h-screen bg-surface-ivory font-sans text-ink-main">

    @include('components.toast')

    <main class="register-main flex min-h-screen w-full items-center justify-center p-2 sm:p-4">
        <div
            class="register-card w-full max-w-6xl overflow-hidden rounded-xl border border-surface-border bg-white shadow-terminal">
            <div class="grid grid-cols-1 lg:grid-cols-12">
                {{-- PANEL KIRI: BRAND --}}
                <section
                    class="relative hidden flex-col gap-4 overflow-hidden bg-brand-50 p-4 sm:p-6 lg:col-span-5 lg:flex lg:p-8">

                    <a class="relative z-10 flex items-center" href="/">
                        <img src="{{ asset('img/logo.svg') }}" alt="Logo PointKita" class="h-auto max-w-full">
                    </a>

                    <div class="relative z-10 flex flex-col items-start gap-3">
                        <h1
                            class="text-3xl font-bold leading-tight tracking-tight text-ink-main sm:text-4xl">
                            Kelola Bisnis Lebih
                            <span class="text-brand-800">Mudah.</span>
                        </h1>

                        <p class="max-w-md text-sm leading-6 text-ink-muted">
                            Ubah cara mencatat stok dan kasir harian dari manual ke sistem POS pintar yang ringan di
                            semua jenis gawai.
                        </p>
                    </div>

                    <div
                        class="relative mt-auto min-h-[280px] flex-1 overflow-hidden rounded-2xl border border-brand-200/70 shadow-subtle sm:min-h-[340px]">

                        <img src="{{ asset('img/umkm2.jpg') }}" alt="Aktivitas usaha UMKM"
                            class="absolute inset-0 h-full w-full object-cover object-center" loading="eager">

                        <div class="absolute inset-0 bg-gradient-to-t from-brand-950/65 via-transparent to-transparent">
                        </div>

                        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
                            <p class="max-w-sm text-base font-medium leading-6 text-white sm:text-lg">
                                Satu tempat untuk mengelola transaksi, stok, dan perkembangan bisnis Anda.
                            </p>
                            <div class="mt-3 h-1 w-10 rounded-full bg-brand-300"></div>
                        </div>
                    </div>
                </section>

                {{-- PANEL KANAN: FORM REGISTER --}}
                <section class="flex flex-col justify-center bg-white p-4 sm:p-8 lg:col-span-7 lg:p-8 xl:p-10">
                    <div class="mx-auto w-full max-w-xl">
                        {{-- HEADER --}}
                        <div class="mb-5">
                            <p class="mb-2 text-xs font-semibold uppercase tracking-widest text-brand-800">
                                Daftar dan mulai kelola bisnis Anda
                            </p>
                        </div>

                        {{-- PESAN SUKSES --}}
                        @if (session('success'))
                            <div class="register-success mb-5" role="status">
                                {{ session('success') }}
                            </div>
                        @endif

                        {{-- PESAN ERROR --}}
                        @if (session('error'))
                            <div class="register-error mb-5" role="alert">
                                {{ session('error') }}
                            </div>
                        @endif

                        {{-- PESAN VALIDASI --}}
                        @if ($errors->any())
                            <div class="register-error mb-5" role="alert">

                                <p class="mb-2 font-semibold">
                                    Periksa kembali data Anda.
                                </p>

                                <ul class="list-inside list-disc space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>

                            </div>
                        @endif

                        <form class="flex flex-col gap-5" method="POST" action="{{ route('register') }}">
                            @csrf
                            {{-- NAMA LENGKAP --}}
                            <div class="flex flex-col gap-1.5">

                                <label class="text-sm font-semibold text-ink-main" for="name">
                                    Nama Lengkap
                                </label>

                                <div class="relative flex items-center">

                                    <span
                                        class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-ink-subtle">
                                        person
                                    </span>

                                    <input class="register-input {{ $errors->has('name') ? 'input-error' : '' }}"
                                        style="padding-left: 42px;" id="name" name="name" type="text"
                                        placeholder="Masukkan nama lengkap" value="{{ old('name') }}"
                                        autocomplete="name" maxlength="100"
                                        aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}" required>
                                </div>

                                @error('name')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- EMAIL --}}
                            <div class="flex flex-col gap-1.5">

                                <div class="flex items-center justify-between gap-3">

                                    <label class="text-sm font-semibold text-ink-main" for="email">
                                        Alamat Email
                                    </label>

                                    <span class="text-xs text-ink-subtle">
                                        Contoh: nama@tokokita.com
                                    </span>

                                </div>

                                <div class="relative flex items-center">

                                    <span
                                        class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-ink-subtle">
                                        mail
                                    </span>

                                    <input class="register-input {{ $errors->has('email') ? 'input-error' : '' }}"
                                        id="email" name="email" type="email" placeholder="Masukkan alamat email"
                                        value="{{ old('email') }}" autocomplete="email" maxlength="255"
                                        aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}" required>
                                </div>

                                <div id="emailCheckMessage" class="email-check-message" aria-live="polite">
                                </div>

                                @error('email')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- PASSWORD --}}
                            <div class="flex flex-col gap-1.5">

                                <label class="text-sm font-semibold text-ink-main" for="password">
                                    Kata Sandi
                                </label>

                                <div class="relative flex items-center">

                                    <span
                                        class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-ink-subtle">
                                        lock
                                    </span>

                                    <input class="register-input {{ $errors->has('password') ? 'input-error' : '' }}"
                                        id="password" name="password" type="password" placeholder="Minimal 8 karakter"
                                        autocomplete="new-password"
                                        aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}" required>

                                    <button class="toggle-password" type="button" data-password-toggle="password"
                                        aria-label="Tampilkan kata sandi" aria-pressed="false">

                                        <span class="material-symbols-outlined text-[20px]">
                                            visibility
                                        </span>

                                    </button>

                                </div>

                                {{-- INDIKATOR KEKUATAN PASSWORD --}}
                                <div class="pw-strength" id="pwStrength" style="display: none;">

                                    <div class="pw-bars">
                                        <div class="pw-bar" id="bar1"></div>
                                        <div class="pw-bar" id="bar2"></div>
                                        <div class="pw-bar" id="bar3"></div>
                                        <div class="pw-bar" id="bar4"></div>
                                    </div>

                                    <span class="pw-label" id="pwLabel">
                                        —
                                    </span>

                                </div>

                                @error('password')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- KONFIRMASI PASSWORD --}}
                            <div class="flex flex-col gap-1.5">

                                <label class="text-sm font-semibold text-ink-main" for="password_confirmation">
                                    Konfirmasi Kata Sandi
                                </label>

                                <div id="passwordConfirmationWrap" class="relative flex items-center">

                                    <span
                                        class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-ink-subtle">
                                        lock_reset
                                    </span>

                                    <input
                                        class="register-input {{ $errors->has('password_confirmation') ? 'input-error' : '' }}"
                                        id="password_confirmation" name="password_confirmation" type="password"
                                        placeholder="Ulangi kata sandi" autocomplete="new-password"
                                        aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                                        required>

                                    <button class="toggle-password" type="button"
                                        data-password-toggle="password_confirmation"
                                        aria-label="Tampilkan konfirmasi kata sandi" aria-pressed="false">

                                        <span class="material-symbols-outlined text-[20px]">
                                            visibility
                                        </span>

                                    </button>

                                </div>

                                <small id="passwordMatch" class="password-match" aria-live="polite">
                                </small>

                                @error('password_confirmation')
                                    <p class="mt-1 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror

                            </div>

                            {{-- PERSETUJUAN SYARAT DAN PRIVASI --}}
                            <div>

                                <label
                                    class="flex cursor-pointer items-start gap-2.5 text-xs leading-5 text-ink-muted">

                                    <input class="terms-checkbox" type="checkbox" id="terms" name="terms"
                                        value="1" {{ old('terms') ? 'checked' : '' }} required>

                                    <span>
                                        Saya setuju dengan
                                        <button type="button" class="register-link"
                                            onclick="openLegalModal('terms')">
                                            Syarat Penggunaan
                                        </button>
                                        dan
                                        <button type="button" class="register-link"
                                            onclick="openLegalModal('privacy')">
                                            Kebijakan Privasi
                                        </button>
                                        PointKita.
                                    </span>
                                </label>

                                @error('terms')
                                    <p class="mt-2 text-xs text-red-600">
                                        {{ $message }}
                                    </p>
                                @enderror
                            </div>

                            {{-- TOMBOL DAFTAR --}}
                            <button class="register-submit" type="submit">
                                <span class="material-symbols-outlined text-[20px]">
                                    person_add
                                </span>
                                Buat Akun Sekarang
                            </button>

                        </form>

                        {{-- LINK LOGIN --}}
                        <div
                            class="mt-7 flex flex-col items-center justify-between gap-3 border-t border-surface-border pt-5 text-center sm:flex-row sm:text-left">

                            <p class="text-sm text-ink-muted">
                                Sudah punya akun?

                                <a href="{{ route('login') }}"
                                    class="ml-1 font-semibold text-brand-800 hover:underline">
                                    Masuk di sini
                                </a>
                            </p>

                        </div>

                        <p class="mt-6 text-xs leading-5 text-ink-subtle">
                            © 2025 PointKita. Hak cipta dilindungi.
                        </p>
                    </div>
                </section>
            </div>
        </div>
    </main>

    {{-- MODAL SYARAT PENGGUNAAN DAN KEBIJAKAN PRIVASI --}}
    @include('auth.modals.legal-modal')

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const passwordInput = document.getElementById('password');
            const confirmationInput = document.getElementById('password_confirmation');
            const confirmationWrap = document.getElementById('passwordConfirmationWrap');
            const matchMessage = document.getElementById('passwordMatch');

            /*
             * Toggle visibility untuk kedua input password.
             */
            document.querySelectorAll('[data-password-toggle]').forEach(button => {
                button.addEventListener('click', function() {
                    const input = document.getElementById(
                        this.dataset.passwordToggle
                    );

                    const icon = this.querySelector('.material-symbols-outlined');

                    if (!input || !icon) return;

                    const isHidden = input.type === 'password';

                    input.type = isHidden ? 'text' : 'password';
                    icon.textContent = isHidden ? 'visibility_off' : 'visibility';

                    this.setAttribute('aria-pressed', String(isHidden));
                    this.setAttribute(
                        'aria-label',
                        isHidden ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'
                    );
                });
            });

            /*
             * Menghitung kekuatan password.
             */
            function checkStrength(value) {
                const strength = document.getElementById('pwStrength');
                const label = document.getElementById('pwLabel');

                const bars = [
                    document.getElementById('bar1'),
                    document.getElementById('bar2'),
                    document.getElementById('bar3'),
                    document.getElementById('bar4')
                ];

                if (!value) {
                    strength.style.display = 'none';
                    return;
                }

                strength.style.display = 'block';

                let score = 0;

                const hasLower = /[a-z]/.test(value);
                const hasUpper = /[A-Z]/.test(value);
                const hasNumber = /[0-9]/.test(value);
                const hasSymbol = /[^A-Za-z0-9]/.test(value);

                const combinations = [
                    hasLower,
                    hasUpper,
                    hasNumber,
                    hasSymbol
                ].filter(Boolean).length;

                if (value.length >= 8) score++;
                if (value.length >= 12) score++;
                if (combinations >= 2) score++;
                if (combinations >= 3) score++;

                const weakPatterns = [
                    'password',
                    'qwerty',
                    'qwertyuiop',
                    'admin',
                    'letmein',
                    'welcome',
                    'iloveyou',
                    '123456',
                    '12345678',
                    '123456789',
                    '1234567890',
                    'abcdef',
                    'abcdefg'
                ];

                const lowerValue = value.toLowerCase();

                if (weakPatterns.some(pattern => lowerValue.includes(pattern))) {
                    score -= 2;
                }

                if (/0123|1234|2345|3456|4567|5678|6789|7890/.test(value)) {
                    score--;
                }

                if (/(.)\1{2,}/.test(value)) {
                    score--;
                }

                score = Math.max(0, Math.min(score, 4));

                bars.forEach((bar, index) => {
                    bar.className = 'pw-bar';

                    if (index < score) {
                        if (score <= 1) {
                            bar.classList.add('weak');
                        } else if (score === 2) {
                            bar.classList.add('medium');
                        } else {
                            bar.classList.add('strong');
                        }
                    }
                });

                if (score <= 1) {
                    label.textContent = 'Lemah';
                    label.style.color = '#E24B4A';
                } else if (score === 2) {
                    label.textContent = 'Cukup';
                    label.style.color = '#BA7517';
                } else if (score === 3) {
                    label.textContent = 'Kuat';
                    label.style.color = '#3B6D11';
                } else {
                    label.textContent = 'Sangat kuat';
                    label.style.color = '#27500A';
                }
            }

            /*
             * Memeriksa kecocokan password dan konfirmasi.
             */
            function checkPasswordMatch() {
                if (!passwordInput || !confirmationInput || !matchMessage) {
                    return;
                }

                const password = passwordInput.value;
                const confirmation = confirmationInput.value;

                confirmationInput.classList.remove('input-error', 'input-success');
                confirmationWrap.classList.remove('input-error', 'input-success');

                if (confirmation.length === 0) {
                    matchMessage.style.display = 'none';
                    matchMessage.textContent = '';
                    confirmationInput.setAttribute('aria-invalid', 'false');
                    return;
                }

                matchMessage.style.display = 'block';

                if (password !== confirmation) {
                    matchMessage.textContent = 'Password belum sama.';
                    matchMessage.className = 'password-match password-match-error';

                    confirmationInput.classList.add('input-error');
                    confirmationWrap.classList.add('input-error');

                    confirmationInput.setAttribute('aria-invalid', 'true');
                    return;
                }

                matchMessage.textContent = 'Password sudah sama.';
                matchMessage.className = 'password-match password-match-success';

                confirmationInput.classList.add('input-success');
                confirmationWrap.classList.add('input-success');

                confirmationInput.setAttribute('aria-invalid', 'false');
            }

            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    checkStrength(this.value);
                    checkPasswordMatch();
                });
            }

            if (confirmationInput) {
                confirmationInput.addEventListener('input', checkPasswordMatch);
            }

            /*
             * Pengecekan ketersediaan email.
             */
            const emailInput = document.getElementById('email');
            const emailMessage = document.getElementById('emailCheckMessage');

            if (emailInput && emailMessage) {
                let emailTimer = null;
                let activeController = null;

                emailInput.addEventListener('input', function() {
                    const email = this.value.trim();

                    clearTimeout(emailTimer);

                    if (activeController) {
                        activeController.abort();
                        activeController = null;
                    }

                    emailMessage.textContent = '';
                    emailMessage.className = 'email-check-message';

                    if (!email) return;

                    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

                    if (!emailRegex.test(email)) {
                        emailMessage.textContent = 'Format email tidak valid.';
                        emailMessage.classList.add('error');
                        return;
                    }

                    emailMessage.textContent = 'Memeriksa email...';
                    emailMessage.classList.add('checking');

                    emailTimer = setTimeout(async function() {
                        const checkedEmail = email;

                        activeController = new AbortController();

                        try {
                            const response = await fetch(
                                `{{ route('register.check-email') }}?email=${encodeURIComponent(checkedEmail)}`, {
                                    method: 'GET',
                                    headers: {
                                        'Accept': 'application/json',
                                        'X-Requested-With': 'XMLHttpRequest'
                                    },
                                    signal: activeController.signal
                                }
                            );

                            if (!response.ok) {
                                throw new Error('Gagal mengecek email.');
                            }

                            const data = await response.json();

                            if (emailInput.value.trim() !== checkedEmail) {
                                return;
                            }

                            emailMessage.className = 'email-check-message';

                            if (data.available) {
                                emailMessage.textContent = 'Email tersedia.';
                                emailMessage.classList.add('success');
                            } else {
                                emailMessage.textContent = 'Email sudah terdaftar.';
                                emailMessage.classList.add('error');
                            }

                        } catch (error) {
                            if (error.name === 'AbortError') {
                                return;
                            }

                            console.error('Pengecekan email gagal:', error);

                            if (emailInput.value.trim() === checkedEmail) {
                                emailMessage.textContent =
                                    'Email belum dapat diperiksa. Silakan coba lagi.';
                                emailMessage.className = 'email-check-message checking';
                            }
                        }
                    }, 500);
                });
            }
        });

        /*
         * Modal syarat penggunaan dan kebijakan privasi.
         */
        const legalDocuments = {
            terms: @json($terms),
            privacy: @json($privacyPolicy),
        };

        function openLegalModal(type) {
            const legalDocument = legalDocuments[type];

            if (!legalDocument) {
                return;
            }

            const modal = document.getElementById('legalModal');
            const title = document.getElementById('legalModalTitle');
            const version = document.getElementById('legalModalVersion');
            const body = document.getElementById('legalModalBody');

            if (!modal || !title || !version || !body) {
                console.error('Elemen modal legal tidak ditemukan.');
                return;
            }

            title.textContent = legalDocument.title;
            version.textContent = 'Versi ' + legalDocument.version;

            // Dokumen harus berasal dari konten tepercaya yang dikelola aplikasi.
            body.innerHTML = legalDocument.content;

            modal.classList.add('show');
            document.body.classList.add('modal-open');
        }
    </script>

</body>

</html>
