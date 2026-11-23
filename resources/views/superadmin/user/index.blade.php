@extends('layouts.app')

@section('title', 'Kelola Pengguna')

@section('content')
    <div class="min-w-0 space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-xl font-semibold tracking-tight text-ink-main sm:text-2xl">
                    Kelola Pengguna
                </h1>
                <p class="mt-1 text-sm text-ink-muted">
                    Pantau akun, role, toko, dan status pengguna PointKita.
                </p>
            </div>

            {{-- Search --}}
            <form method="GET" action="{{ url()->current() }}" class="w-full lg:max-w-sm">
                <label for="searchUser" class="sr-only">Cari pengguna</label>
                <div class="relative">
                    <svg class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-muted"
                        viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <circle cx="7" cy="7" r="4.5" />
                        <path d="m10.5 10.5 3.5 3.5" />
                    </svg>

                    <input type="search" id="searchUser" name="q" value="{{ request('q') }}"
                        placeholder="Cari nama atau email pengguna..."
                        class="w-full rounded-xl border border-surface-border bg-surface-card py-2.5 pl-10 pr-4 text-sm text-ink-main placeholder:text-ink-subtle shadow-sm outline-none transition focus:border-[#5A8A3A] focus:ring-2 focus:ring-lime-100">
                </div>
            </form>
        </div>

        {{-- Statistics --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total Pengguna --}}
            <x-metric-card title="Total Pengguna" :value="number_format($totalUsers)" color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3" />
                        <path d="M3 21v-1a6 6 0 0 1 12 0v1M16 11a3 3 0 1 0 0-6M18 21v-1a6 6 0 0 0-3-5.2" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Seluruh pengguna terdaftar
                </x-slot:description>
            </x-metric-card>

            {{-- Pengguna Aktif --}}
            <x-metric-card title="Pengguna Aktif" :value="number_format($activeUsers)" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3" />
                        <path d="M3 21v-1a6 6 0 0 1 12 0v1" />
                        <path d="m16 15 2 2 4-5" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Akun berstatus aktif
                </x-slot:description>
            </x-metric-card>

            {{-- Pengguna Nonaktif --}}
            <x-metric-card title="Pengguna Nonaktif" :value="number_format($inactiveUsers)" color="red">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3" />
                        <path d="M3 21v-1a6 6 0 0 1 9-5.2" />
                        <path d="m16 15 5 5m0-5-5 5" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Akun berstatus nonaktif
                </x-slot:description>
            </x-metric-card>

            {{-- Owner / Kasir --}}
            <x-metric-card title="Owner / Kasir" :value="number_format($totalOwners) . ' / ' . number_format($totalCashiers)" color="purple">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="3" />
                        <path d="M5 21a7 7 0 0 1 14 0" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    Jumlah pengguna berdasarkan role
                </x-slot:description>
            </x-metric-card>

        </div>


        {{-- Users table --}}
        <div class="overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">

            <div class="flex flex-col gap-1 border-b border-surface-border px-4 py-4 sm:px-6">
                <h2 class="text-base font-semibold text-ink-main">Daftar Pengguna</h2>
                <p class="text-sm text-ink-muted">
                    Kelola status akun owner, kasir, dan pengguna lainnya.
                </p>
            </div>

            @if ($users->count())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse text-left text-sm">
                        <thead class="bg-surface-ivory">
                            <tr class="border-b border-surface-border">
                                <th class="px-5 py-3.5 font-semibold text-ink-muted">Pengguna</th>
                                <th class="px-5 py-3.5 font-semibold text-ink-muted">Role</th>
                                <th class="px-5 py-3.5 font-semibold text-ink-muted">Toko</th>
                                <th class="px-5 py-3.5 font-semibold text-ink-muted">Status</th>
                                <th class="px-5 py-3.5 text-center font-semibold text-ink-muted">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-surface-border">
                            @foreach ($users as $user)
                                @php
                                    $initials = collect(explode(' ', trim($user->name)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                                        ->implode('');
                                @endphp

                                <tr class="transition hover:bg-surface-ivory/70">
                                    {{-- User information --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-sm font-semibold text-brand-800">
                                                {{ $initials ?: '?' }}
                                            </div>

                                            <div class="min-w-0">
                                                <p class="font-semibold text-ink-main">
                                                    {{ $user->name }}
                                                </p>
                                                <p class="mt-0.5 max-w-xs break-all text-xs text-ink-muted">
                                                    {{ $user->email ?: 'Tidak ada email' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>

                                    {{-- Role --}}
                                    <td class="px-5 py-4">
                                        @php
                                            $role = $user->member?->role;
                                        @endphp

                                        @if ($role === 'owner')
                                            <span class="inline-flex rounded-full bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-700">
                                                Owner
                                            </span>
                                        @elseif ($role === 'cashier')
                                            <span class="inline-flex rounded-full bg-brand-50 px-2.5 py-1 text-xs font-semibold text-brand-800">
                                                Kasir
                                            </span>
                                        @elseif ($role === 'manager')
                                            <span class="inline-flex rounded-full bg-violet-50 px-2.5 py-1 text-xs font-semibold text-violet-700">
                                                Manager
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-700">
                                                {{ ucfirst($role ?? 'Belum terdaftar') }}
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Store --}}
                                    <td class="px-5 py-4">
                                        @if ($user->member?->store)
                                            <span class="font-medium text-ink-main">
                                                {{ $user->member->store->name }}
                                            </span>
                                        @else
                                            <span class="text-ink-subtle">—</span>
                                        @endif
                                    </td>

                                    {{-- Status --}}
                                    <td class="px-5 py-4">
                                        @if ($user->is_active)
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                                Aktif
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                                                <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Status actions only --}}
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            @if ((string) $user->id !== (string) auth()->id())
                                                @if ($user->is_active)
                                                    <button type="button" title="Nonaktifkan pengguna"
                                                        aria-label="Nonaktifkan {{ $user->name }}"
                                                        onclick="deactivateUser(@js((string) $user->id))"
                                                        class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-3 py-2 text-xs font-semibold text-red-700 transition hover:border-red-300 hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-200">
                                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                                            <circle cx="8" cy="8" r="6.5" />
                                                            <path d="m5.5 5.5 5 5m0-5-5 5" />
                                                        </svg>
                                                        <span>Nonaktifkan</span>
                                                    </button>
                                                @else
                                                    <button type="button" title="Aktifkan pengguna"
                                                        aria-label="Aktifkan {{ $user->name }}"
                                                        onclick="activateUser(@js((string) $user->id))"
                                                        class="inline-flex items-center gap-2 rounded-lg border border-brand-200 bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-800 transition hover:border-brand-300 hover:bg-brand-100 focus:outline-none focus:ring-2 focus:ring-brand-200">
                                                        <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none"
                                                            stroke="currentColor" stroke-width="1.6" aria-hidden="true">
                                                            <circle cx="8" cy="8" r="6.5" />
                                                            <path d="m4.5 8.2 2.5 2.3 4.5-5" />
                                                        </svg>
                                                        <span>Aktifkan</span>
                                                    </button>
                                                @endif
                                            @else
                                                <span class="text-xs text-ink-subtle">Akun Anda</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                {{-- Empty state --}}
                <div class="px-5 py-14 text-center">
                    <div
                        class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-ivory text-ink-muted">
                        <svg class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.5" aria-hidden="true">
                            <circle cx="7.5" cy="7" r="3" />
                            <path d="M1 17c0-3 2.9-5.5 6.5-5.5" />
                            <circle cx="14" cy="9" r="3" />
                            <path d="M19 17c0-3-2.2-5.5-5-5.5s-5 2.5-5 5.5" />
                        </svg>
                    </div>

                    <h3 class="mt-4 font-semibold text-ink-main">
                        {{ request('q') ? 'Pengguna Tidak Ditemukan' : 'Belum Ada Pengguna' }}
                    </h3>
                    <p class="mt-1 text-sm text-ink-muted">
                        {{ request('q') ? 'Coba gunakan nama atau kata kunci pencarian lain.' : 'Belum ada pengguna yang terdaftar.' }}
                    </p>

                    @if (request('q'))
                        <a href="{{ url()->current() }}"
                            class="mt-4 inline-flex items-center rounded-lg px-3 py-2 text-sm font-semibold text-brand-800 transition hover:bg-brand-50">
                            Hapus pencarian
                        </a>
                    @endif
                </div>
            @endif

            {{-- Pagination --}}
            <div
                class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-xs text-ink-muted">
                    Menampilkan
                    <span
                        class="font-semibold text-ink-main">{{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}</span>
                    dari
                    <span class="font-semibold text-ink-main">{{ $users->total() }}</span>
                    pengguna
                </p>

                <div class="flex flex-wrap items-center gap-1.5">
                    {{-- Previous --}}
                    @if ($users->onFirstPage())
                        <span
                            class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m10 3-5 5 5 5" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $users->previousPageUrl() }}" aria-label="Halaman sebelumnya"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main">
                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m10 3-5 5 5 5" />
                            </svg>
                        </a>
                    @endif

                    {{-- Page numbers --}}
                    @foreach ($users->getUrlRange(max(1, $users->currentPage() - 2), min($users->lastPage(), $users->currentPage() + 2)) as $page => $url)
                        @if ($page == $users->currentPage())
                            <span aria-current="page"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-brand-800 bg-brand-800 px-3 text-sm font-semibold text-white">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $url }}"
                                class="inline-flex h-9 min-w-9 items-center justify-center rounded-lg border border-surface-border bg-white px-3 text-sm font-medium text-ink-muted transition hover:bg-brand-50 hover:text-brand-800">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next --}}
                    @if ($users->hasMorePages())
                        <a href="{{ $users->nextPageUrl() }}" aria-label="Halaman berikutnya"
                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted transition hover:bg-surface-ivory hover:text-ink-main">
                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m6 3 5 5-5 5" />
                            </svg>
                        </a>
                    @else
                        <span
                            class="inline-flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-surface-border text-ink-subtle opacity-50">
                            <svg class="h-4 w-4" viewBox="0 0 16 16" fill="none" stroke="currentColor"
                                stroke-width="1.7" aria-hidden="true">
                                <path d="m6 3 5 5-5 5" />
                            </svg>
                        </span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <script>
        const ROUTE_USER_UPDATE_BASE = @json(url('superadmin/user'));
        const USER_CSRF_TOKEN = @json(csrf_token());

        function deactivateUser(id) {
            if (!id) return;

            openConfirm({
                title: 'Nonaktifkan Pengguna',
                message: 'Apakah Anda yakin ingin menonaktifkan pengguna ini?',
                action: () => {
                    submitUserStatus(
                        `${ROUTE_USER_UPDATE_BASE}/${encodeURIComponent(id)}`,
                        'DELETE'
                    );
                }
            });
        }

        function activateUser(id) {
            if (!id) return;

            openConfirm({
                title: 'Aktifkan Pengguna',
                message: 'Apakah Anda yakin ingin mengaktifkan kembali pengguna ini?',
                action: () => {
                    submitUserStatus(
                        `${ROUTE_USER_UPDATE_BASE}/${encodeURIComponent(id)}/activate`,
                        'PATCH'
                    );
                }
            });
        }

        function submitUserStatus(action, method) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = action;
            form.className = 'hidden';

            const csrfInput = document.createElement('input');
            csrfInput.type = 'hidden';
            csrfInput.name = '_token';
            csrfInput.value = USER_CSRF_TOKEN;
            form.appendChild(csrfInput);

            const methodInput = document.createElement('input');
            methodInput.type = 'hidden';
            methodInput.name = '_method';
            methodInput.value = method;
            form.appendChild(methodInput);

            document.body.appendChild(form);
            form.submit();
        }
    </script>
@endsection
