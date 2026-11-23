@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="min-w-0 space-y-6">
        <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0">
                <h1 class="text-base font-bold tracking-tight text-ink-main sm:text-lg">
                    Selamat datang kembali, {{ auth()->user()->name }}
                </h1>
                <p class="mt-1 text-xs text-ink-muted">
                    @if ($isCashierDashboard)
                        Berikut ringkasan aktivitas Anda hari ini.
                    @else
                        Berikut ringkasan aktivitas bisnis Anda.
                    @endif
                </p>
            </div>

            <div class="flex w-fit shrink-0 flex-wrap items-center gap-2">
                {{-- Role Pengguna --}}
                <div
                    class="inline-flex items-center gap-2 rounded-xl border border-brand-200 bg-brand-50 px-3.5 py-2.5 text-xs font-semibold text-brand-800">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>

                    <span>
                        {{ $roleLabel }}
                    </span>
                </div>

                {{-- Tanggal --}}
                <div
                    class="inline-flex items-center gap-2 rounded-xl border border-surface-border bg-surface-card px-3.5 py-2.5 text-sm font-medium text-ink-muted">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="4" width="18" height="17" rx="2" />
                        <path d="M16 2v4M8 2v4M3 10h18" />
                    </svg>

                    <span id="todayDate" class="text-xs">Memuat tanggal...</span>
                </div>
            </div>
        </header>

        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
            @if ($isCashierDashboard)
                {{-- KASIR: data pribadi + operasional --}}
                <x-metric-card title="Transaksi Saya Hari Ini" :value="number_format($myTodayTransactions, 0, ',', '.')" color="blue">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M7 8h10M7 12h6M7 16h3" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>Transaksi yang Anda layani</x-slot:description>
                </x-metric-card>

                <x-metric-card title="Penjualan Saya Hari Ini" :value="'Rp ' . number_format($myTodaySales, 0, ',', '.')" color="green">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 1v22" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>Total penjualan Anda hari ini</x-slot:description>
                </x-metric-card>

                <x-metric-card title="Item Terjual" :value="number_format($myTodayItemsSold, 0, ',', '.')" color="purple">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M21 16V8l-9-5-9 5v8l9 5 9-5z" />
                            <path d="M3.3 7.7 12 13l8.7-5.3M12 22V13" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>Item yang Anda jual</x-slot:description>
                </x-metric-card>

                <x-metric-card title="Pesanan Pending" :value="number_format($pendingOrders, 0, ',', '.')" color="amber">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="M12 7v5l3 2" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>
                        <span
                            class="{{ $pendingOrders > 0 ? 'font-medium text-amber-600' : 'font-medium text-brand-800' }}">
                            {{ $pendingOrders > 0 ? 'Perlu ditindaklanjuti' : 'Tidak ada antrean' }}
                        </span>
                    </x-slot:description>
                </x-metric-card>
            @else
                {{-- OWNER / MANAGER: data toko --}}
                <x-metric-card title="Penjualan Hari Ini" :value="'Rp ' . number_format($todaySales, 0, ',', '.')" color="green">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 1v22" />
                            <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>
                        <span
                            class="font-semibold {{ $salesGrowth > 0 ? 'text-brand-800' : ($salesGrowth < 0 ? 'text-red-600' : 'text-ink-subtle') }}">
                            @if ($salesGrowth > 0)
                                ↑ {{ abs($salesGrowth) }}%
                            @elseif ($salesGrowth < 0)
                                ↓ {{ abs($salesGrowth) }}%
                            @else
                                —
                            @endif
                        </span>
                        <span class="text-ink-muted">dari kemarin</span>
                    </x-slot:description>
                </x-metric-card>

                <x-metric-card title="Transaksi Hari Ini" :value="number_format($todayTransactions, 0, ',', '.')" color="blue">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <rect x="3" y="4" width="18" height="16" rx="2" />
                            <path d="M7 8h10M7 12h6M7 16h3" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>
                        @if ($averageTransaction > 0)
                            Rata-rata Rp {{ number_format($averageTransaction, 0, ',', '.') }}
                        @else
                            Belum ada transaksi
                        @endif
                    </x-slot:description>
                </x-metric-card>

                <x-metric-card title="Produk Terjual" :value="number_format($todayItemsSold, 0, ',', '.')" color="purple">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M21 16V8l-9-5-9 5v8l9 5 9-5z" />
                            <path d="M3.3 7.7 12 13l8.7-5.3M12 22V13" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>Item terjual hari ini</x-slot:description>
                </x-metric-card>

                <x-metric-card title="Stok Menipis" :value="number_format($lowStockCount, 0, ',', '.')" color="red">
                    <x-slot:icon>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                            <path d="M12 3 2.5 20h19L12 3z" />
                            <path d="M12 9v5" />
                            <circle cx="12" cy="17" r=".8" fill="currentColor" stroke="none" />
                        </svg>
                    </x-slot:icon>
                    <x-slot:description>
                        <span class="{{ $lowStockCount > 0 ? 'font-medium text-red-600' : 'font-medium text-brand-800' }}">
                            {{ $lowStockCount > 0 ? 'Perlu segera diperiksa' : 'Semua stok aman' }}
                        </span>
                    </x-slot:description>
                </x-metric-card>
            @endif
        </section>

        @if ($isCashierDashboard)
            @include('dashboard._cashier')
        @else
            @include('dashboard._owner')
        @endif
    </div>
@endsection

<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* =====================================================
            DATE
        ====================================================== */

        const todayDate = document.getElementById('todayDate');

        if (todayDate) {

            todayDate.textContent = new Intl.DateTimeFormat(
                'id-ID', {
                    weekday: 'long',
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                }
            ).format(new Date());
        }

        /* =====================================================
            SALES CHART
        ====================================================== */
        const canvas = document.getElementById('salesChart');
        if (!canvas) return;
        const salesData = @json($isCashierDashboard ? ['labels' => [], 'sales' => []] : $salesChart);
        new Chart(canvas, {
            type: 'line',
            data: {
                labels: salesData.labels,
                datasets: [{
                    label: 'Penjualan',
                    data: salesData.sales,
                    borderWidth: 2,
                    tension: .35,
                    fill: true,
                    pointRadius: 3,
                    pointHoverRadius: 5
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },

                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return ' Rp ' +
                                    Number(context.raw || 0)
                                    .toLocaleString('id-ID');
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            display: false
                        },
                        border: {
                            display: false
                        },
                        ticks: {
                            font: {
                                size: 10
                            }
                        }
                    },
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: 'rgba(0,0,0,.05)'
                        },
                        ticks: {
                            font: {
                                size: 9
                            },

                            callback: function(value) {
                                if (value >= 1000000) {
                                    return 'Rp ' +
                                        (value / 1000000)
                                        .toFixed(1) +
                                        ' jt';
                                }
                                if (value >= 1000) {
                                    return 'Rp ' +
                                        (value / 1000)
                                        .toFixed(0) +
                                        ' rb';
                                }
                                return 'Rp ' + value;
                            }
                        }
                    }
                }
            }
        });
    });
</script>
