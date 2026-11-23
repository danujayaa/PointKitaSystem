@extends('layouts.auth')

@section('title', 'Password Baru - PointKita')

@section('content')
    <div class="w-full max-w-md mx-auto">

        <div class="rounded-2xl bg-white px-6 py-9 sm:px-8 sm:py-10">

            {{-- HEADER --}}
            <div class="flex flex-col items-center text-center">

                {{-- ICON --}}
                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-gray-200 bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                        class="text-brand-700">

                        <rect x="4" y="10" width="16" height="11" rx="2.5" />
                        <path d="M8 10V7a4 4 0 018 0v3" />
                        <path d="M12 14v3" />
                    </svg>
                </div>

                <h1 class="mt-5 text-2xl font-bold tracking-tight text-ink-main">
                    Buat Password Baru
                </h1>

                <p class="mt-2 max-w-xs text-sm leading-6 text-ink-muted">
                    Buat password baru yang kuat untuk melindungi akun PointKita Anda.
                </p>
            </div>

            {{-- STATUS --}}
            @if (session('status'))
                <div class="mt-6 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-green-600" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m5 12 4 4L19 6" />
                    </svg>

                    <p class="text-sm leading-5 text-green-700">
                        {{ session('status') }}
                    </p>
                </div>
            @endif

            {{-- FORM --}}
            <form action="{{ route('password.update') }}" method="POST" id="resetPasswordForm" class="mt-7 space-y-5">

                @csrf

                {{-- PASSWORD BARU --}}
                <div>
                    <label for="password" class="mb-2 block text-sm font-semibold text-ink-main">
                        Password Baru
                    </label>

                    <div class="relative">
                        <input type="password" name="password" id="password" placeholder="Masukkan password baru"
                            autocomplete="new-password" required
                            aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                            @if ($errors->has('password')) aria-describedby="password-error" @endif
                            class="block w-full rounded-lg border px-3.5 py-3 pr-11 text-sm text-ink-main placeholder:text-ink-subtle focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15
                            @error('password')
                                border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-500/15
                            @else
                                border-gray-200 bg-white
                            @enderror">

                        <button type="button"
                            class="password-toggle absolute inset-y-0 right-0 flex items-center px-3.5 text-ink-muted transition hover:text-brand-700"
                            data-target="password" aria-label="Tampilkan password" aria-pressed="false">

                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"
                                stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>

                    {{-- INDIKATOR KEKUATAN --}}
                    <div id="pwStrength" class="mt-3 hidden" aria-live="polite">
                        <div class="mb-2 flex gap-1.5" aria-hidden="true">
                            <div id="bar1" class="h-1.5 flex-1 rounded-full bg-gray-200 transition-colors"></div>
                            <div id="bar2" class="h-1.5 flex-1 rounded-full bg-gray-200 transition-colors"></div>
                            <div id="bar3" class="h-1.5 flex-1 rounded-full bg-gray-200 transition-colors"></div>
                            <div id="bar4" class="h-1.5 flex-1 rounded-full bg-gray-200 transition-colors"></div>
                        </div>

                        <p class="flex items-center justify-between gap-2 text-xs">
                            <span class="text-ink-muted">Kekuatan password</span>
                            <span id="pwLabel" class="font-semibold text-ink-muted">—</span>
                        </p>
                    </div>

                    @error('password')
                        <p id="password-error" role="alert" class="mt-2 flex items-center gap-1.5 text-xs text-red-600">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4m0 4h.01" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-ink-main">
                        Konfirmasi Password
                    </label>

                    <div class="relative">
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            placeholder="Ulangi password baru" autocomplete="new-password" required
                            aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                            @if ($errors->has('password_confirmation')) aria-describedby="confirmation-error" @endif
                            class="block w-full rounded-lg border border-gray-200 bg-white px-3.5 py-3 pr-11 text-sm text-ink-main placeholder:text-ink-subtle focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15">

                        <button type="button"
                            class="password-toggle absolute inset-y-0 right-0 flex items-center px-3.5 text-ink-muted transition hover:text-brand-700"
                            data-target="password_confirmation" aria-label="Tampilkan konfirmasi password"
                            aria-pressed="false">

                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M2.5 12s3.5-7 9.5-7 9.5 7 9.5 7-3.5 7-9.5 7-9.5-7-9.5-7z" />
                                <circle cx="12" cy="12" r="3" />
                            </svg>
                        </button>
                    </div>

                    <p id="passwordMatch" class="mt-2 hidden text-xs font-medium" aria-live="polite"></p>

                    @error('password_confirmation')
                        <p id="confirmation-error" role="alert"
                            class="mt-2 flex items-center gap-1.5 text-xs text-red-600">
                            <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4m0 4h.01" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- TIPS PASSWORD --}}
                <div class="rounded-lg border border-gray-200 bg-gray-50 px-4 py-3.5">

                    <p class="mb-2 text-xs font-semibold text-ink-main">
                        Tips membuat password
                    </p>

                    <ul class="space-y-1.5 text-xs leading-5 text-ink-muted">
                        <li class="flex items-start gap-2">
                            <span class="text-brand-700">•</span>
                            Gunakan minimal 8 karakter.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-brand-700">•</span>
                            Kombinasikan huruf besar, huruf kecil, angka, dan simbol.
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="text-brand-700">•</span>
                            Hindari password umum atau mudah ditebak.
                        </li>
                    </ul>
                </div>

                {{-- SUBMIT --}}
                <button type="submit" id="submitButton"
                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70">

                    <svg id="loadingSpinner" class="hidden h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>

                    <span id="submitText">Simpan Password</span>
                </button>
            </form>

            {{-- BACK TO LOGIN --}}
            <div class="mt-6 text-center">
                <a href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 text-sm font-medium text-ink-muted transition hover:text-brand-700">

                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m12 19-7-7 7-7" />
                        <path d="M19 12H5" />
                    </svg>

                    Kembali ke halaman login
                </a>
            </div>

        </div>

        {{-- FOOTER --}}
        <p class="mt-6 text-center text-xs text-ink-subtle">
            &copy; 2025 PointKita. Seluruh hak cipta dilindungi.
        </p>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('resetPasswordForm');
            const passwordInput = document.getElementById('password');
            const confirmationInput = document.getElementById('password_confirmation');
            const strengthEl = document.getElementById('pwStrength');
            const strengthLabel = document.getElementById('pwLabel');
            const matchMessage = document.getElementById('passwordMatch');
            const button = document.getElementById('submitButton');
            const spinner = document.getElementById('loadingSpinner');
            const buttonText = document.getElementById('submitText');
            const confirmationWrap = confirmationInput.closest('.relative');

            if (!form || !passwordInput || !confirmationInput || !button) return;

            const bars = [1, 2, 3, 4].map(index =>
                document.getElementById(`bar${index}`)
            );

            const colors = {
                weak: {
                    bar: 'bg-red-500',
                    text: 'text-red-600',
                    label: 'Lemah',
                },
                medium: {
                    bar: 'bg-amber-500',
                    text: 'text-amber-600',
                    label: 'Cukup',
                },
                strong: {
                    bar: 'bg-lime-600',
                    text: 'text-lime-700',
                    label: 'Kuat',
                },
                veryStrong: {
                    bar: 'bg-green-700',
                    text: 'text-green-800',
                    label: 'Sangat kuat',
                },
            };

            // KEKUATAN PASSWORD
            function checkStrength(value) {
                if (!value) {
                    strengthEl.classList.add('hidden');
                    return;
                }

                strengthEl.classList.remove('hidden');

                let score = 0;

                if (value.length >= 8) score++;
                if (value.length >= 12) score++;

                const hasLower = /[a-z]/.test(value);
                const hasUpper = /[A-Z]/.test(value);
                const hasNumber = /[0-9]/.test(value);
                const hasSymbol = /[^A-Za-z0-9]/.test(value);

                const combinations = [
                    hasLower, hasUpper, hasNumber, hasSymbol
                ].filter(Boolean).length;

                if (combinations >= 2) score++;
                if (combinations >= 3) score++;

                const hasLetter = hasLower || hasUpper;

                if (hasLetter && hasNumber) score++;
                if (hasLetter && hasNumber && hasSymbol) score++;

                const weakPatterns = [
                    'password', 'qwerty', 'qwertyuiop', 'admin',
                    'letmein', 'welcome', 'iloveyou', '123456',
                    '12345678', '123456789', '1234567890',
                    'abcdef', 'abcdefg',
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

                let state;

                if (score <= 1) {
                    state = colors.weak;
                } else if (score === 2) {
                    state = colors.medium;
                } else if (score === 3) {
                    state = colors.strong;
                } else {
                    state = colors.veryStrong;
                }

                bars.forEach((bar, index) => {
                    bar.className = 'h-1.5 flex-1 rounded-full transition-colors';
                    bar.classList.add(
                        index < score ? state.bar : 'bg-gray-200'
                    );
                });

                strengthLabel.textContent = state.label;
                strengthLabel.className = `font-semibold ${state.text}`;
            }

            // KECOCOKAN PASSWORD
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmation = confirmationInput.value;

                confirmationWrap.classList.remove(
                    'border-red-400',
                    'border-green-500',
                    'focus-within:border-red-500',
                    'focus-within:border-green-600',
                    'focus-within:ring-red-500/15',
                    'focus-within:ring-green-600/15'
                );

                confirmationInput.setCustomValidity('');

                if (!confirmation) {
                    matchMessage.classList.add('hidden');
                    matchMessage.textContent = '';
                    confirmationInput.removeAttribute('aria-invalid');
                    return true;
                }

                matchMessage.classList.remove('hidden');

                if (password !== confirmation) {
                    matchMessage.textContent = 'Password belum sama.';
                    matchMessage.className = 'mt-2 text-xs font-medium text-red-600';

                    confirmationWrap.classList.add(
                        'border-red-400',
                        'focus-within:border-red-500',
                        'focus-within:ring-red-500/15'
                    );

                    confirmationInput.setCustomValidity(
                        'Konfirmasi password belum sama.'
                    );

                    confirmationInput.setAttribute('aria-invalid', 'true');

                    return false;
                }

                matchMessage.textContent = 'Password sudah sama.';
                matchMessage.className = 'mt-2 text-xs font-medium text-green-700';

                confirmationWrap.classList.add(
                    'border-green-500',
                    'focus-within:border-green-600',
                    'focus-within:ring-green-600/15'
                );

                confirmationInput.setAttribute('aria-invalid', 'false');

                return true;
            }

            // TOGGLE PASSWORD
            document.querySelectorAll('.password-toggle').forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const input = document.getElementById(this.dataset.target);
                    if (!input) return;

                    const isHidden = input.type === 'password';

                    input.type = isHidden ? 'text' : 'password';

                    this.setAttribute('aria-pressed', String(isHidden));
                    this.setAttribute(
                        'aria-label',
                        isHidden ? 'Sembunyikan password' : 'Tampilkan password'
                    );

                    this.classList.toggle('text-brand-700', isHidden);
                    this.classList.toggle('text-ink-muted', !isHidden);
                });
            });

            // EVENT INPUT
            passwordInput.addEventListener('input', function() {
                checkStrength(this.value);
                checkPasswordMatch();
            });

            confirmationInput.addEventListener('input', checkPasswordMatch);

            // SUBMIT
            form.addEventListener('submit', function(event) {
                if (!checkPasswordMatch()) {
                    event.preventDefault();
                    confirmationInput.focus();
                    return;
                }

                if (!form.checkValidity()) {
                    event.preventDefault();
                    return;
                }

                button.disabled = true;
                spinner.classList.remove('hidden');
                buttonText.textContent = 'Menyimpan password...';
            });
        });
    </script>
@endpush
