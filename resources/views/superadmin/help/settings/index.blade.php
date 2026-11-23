@extends('layouts.app')

@section('title', 'Monitoring Sistem')

@section('content')
    {{-- PAGE CONTENT --}}
    <div class="min-w-0 space-y-6">

        {{-- PAGE HEADER --}}
        <section
            class="flex flex-col gap-4 rounded-2xl border border-surface-border bg-surface-card p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex min-w-0 items-start gap-4">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-[#3B6D11]">
                    <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        aria-hidden="true">
                        <path d="M12 3 4.5 6v5.5c0 4.6 3.1 8.7 7.5 9.5 4.4-.8 7.5-4.9 7.5-9.5V6L12 3Z" stroke="currentColor"
                            stroke-width="1.7" stroke-linejoin="round" />
                        <path d="m9 12 2 2 4-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </div>

                <div class="min-w-0">
                    <h2 id="systemCheckStatus" class="flex items-center gap-2 text-lg font-semibold tracking-tight text-ink-main sm:text-xl">
                        Status Sistem
                        <span class="relative flex h-8 w-8 shrink-0 items-center justify-center">
                            <svg data-check-icon="loading" class="h-8 w-8 animate-spin text-ink-muted"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2"
                                    opacity=".25" />
                                <path d="M21 12a9 9 0 0 1-9 9" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" />
                            </svg>

                            <svg data-check-icon="success" class="hidden h-8 w-8 text-emerald-600"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>

                            <svg data-check-icon="error" class="hidden h-8 w-8 text-red-600"
                                xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <path d="M12 8v4m0 4h.01" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" />
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" />
                            </svg>
                        </span>
                    </h2>
                    <p class="mt-1 max-w-2xl text-sm leading-6 text-ink-muted">
                        Pantau kondisi layanan utama sistem secara otomatis.
                        Status diperbarui berdasarkan pemeriksaan terbaru.
                    </p>
                </div>
            </div>

            <div class="flex shrink-0 items-center gap-2">
                <div
                    class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3 py-2 text-xs font-medium text-brand-800">
                    <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        aria-hidden="true">
                        <path d="M12 8v4l2.5 2.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" />
                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8" />
                    </svg>
                    Auto Refresh 30 Detik
                </div>
                <button type="button" id="btnRefreshHealth" onclick="refreshHealth()"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#3B6D11] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-[#27500A] focus:outline-none focus:ring-4 focus:ring-lime-100 disabled:cursor-not-allowed disabled:opacity-60 sm:w-auto">
                    <svg id="btnRefreshHealthIcon" class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M20 11a8.1 8.1 0 0 0-14.9-4M4 5v5h5M4 13a8.1 8.1 0 0 0 14.9 4M20 19v-5h-5"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    <span>Periksa Sekarang</span>
                </button>
            </div>
        </section>

        {{-- Health Metrics --}}
        <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

            {{-- Total --}}
            <x-metric-card
                title="Total Layanan"
                :value="count($services)"
                color="blue"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <rect x="4" y="4" width="6" height="6" rx="1" />
                        <rect x="14" y="4" width="6" height="6" rx="1" />
                        <rect x="4" y="14" width="6" height="6" rx="1" />
                        <rect x="14" y="14" width="6" height="6" rx="1" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    <span id="healthTotal">Total layanan terpantau</span>
                </x-slot:description>
            </x-metric-card>

            {{-- Operational --}}
            <x-metric-card
                title="Beroperasi"
                :value="collect($services)->where('status', 'operational')->count()"
                color="green"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    <span id="healthOperational">Layanan berjalan normal</span>
                </x-slot:description>
            </x-metric-card>

            {{-- Degraded --}}
            <x-metric-card
                title="Gangguan"
                :value="collect($services)->where('status', 'degraded')->count()"
                color="purple"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="M12 7v5m0 4h.01" />
                        <path d="m10.3 4.5-7.1 12.3A1.8 1.8 0 0 0 4.8 19.5h14.4a1.8 1.8 0 0 0 1.6-2.7L13.7 4.5a2 2 0 0 0-3.4 0Z"
                            stroke-linejoin="round" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    <span id="healthDegraded">Layanan mengalami gangguan</span>
                </x-slot:description>
            </x-metric-card>

            {{-- Down --}}
            <x-metric-card
                title="Tidak Tersedia"
                :value="collect($services)->where('status', 'down')->count()"
                color="red"
            >
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"
                        aria-hidden="true">
                        <path d="m8 8 8 8M16 8l-8 8" />
                        <circle cx="12" cy="12" r="8.5" />
                    </svg>
                </x-slot:icon>

                <x-slot:description>
                    <span id="healthDown">Layanan tidak dapat diakses</span>
                </x-slot:description>
            </x-metric-card>

        </section>


        {{-- SERVICE SECTION --}}
        <section class="overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-sm">
            <div
                class="flex flex-col gap-3 border-b border-surface-border px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-lg font-semibold text-ink-main">
                        Layanan Sistem
                    </h2>
                    <p class="mt-1 text-sm text-ink-muted">
                        Pemeriksaan otomatis terhadap komponen utama aplikasi.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 text-sm text-ink-muted">
                    <span class="relative flex h-2.5 w-2.5">
                        <span
                            class="absolute inline-flex h-full w-full animate-ping rounded-full bg-emerald-400 opacity-50"></span>
                        <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                    </span>
                    Pemeriksaan real-time
                </div>
            </div>

            <div id="healthServiceGrid" class="grid grid-cols-1 gap-4 p-4 sm:grid-cols-2 sm:p-5 xl:grid-cols-3">
                @foreach ($services as $service)
                    @php
                        $status = $service['status'];

                        $cardStatusClasses = match ($status) {
                            'operational' => 'border-l-4 border-l-emerald-500',
                            'degraded' => 'border-l-4 border-l-amber-500',
                            default => 'border-l-4 border-l-red-500',
                        };

                        $iconStatusClasses = match ($status) {
                            'operational' => 'bg-emerald-50 text-emerald-700',
                            'degraded' => 'bg-amber-50 text-amber-700',
                            default => 'bg-red-50 text-red-700',
                        };

                        $badgeStatusClasses = match ($status) {
                            'operational' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
                            'degraded' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
                            default => 'bg-red-50 text-red-700 ring-red-600/20',
                        };
                    @endphp

                    <article
                        class="health-service-card min-w-0 rounded-xl border border-surface-border {{ $cardStatusClasses }} bg-surface-card p-4 transition-shadow hover:shadow-md sm:p-5"
                        data-service="{{ $service['code'] }}">
                        <div class="flex items-start justify-between gap-3">
                            <div
                                class="health-service-icon flex h-11 w-11 shrink-0 items-center justify-center rounded-xl {{ $iconStatusClasses }}">
                                <svg data-status-icon="operational"
                                    class="{{ $status === 'operational' ? '' : 'hidden' }} h-5 w-5"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    aria-hidden="true">
                                    <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                                <svg data-status-icon="degraded"
                                    class="{{ $status === 'degraded' ? '' : 'hidden' }} h-5 w-5"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    aria-hidden="true">
                                    <path d="M12 7v5m0 4h.01" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" />
                                    <path
                                        d="m10.3 4.5-7.1 12.3A1.8 1.8 0 0 0 4.8 19.5h14.4a1.8 1.8 0 0 0 1.6-2.7L13.7 4.5a2 2 0 0 0-3.4 0Z"
                                        stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                                </svg>

                                <svg data-status-icon="down" class="{{ $status === 'down' ? '' : 'hidden' }} h-5 w-5"
                                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                    aria-hidden="true">
                                    <path d="m8 8 8 8M16 8l-8 8" stroke="currentColor" stroke-width="1.8"
                                        stroke-linecap="round" />
                                    <circle cx="12" cy="12" r="8.5" stroke="currentColor"
                                        stroke-width="1.7" />
                                </svg>
                            </div>

                            <span
                                class="health-status-badge inline-flex max-w-full items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1 ring-inset {{ $badgeStatusClasses }}">
                                <span class="health-status-badge-icon flex h-4 w-4 shrink-0 items-center justify-center">
                                    <svg data-status-icon="operational"
                                        class="{{ $status === 'operational' ? '' : 'hidden' }} h-3.5 w-3.5"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        aria-hidden="true">
                                        <path d="m5 12 4 4L19 6" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>

                                    <svg data-status-icon="degraded"
                                        class="{{ $status === 'degraded' ? '' : 'hidden' }} h-3.5 w-3.5"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        aria-hidden="true">
                                        <path d="M12 7v5m0 4h.01" stroke="currentColor" stroke-width="2.5"
                                            stroke-linecap="round" />
                                    </svg>

                                    <svg data-status-icon="down"
                                        class="{{ $status === 'down' ? '' : 'hidden' }} h-3.5 w-3.5"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                                        aria-hidden="true">
                                        <path d="m8 8 8 8M16 8l-8 8" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" />
                                    </svg>
                                </span>

                                <span class="health-status-label">
                                    {{ $service['status_label'] }}
                                </span>
                            </span>
                        </div>

                        <div class="mt-4 min-w-0">
                            <h3 class="health-service-name break-words text-base font-semibold text-ink-main">
                                {{ $service['name'] }}
                            </h3>

                            <p class="health-service-message mt-2 min-h-10 break-words text-sm leading-5 text-ink-muted">
                                {{ $service['message'] }}
                            </p>
                        </div>

                        <div class="mt-5 flex flex-col gap-3 border-t border-surface-border pt-4 text-xs text-ink-muted">
                            <div class="flex items-center justify-between gap-3">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" aria-hidden="true">
                                        <path d="M12 6v6l3.5 2" stroke="currentColor" stroke-width="1.7"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <circle cx="12" cy="12" r="8.5" stroke="currentColor"
                                            stroke-width="1.7" />
                                    </svg>
                                    Waktu respons
                                </span>

                                <span class="shrink-0 font-semibold tabular-nums text-ink-main">
                                    <span class="response-time-value">{{ $service['response_time'] ?? 0 }}</span> ms
                                </span>
                            </div>

                            <div class="flex items-start justify-between gap-3">
                                <span class="inline-flex items-center gap-1.5">
                                    <svg class="h-4 w-4 shrink-0" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                        fill="none" aria-hidden="true">
                                        <path d="M12 6v6l4 2" stroke="currentColor" stroke-width="1.7"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <circle cx="12" cy="12" r="8.5" stroke="currentColor"
                                            stroke-width="1.7" />
                                    </svg>
                                    Terakhir diperiksa
                                </span>

                                <span
                                    class="service-checked-time max-w-[55%] break-words text-right font-medium text-ink-main">
                                    {{ $service['checked_at'] ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        {{-- MONITORING FOOTER --}}
        <section
            class="flex flex-col gap-4 rounded-2xl border border-surface-border bg-surface-card p-5 shadow-sm sm:flex-row sm:items-center sm:justify-between sm:p-6">
            <div class="flex items-start gap-3">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-[#3B6D11]">
                    <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        aria-hidden="true">
                        <path
                            d="M12 3v4m0 10v4M4.93 4.93l2.83 2.83m8.48 8.48 2.83 2.83M3 12h4m10 0h4M4.93 19.07l2.83-2.83m8.48-8.48 2.83-2.83"
                            stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                    </svg>
                </div>

                <div>
                    <p class="text-sm font-semibold text-ink-main">
                        Monitoring otomatis aktif
                    </p>
                    <p class="mt-1 text-sm leading-5 text-ink-muted">
                        Sistem akan memeriksa ulang layanan secara berkala.
                    </p>
                </div>
            </div>

            <div class="border-t border-surface-border pt-4 sm:border-l sm:border-t-0 sm:pl-6 sm:pt-0">
                <p class="text-xs text-ink-muted">
                    Pemeriksaan terakhir
                </p>
                <p id="healthCheckedAt" class="mt-1 text-sm font-semibold tabular-nums text-ink-main">
                    {{ now()->format('d M Y, H:i:s') }}
                </p>
            </div>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        const healthUrl = @json(route('superadmin.help.settings.health'));

        let healthRefreshing = false;
        let healthRefreshInterval = null;

        const healthStatusClasses = {
            operational: {
                card: ['border-l-emerald-500'],
                icon: ['bg-emerald-50', 'text-emerald-700'],
                badge: ['bg-emerald-50', 'text-emerald-700', 'ring-emerald-600/20'],
            },
            degraded: {
                card: ['border-l-amber-500'],
                icon: ['bg-amber-50', 'text-amber-700'],
                badge: ['bg-amber-50', 'text-amber-700', 'ring-amber-600/20'],
            },
            down: {
                card: ['border-l-red-500'],
                icon: ['bg-red-50', 'text-red-700'],
                badge: ['bg-red-50', 'text-red-700', 'ring-red-600/20'],
            },
        };

        const allStatusClasses = [
            'border-l-emerald-500',
            'border-l-amber-500',
            'border-l-red-500',
            'bg-emerald-50',
            'text-emerald-700',
            'bg-amber-50',
            'text-amber-700',
            'bg-red-50',
            'text-red-700',
            'ring-emerald-600/20',
            'ring-amber-600/20',
            'ring-red-600/20',
        ];

        function normalizeHealthStatus(status) {
            return ['operational', 'degraded', 'down'].includes(status) ?
                status :
                'down';
        }

        function updateStatusIcons(container, status) {
            if (!container) return;

            container.querySelectorAll('[data-status-icon]').forEach(icon => {
                icon.classList.toggle(
                    'hidden',
                    icon.dataset.statusIcon !== status
                );
            });
        }

        function updateCheckIndicator(state, message) {
            const status = document.getElementById('systemCheckStatus');

            if (!status) return;

            status.querySelectorAll('[data-check-icon]').forEach(icon => {
                const shouldShow = icon.dataset.checkIcon === state;

                icon.classList.toggle('hidden', !shouldShow);

                if (icon.dataset.checkIcon === 'loading') {
                    icon.classList.toggle('animate-spin', shouldShow);
                }
            });
        }

        function setRefreshButtonLoading(loading) {
            const button = document.getElementById('btnRefreshHealth');
            const icon = document.getElementById('btnRefreshHealthIcon');

            if (button) {
                button.disabled = loading;
            }

            if (icon) {
                icon.classList.toggle('animate-spin', loading);
            }
        }

        /* =========================================================
           REFRESH HEALTH
        ========================================================== */
        async function refreshHealth() {
            if (healthRefreshing) return;

            healthRefreshing = true;

            setRefreshButtonLoading(true);
            updateCheckIndicator('loading', 'Memeriksa sistem...');

            try {
                const response = await fetch(healthUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    credentials: 'same-origin',
                });

                if (!response.ok) {
                    throw new Error(`Health check gagal. HTTP ${response.status}`);
                }

                const data = await response.json();

                if (!data.success || !Array.isArray(data.services)) {
                    throw new Error('Respons health check tidak valid.');
                }

                updateHealthUI(data.services);
                updateHealthSummary(data.services);

                const checkedAt = document.getElementById('healthCheckedAt');

                if (checkedAt) {
                    checkedAt.textContent = formatDateTime(data.checked_at);
                }

                updateCheckIndicator('success', 'Sistem berhasil diperiksa');
            } catch (error) {
                console.error('Health check error:', error);
                updateCheckIndicator('error', 'Gagal memeriksa sistem');
            } finally {
                healthRefreshing = false;
                setRefreshButtonLoading(false);
            }
        }

        /* =========================================================
           UPDATE SERVICE UI
        ========================================================== */
        function updateHealthUI(services) {
            services.forEach(service => {
                const card = Array.from(
                    document.querySelectorAll('.health-service-card[data-service]')
                ).find(element => element.dataset.service === String(service.code));

                if (!card) return;

                const status = normalizeHealthStatus(service.status);
                const statusClasses = healthStatusClasses[status];

                // Update border status card.
                card.classList.remove(...allStatusClasses);
                card.classList.add('border-l-4', ...statusClasses.card);

                // Update icon container.
                const iconContainer = card.querySelector('.health-service-icon');

                if (iconContainer) {
                    iconContainer.classList.remove(...allStatusClasses);
                    iconContainer.classList.add(...statusClasses.icon);
                    updateStatusIcons(iconContainer, status);
                }

                // Update badge.
                const badge = card.querySelector('.health-status-badge');

                if (badge) {
                    badge.classList.remove(...allStatusClasses);
                    badge.classList.add(...statusClasses.badge);
                    updateStatusIcons(badge, status);
                }

                const statusLabel = card.querySelector('.health-status-label');

                if (statusLabel) {
                    statusLabel.textContent = service.status_label ?? status;
                }

                const message = card.querySelector('.health-service-message');

                if (message) {
                    message.textContent = service.message ?? '-';
                }

                const responseTime = card.querySelector('.response-time-value');

                if (responseTime) {
                    responseTime.textContent = service.response_time ?? 0;
                }

                const checkedTime = card.querySelector('.service-checked-time');

                if (checkedTime) {
                    checkedTime.textContent = service.checked_at ?? '-';
                }
            });
        }

        /* =========================================================
           UPDATE SUMMARY
        ========================================================== */
        function updateHealthSummary(services) {
            const total = services.length;

            const operational = services.filter(
                service => service.status === 'operational'
            ).length;

            const degraded = services.filter(
                service => service.status === 'degraded'
            ).length;

            const down = services.filter(
                service => service.status === 'down'
            ).length;

            document.getElementById('healthTotal').textContent = total;
            document.getElementById('healthOperational').textContent = operational;
            document.getElementById('healthDegraded').textContent = degraded;
            document.getElementById('healthDown').textContent = down;
        }

        /* =========================================================
           INITIAL CHECK & AUTO REFRESH
        ========================================================== */
        function initializeHealthMonitoring() {
            refreshHealth();

            if (healthRefreshInterval) {
                clearInterval(healthRefreshInterval);
            }

            healthRefreshInterval = setInterval(() => {
                if (!document.hidden) {
                    refreshHealth();
                }
            }, 30000);
        }

        if (document.readyState === 'loading') {
            document.addEventListener(
                'DOMContentLoaded',
                initializeHealthMonitoring, {
                    once: true
                }
            );
        } else {
            initializeHealthMonitoring();
        }
    </script>
@endpush
