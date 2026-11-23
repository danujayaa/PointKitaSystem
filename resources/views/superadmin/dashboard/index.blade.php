@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $formatNumber = fn($number) => number_format($number ?? 0, 0, ',', '.');

        $formatGrowth = function ($growth) {
            if ($growth === null) {
                return 'Belum ada data pembanding';
            }

            if ($growth > 0) {
                return '+' . number_format($growth, 1, ',', '.') . '% dari bulan lalu';
            }

            if ($growth < 0) {
                return number_format($growth, 1, ',', '.') . '% dari bulan lalu';
            }

            return 'Sama dengan bulan lalu';
        };
    @endphp

    <div class="min-w-0 space-y-6">

        {{-- HEADER --}}
        <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <p class="text-xs font-semibold uppercase tracking-wider text-brand-700">
                    Ringkasan platform
                </p>

                <h1 class="mt-1 text-xl font-bold tracking-tight text-ink-main sm:text-2xl">
                    Selamat datang kembali, {{ auth()->user()->name }}
                </h1>

                <p class="mt-1 text-sm text-ink-muted">
                    Pantau pertumbuhan dan kondisi sistem PointKita.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <div class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3 py-2 text-xs font-semibold text-brand-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    </svg>
                    Superadmin
                </div>

                <div class="inline-flex items-center gap-2 rounded-xl border border-surface-border bg-surface-card px-3 py-2 text-xs font-medium text-ink-muted">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    <span id="todayDate">Memuat tanggal...</span>
                </div>
            </div>
        </header>

        {{-- STATISTIK UTAMA --}}
        <section class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">

            <x-metric-card
                title="Total Toko"
                :value="$formatNumber($totalStores)"
                color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V8l7-4 7 4v13M9 21v-5h6v5"/>
                    </svg>
                </x-slot:icon>
                <x-slot:description>
                    {{ $formatNumber($storesThisMonth) }} toko baru bulan ini
                </x-slot:description>
            </x-metric-card>

            <x-metric-card
                title="Total Pengguna"
                :value="$formatNumber($totalUsers)"
                color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="9" cy="8" r="3"/>
                        <path d="M3 21v-1a6 6 0 0 1 12 0v1M16 11a3 3 0 1 0 0-6M18 21v-1a6 6 0 0 0-3-5.2"/>
                    </svg>
                </x-slot:icon>
                <x-slot:description>
                    {{ $formatNumber($usersThisMonth) }} pengguna baru bulan ini
                </x-slot:description>
            </x-metric-card>

            <x-metric-card
                title="Total Owner"
                :value="$formatNumber($totalOwners)"
                color="purple">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 21h18M5 21V8l7-4 7 4v13"/>
                        <circle cx="12" cy="11" r="2"/>
                    </svg>
                </x-slot:icon>
                <x-slot:description>
                    Total {{ $formatNumber($totalOwners) }} pemilik toko
                </x-slot:description>
            </x-metric-card>

            <x-metric-card
                title="Total Member"
                :value="$formatNumber($totalCustomers)"
                color="red">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="3"/>
                        <path d="M5 21a7 7 0 0 1 14 0"/>
                    </svg>
                </x-slot:icon>
                <x-slot:description>
                    {{ $formatNumber($customersThisMonth) }} member baru bulan ini
                </x-slot:description>
            </x-metric-card>

        </section>

        {{-- PERTUMBUHAN PLATFORM --}}
        <section class="min-w-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">

            <div class="flex flex-col gap-3 border-b border-surface-border px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-bold text-ink-main">
                        Pertumbuhan Platform
                    </h2>
                    <p class="mt-1 text-xs text-ink-muted">
                        Perbandingan pendaftaran toko dan pengguna setiap hari.
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-lg bg-surface-ivory px-3 py-2 text-xs font-medium text-ink-muted">
                    30 hari terakhir
                </span>
            </div>

            <div class="p-4 sm:p-5">
                <div class="h-64 min-w-0 sm:h-72">
                    <canvas
                        id="growthChart"
                        role="img"
                        aria-label="Grafik pendaftaran toko dan pengguna selama 30 hari terakhir">
                    </canvas>
                </div>

                <div class="mt-5 grid grid-cols-1 gap-3 border-t border-surface-border pt-4 sm:grid-cols-2">

                    <div class="rounded-xl bg-surface-ivory/70 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-medium text-ink-muted">
                                Pertumbuhan toko
                            </p>
                            <span class="h-2 w-2 rounded-full bg-brand-600"></span>
                        </div>

                        <p class="mt-2 text-base font-bold text-ink-main">
                            {{ $formatGrowth($storeGrowth) }}
                        </p>

                        <p class="mt-1 text-xs text-ink-muted">
                            Bulan sebelumnya:
                            {{ $formatNumber($storesPreviousMonth) }} toko baru
                        </p>
                    </div>

                    <div class="rounded-xl bg-surface-ivory/70 p-4">
                        <div class="flex items-center justify-between gap-2">
                            <p class="text-xs font-medium text-ink-muted">
                                Pertumbuhan pengguna
                            </p>
                            <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                        </div>

                        <p class="mt-2 text-base font-bold text-ink-main">
                            {{ $formatGrowth($userGrowth) }}
                        </p>

                        <p class="mt-1 text-xs text-ink-muted">
                            Bulan sebelumnya:
                            {{ $formatNumber($usersPreviousMonth) }} pengguna baru
                        </p>
                    </div>

                </div>
            </div>
        </section>

        {{-- INFORMASI OPERASIONAL --}}
        <section class="grid min-w-0 grid-cols-1 gap-5 xl:grid-cols-2">

            {{-- AKTIVITAS TERBARU --}}
            <article class="min-w-0 rounded-2xl border border-surface-border bg-surface-card p-5 shadow-subtle">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-ink-main">
                            Aktivitas Terbaru
                        </h2>
                        <p class="mt-1 text-xs text-ink-muted">
                            Pendaftaran toko dan pengguna terbaru.
                        </p>
                    </div>
                </div>

                <div class="mt-4 divide-y divide-surface-border">
                    @forelse ($latestActivities as $activity)
                        <div class="flex min-w-0 items-start gap-3 py-3 first:pt-0 last:pb-0">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl
                                {{ $activity['type'] === 'store' ? 'bg-brand-50 text-brand-800' : 'bg-violet-50 text-violet-700' }}">

                                @if ($activity['type'] === 'store')
                                    <span class="material-symbols-outlined text-[18px]">storefront</span>
                                @else
                                    <span class="material-symbols-outlined text-[18px]">person</span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="text-xs font-semibold text-ink-main">
                                    {{ $activity['title'] }}
                                </p>

                                <p class="mt-1 break-words text-xs leading-relaxed text-ink-muted">
                                    {{ $activity['description'] }}
                                </p>

                                <p class="mt-1.5 text-xs text-ink-subtle">
                                    {{ $activity['created_at']?->locale('id')->diffForHumans() ?? '-' }}
                                </p>
                            </div>

                            <a
                                href="{{ $activity['url'] }}"
                                class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                                Lihat
                            </a>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-ink-muted">
                            Belum ada aktivitas.
                        </p>
                    @endforelse
                </div>
            </article>

            {{-- TOKO TERBARU --}}
            <article class="min-w-0 rounded-2xl border border-surface-border bg-surface-card p-5 shadow-subtle">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-ink-main">
                            Toko Terbaru
                        </h2>
                        <p class="mt-1 text-xs text-ink-muted">
                            Toko yang baru bergabung di PointKita.
                        </p>
                    </div>

                    <a
                        href="{{ route('superadmin.store.index') }}"
                        class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                        Lihat semua
                    </a>
                </div>

                <div class="mt-4 space-y-2">
                    @forelse ($latestStores as $store)
                        <div class="flex min-w-0 items-center gap-3 rounded-xl border border-surface-border p-3 transition hover:bg-surface-ivory/50">

                            <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-50 text-brand-800">
                                <span class="material-symbols-outlined text-[18px]">storefront</span>
                            </div>

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-ink-main">
                                    {{ $store->name }}
                                </p>
                                <p class="mt-1 text-xs text-ink-muted">
                                    Bergabung {{ $store->created_at?->locale('id')->diffForHumans() ?? '-' }}
                                </p>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-ink-muted">
                            Belum ada toko.
                        </p>
                    @endforelse
                </div>
            </article>

            {{-- TOP STORES --}}
            <article class="min-w-0 rounded-2xl border border-surface-border bg-surface-card p-5 shadow-subtle">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-sm font-bold text-ink-main">
                            Top Stores
                        </h2>
                        <p class="mt-1 text-xs text-ink-muted">
                            Toko dengan performa terbaik bulan ini.
                        </p>
                    </div>

                    <a
                        href="{{ route('superadmin.store.index') }}"
                        class="shrink-0 rounded-lg px-2 py-1 text-xs font-semibold text-brand-800 transition hover:bg-brand-50">
                        Lihat semua
                    </a>
                </div>

                <div class="mt-4 space-y-2">
                    @forelse ($topStores as $index => $store)
                        <div class="flex min-w-0 items-center gap-3 rounded-xl border border-surface-border p-3">

                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-xs font-bold
                                {{ $index === 0 ? 'bg-amber-100 text-amber-800' : 'bg-surface-ivory text-ink-muted' }}">
                                {{ $index + 1 }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <p class="truncate text-xs font-semibold text-ink-main">
                                    {{ $store->name }}
                                </p>
                                <p class="mt-1 text-xs text-ink-muted">
                                    {{ $formatNumber($store->total_orders) }} transaksi
                                </p>
                            </div>

                            <p class="shrink-0 text-right text-xs font-bold text-brand-800">
                                Rp {{ $formatNumber((float) $store->total_revenue) }}
                            </p>
                        </div>
                    @empty
                        <p class="py-8 text-center text-xs text-ink-muted">
                            Belum ada transaksi bulan ini.
                        </p>
                    @endforelse
                </div>
            </article>

            {{-- KESEHATAN SISTEM --}}
            <article class="min-w-0 rounded-2xl border border-surface-border bg-surface-card p-5 shadow-subtle">
                <div>
                    <h2 class="text-sm font-bold text-ink-main">
                        Kesehatan Sistem
                    </h2>
                    <p class="mt-1 text-xs text-ink-muted">
                        Informasi kondisi aplikasi dan database.
                    </p>
                </div>

                <div class="mt-5 space-y-4">

                    {{-- STATUS APLIKASI --}}
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                                <path d="m9 12 2 2 4-4"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-ink-main">
                                Aplikasi
                            </p>
                            <p class="mt-1 text-xs text-ink-muted">
                                Dashboard berhasil dimuat
                            </p>
                        </div>

                        <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                            Aktif
                        </span>
                    </div>

                    <div class="border-t border-surface-border"></div>

                    {{-- STATUS DATABASE --}}
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface-ivory text-ink-muted">
                            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="1.8"
                                stroke-linecap="round" stroke-linejoin="round">
                                <ellipse cx="12" cy="5" rx="9" ry="3"/>
                                <path d="M3 5v14c0 1.7 4 3 9 3s9-1.3 9-3V5M3 12c0 1.7 4 3 9 3s9-1.3 9-3"/>
                            </svg>
                        </div>

                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-ink-main">
                                Database
                            </p>
                            <p class="mt-1 text-xs text-ink-muted">
                                Koneksi database
                            </p>
                        </div>

                        @if ($databaseStatus === 'normal')
                            <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                                Terhubung
                            </span>
                        @else
                            <span class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">
                                Bermasalah
                            </span>
                        @endif
                    </div>

                    @if (!empty($databaseInfo))
                        <div class="rounded-xl bg-surface-ivory/70 p-4">
                            <p class="mb-3 text-xs font-semibold text-ink-main">
                                Informasi database
                            </p>

                            <dl class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div>
                                    <dt class="text-xs text-ink-muted">Nama</dt>
                                    <dd class="mt-1 break-all text-xs font-semibold text-ink-main">
                                        {{ $databaseInfo['name'] ?? '-' }}
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-xs text-ink-muted">Ukuran</dt>
                                    <dd class="mt-1 text-xs font-semibold text-ink-main">
                                        {{ number_format($databaseInfo['size_mb'] ?? 0, 2, ',', '.') }} MB
                                    </dd>
                                </div>

                                <div>
                                    <dt class="text-xs text-ink-muted">Driver</dt>
                                    <dd class="mt-1 text-xs font-semibold text-ink-main">
                                        {{ $databaseInfo['driver'] ?? '-' }}
                                    </dd>
                                </div>
                            </dl>
                        </div>
                    @endif

                </div>
            </article>

        </section>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // TANGGAL
            const todayDate = document.getElementById('todayDate');

            if (todayDate) {
                todayDate.textContent = new Intl.DateTimeFormat('id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                }).format(new Date());
            }

            // GRAFIK PERTUMBUHAN
            const canvas = document.getElementById('growthChart');

            if (canvas && typeof Chart !== 'undefined') {
                const chartData = @json($growthChart);

                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: chartData.map(item => item.label),
                        datasets: [{
                                label: 'Toko baru',
                                data: chartData.map(item => item.stores),
                                borderColor: '#639922',
                                backgroundColor: 'rgba(99, 153, 34, 0.10)',
                                fill: true,
                                tension: 0.35,
                                pointRadius: 2,
                                pointHoverRadius: 5,
                                borderWidth: 2
                            },
                            {
                                label: 'Pengguna baru',
                                data: chartData.map(item => item.users),
                                borderColor: '#3b82f6',
                                backgroundColor: 'rgba(59, 130, 246, 0.05)',
                                fill: false,
                                tension: 0.35,
                                pointRadius: 2,
                                pointHoverRadius: 5,
                                borderWidth: 2
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    boxHeight: 8,
                                    padding: 18,
                                    font: {
                                        size: 11
                                    }
                                }
                            },
                            tooltip: {
                                callbacks: {
                                    label: function(context) {
                                        return context.dataset.label + ': ' +
                                            new Intl.NumberFormat('id-ID')
                                            .format(context.parsed.y);
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                grid: {
                                    display: false
                                },
                                ticks: {
                                    maxTicksLimit: 8,
                                    maxRotation: 0,
                                    font: {
                                        size: 10
                                    }
                                },
                                border: {
                                    display: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    precision: 0,
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.15)'
                                },
                                border: {
                                    display: false
                                }
                            }
                        }
                    }
                });
            }
        });
    </script>
@endpush
