@extends('layouts.auth')

@section('title', 'Lupa Password - PointKita')

@section('content')
    <div class="w-full max-w-md mx-auto">

        <div class="rounded-2xl bg-white px-6 py-9 sm:px-8 sm:py-10">

            {{-- Header --}}
            <div class="flex flex-col items-center text-center">

                {{-- Icon --}}
                <div class="flex h-12 w-12 items-center justify-center rounded-xl border border-gray-200 bg-white">
                    <svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"
                        class="text-brand-700">
                        <path d="M12 11a2 2 0 0 0-2 2c0 1.5-.3 3-1 4" />
                        <path d="M14 13c0 2-.2 3.5-.8 5" />
                        <path d="M16 13a4 4 0 0 0-8 0c0 2.5-.5 4.5-1.5 6" />
                        <path d="M18 13a6 6 0 0 0-12 0c0 3-.6 5.5-2 7" />
                        <path d="M12 3a10 10 0 0 0-10 10" />
                        <path d="M22 13a10 10 0 0 0-10-10" />
                    </svg>
                </div>

                <h1 class="mt-5 text-2xl font-bold tracking-tight text-ink-main">
                    Lupa Password?
                </h1>

                <p class="mt-2 max-w-xs text-sm leading-6 text-ink-muted">
                    Jangan khawatir, masukkan email akun Anda untuk mendapatkan kode OTP pengaturan ulang password.
                </p>
            </div>

            {{-- Status Berhasil --}}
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

            {{-- Form --}}
            <form action="{{ route('password.email') }}" method="POST" id="recoveryForm" class="mt-7">
                @csrf

                {{-- Email --}}
                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-ink-main">
                        Alamat Email
                    </label>

                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                        placeholder="Masukkan email terdaftar" autocomplete="email" required autofocus
                        class="block w-full rounded-lg border px-3.5 py-3 text-sm text-ink-main placeholder:text-ink-subtle focus:border-brand-600 focus:outline-none focus:ring-2 focus:ring-brand-600/15
                    @error('email')
                        border-red-400 bg-red-50 focus:border-red-500 focus:ring-red-500/15
                    @else
                        border-gray-200 bg-white
                    @enderror">

                    @error('email')
                        <p class="mt-2 flex items-center gap-1.5 text-xs text-red-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 8v4m0 4h.01" />
                            </svg>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Submit --}}
                <button type="submit" id="submitButton"
                    class="mt-5 flex w-full items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-3 text-sm font-semibold text-white transition hover:bg-brand-900 focus:outline-none focus:ring-2 focus:ring-brand-600 focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-70">
                    <svg id="loadingSpinner" class="hidden h-4 w-4 animate-spin" xmlns="http://www.w3.org/2000/svg"
                        fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                            stroke-width="4" />
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8V0C5.373 0 0 5.373 0 12h4z" />
                    </svg>

                    <span id="submitText">Kirim Kode OTP</span>
                </button>
            </form>

            {{-- Back to Login --}}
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
            const form = document.getElementById('recoveryForm');
            const button = document.getElementById('submitButton');
            const spinner = document.getElementById('loadingSpinner');
            const buttonText = document.getElementById('submitText');

            if (!form || !button) return;

            form.addEventListener('submit', function() {
                if (!form.checkValidity()) return;

                button.disabled = true;
                spinner.classList.remove('hidden');
                buttonText.textContent = 'Mengirim kode OTP...';
            });
        });
    </script>
@endpush
