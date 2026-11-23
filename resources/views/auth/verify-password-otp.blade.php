@extends('layouts.auth')

@section('title', 'Verifikasi OTP - PointKita')

@section('content')
    <div class="mx-auto w-full max-w-md">

        <div class="rounded-2xl bg-white px-6 py-9 sm:px-8 sm:py-10">

            {{-- Header --}}
            <div class="flex flex-col items-center text-center">

                {{-- Icon --}}
                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-gray-200 bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-brand-700" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="5" width="18" height="14" rx="2" />
                        <path d="m3 7 9 6 9-6" />
                        <path d="m16 16 2 2 4-4" />
                    </svg>
                </div>

                <h1 class="mt-5 text-2xl font-bold tracking-tight text-ink-main">
                    Verifikasi OTP
                </h1>

                <p class="mt-2 max-w-xs text-sm leading-6 text-ink-muted">
                    Kami telah mengirimkan kode OTP untuk mengatur ulang password ke alamat email <span class="text-sm font-semibold text-ink-main">{{ $email }}</span>
                </p>
            </div>

            {{-- Status Berhasil --}}
            @if (session('status'))
                <div role="status"
                    class="mt-6 flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-green-600"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="m5 12 4 4L19 6" />
                    </svg>

                    <p class="text-sm leading-5 text-green-700">
                        {{ session('status') }}
                    </p>
                </div>
            @endif

            {{-- Error Umum --}}
            @if (session('error'))
                <div role="alert"
                    class="mt-6 flex items-start gap-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="mt-0.5 h-5 w-5 shrink-0 text-red-600" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10" />
                        <path d="M12 8v4m0 4h.01" />
                    </svg>

                    <p class="text-sm leading-5 text-red-700">
                        {{ session('error') }}
                    </p>
                </div>
            @endif

            {{-- Form OTP --}}
            <form action="{{ route('password.verify') }}" method="POST" id="otpForm" class="mt-7">
                @csrf

                <input type="hidden" name="email" value="{{ $email }}">
                <input type="hidden" name="otp" id="otpValue">

                <div>
                    <label class="mb-3 block text-center text-sm font-semibold text-ink-main">
                        Masukkan kode OTP
                    </label>

                    <div id="otpGroup" class="flex justify-center gap-2 sm:gap-3" role="group"
                        aria-label="Enam digit kode OTP">
                        @for ($i = 0; $i < 6; $i++)
                            <input type="text"
                                class="otp-box h-12 w-10 rounded-lg border border-gray-200 bg-white text-center text-lg font-semibold text-ink-main outline-none transition focus:border-brand-600 focus:ring-2 focus:ring-brand-600/15 sm:h-14 sm:w-12 sm:text-xl"
                                inputmode="numeric" pattern="[0-9]" maxlength="1"
                                aria-label="Digit OTP {{ $i + 1 }}"
                                autocomplete="{{ $i === 0 ? 'one-time-code' : 'off' }}"
                                @if ($i === 0) autofocus @endif>
                        @endfor
                    </div>

                    {{-- Error OTP --}}
                    @error('otp')
                        <p role="alert" class="mt-3 text-center text-sm font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    {{-- Error Email --}}
                    @error('email')
                        <p role="alert" class="mt-3 text-center text-sm font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" id="otpSubmit"
                    class="mt-6 flex w-full items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70">
                    <svg id="otpSpinner" class="hidden h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>

                    <span id="otpSubmitText">Verifikasi OTP</span>
                </button>
            </form>

            {{-- Kirim Ulang OTP --}}
            <div class="mt-6 text-center">
                <p class="text-sm text-ink-muted">
                    Tidak menerima kode?
                </p>

                <form action="{{ route('password.resend') }}" method="POST" class="mt-2">
                    @csrf

                    <input type="hidden" name="email" value="{{ $email }}">

                    <button type="submit"
                        class="text-sm font-semibold text-brand-800 transition hover:text-brand-900 hover:underline">
                        Kirim ulang OTP
                    </button>
                </form>
            </div>

            {{-- Kembali ke Login --}}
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

        {{-- Footer --}}
        <p class="mt-6 text-center text-xs text-ink-subtle">
            &copy; 2025 PointKita. Seluruh hak cipta dilindungi.
        </p>

    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const boxes = Array.from(
                document.querySelectorAll('#otpGroup .otp-box')
            );

            const group = document.getElementById('otpGroup');
            const hiddenInput = document.getElementById('otpValue');
            const form = document.getElementById('otpForm');
            const submitBtn = document.getElementById('otpSubmit');
            const submitText = document.getElementById('otpSubmitText');
            const spinner = document.getElementById('otpSpinner');

            if (!boxes.length || !group || !hiddenInput || !form || !submitBtn) {
                return;
            }

            let isSubmitting = false;

            // Sinkronisasi nilai OTP
            function syncOtp() {
                const value = boxes.map(box => box.value).join('');

                hiddenInput.value = value;

                boxes.forEach(box => {
                    box.classList.toggle('filled', box.value !== '');
                });

                return value;
            }

            // Loading tombol
            function setLoading() {
                isSubmitting = true;
                submitBtn.disabled = true;
                spinner.classList.remove('hidden');
                submitText.textContent = 'Memverifikasi...';
            }

            // Submit OTP
            function submitOtp() {
                const value = syncOtp();

                if (value.length !== boxes.length || isSubmitting) {
                    return;
                }

                setLoading();
                form.requestSubmit();
            }

            // Input OTP
            boxes.forEach((box, index) => {

                box.addEventListener('input', function() {
                    this.value = this.value.replace(/\D/g, '').slice(0, 1);

                    const value = syncOtp();

                    if (this.value && index < boxes.length - 1) {
                        boxes[index + 1].focus();
                    }

                    if (value.length === boxes.length) {
                        submitOtp();
                    }
                });

                // Navigasi keyboard
                box.addEventListener('keydown', function(event) {

                    if (event.key === 'Backspace') {
                        if (this.value) {
                            this.value = '';
                            syncOtp();
                        } else if (index > 0) {
                            boxes[index - 1].focus();
                        }
                    }

                    if (event.key === 'ArrowLeft' && index > 0) {
                        event.preventDefault();
                        boxes[index - 1].focus();
                    }

                    if (event.key === 'ArrowRight' && index < boxes.length - 1) {
                        event.preventDefault();
                        boxes[index + 1].focus();
                    }
                });

                // Paste OTP
                box.addEventListener('paste', function(event) {
                    event.preventDefault();

                    const digits = (
                            event.clipboardData.getData('text') || ''
                        )
                        .replace(/\D/g, '')
                        .slice(0, boxes.length);

                    if (!digits) return;

                    digits.split('').forEach((digit, offset) => {
                        if (boxes[offset]) {
                            boxes[offset].value = digit;
                        }
                    });

                    const value = syncOtp();
                    const nextEmpty = boxes.find(input => !input.value);

                    if (nextEmpty) {
                        nextEmpty.focus();
                    } else {
                        boxes[boxes.length - 1].focus();
                    }

                    if (value.length === boxes.length) {
                        submitOtp();
                    }
                });
            });

            // Validasi sebelum submit
            form.addEventListener('submit', function(event) {
                const value = syncOtp();

                if (value.length !== boxes.length) {
                    event.preventDefault();

                    const firstEmpty = boxes.find(box => !box.value);

                    if (firstEmpty) {
                        firstEmpty.focus();
                    }

                    return;
                }

                if (isSubmitting) {
                    return;
                }

                setLoading();
            });

            // Animasi ketika OTP salah
            @if ($errors->has('otp'))
                group.classList.add('shake');

                setTimeout(() => {
                    group.classList.remove('shake');
                }, 400);
            @endif
        });
    </script>
@endpush
