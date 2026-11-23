<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#416B27">
    <title>KDS · {{ $store->name }}</title>
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-surface-ivory text-ink-main antialiased">

    <div class="min-h-screen">
        {{-- Header --}}
        <header class="sticky top-0 z-20 border-b border-surface-border bg-white/95 backdrop-blur-xl">
            <div class="mx-auto flex max-w-[1920px] items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-3">
                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800 ring-1 ring-brand-100">
                        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4 10h16M6 10v9h12v-9M9 10V5a3 3 0 0 1 6 0v5M8 14h8M8 17h4" />
                        </svg>
                    </div>

                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-lg font-bold tracking-tight text-ink-main sm:text-xl">
                                Kitchen Display
                            </h1>
                            <span class="rounded-md border border-brand-200 bg-brand-50 px-2 py-0.5 text-[10px] font-bold uppercase tracking-widest text-brand-800">
                                KDS
                            </span>
                        </div>
                        <p class="mt-0.5 truncate text-sm text-ink-muted">
                            {{ $store->name }}
                        </p>
                    </div>
                </div>

                <div class="flex shrink-0 items-center gap-3 sm:gap-5">
                    <div class="hidden items-center gap-2 text-xs text-ink-muted sm:flex">
                        <span class="relative flex h-2 w-2">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-brand-500 opacity-50"></span>
                            <span class="relative inline-flex h-2 w-2 rounded-full bg-brand-600"></span>
                        </span>
                        Pemantauan aktif
                    </div>

                    <div class="h-9 w-px bg-surface-border"></div>

                    <div class="text-right">
                        <p class="text-[10px] font-semibold uppercase tracking-widest text-ink-subtle">
                            Pesanan aktif
                        </p>
                        <p id="ticketCount" class="mt-0.5 text-2xl font-extrabold leading-none tabular-nums text-brand-800 sm:text-3xl">
                            0
                        </p>
                    </div>
                </div>
            </div>
        </header>

        {{-- Main content --}}
        <main class="mx-auto max-w-[1920px] px-4 py-5 sm:px-6 sm:py-7 lg:px-8">
            <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-ink-main sm:text-lg">
                        Antrean pesanan dapur
                    </h2>
                    <p class="mt-1 text-sm text-ink-muted">
                        Pantau pesanan yang masuk dari kasir secara langsung.
                    </p>
                </div>

                <div class="flex items-center gap-2 rounded-lg border border-surface-border bg-white px-3 py-2">
                    <svg class="h-4 w-4 text-ink-subtle" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 7v5l3 2" />
                    </svg>
                    <span class="text-xs font-medium text-ink-muted">
                        Refresh setiap 8 detik
                    </span>
                </div>
            </div>

            {{-- Ticket grid --}}
            <div id="ticketGrid"
                class="grid grid-cols-1 items-start gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4">
                {{-- Diisi oleh JavaScript --}}
            </div>

            {{-- Empty state --}}
            <div id="emptyState"
                class="hidden min-h-[55vh] flex-col items-center justify-center rounded-2xl border border-dashed border-surface-border bg-white px-6 py-12 text-center">

                <div class="flex h-20 w-20 items-center justify-center rounded-2xl border border-surface-border bg-surface-ivory">
                    <svg class="h-10 w-10 text-ink-subtle" viewBox="0 0 24 24"
                        fill="none" stroke="currentColor" stroke-width="1.4">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M6 3h9l4 4v14H5V3h1z" />
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M14 3v5h5M8 13h8M8 17h5" />
                    </svg>
                </div>

                <h3 class="mt-6 text-lg font-bold text-ink-main">
                    Belum ada pesanan masuk
                </h3>

                <p class="mt-2 max-w-sm text-sm leading-6 text-ink-muted">
                    Pesanan dari kasir akan muncul otomatis di sini setelah checkout.
                    Pastikan layar dapur tetap terbuka.
                </p>

                <div class="mt-5 flex items-center gap-2 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                    <span class="text-xs font-medium text-brand-800">
                        Menunggu pesanan berikutnya
                    </span>
                </div>
            </div>

            <footer class="mt-8 border-t border-surface-border py-4">
                <p class="text-center text-xs text-ink-subtle">
                    PointKita · Kitchen Display System
                </p>
            </footer>
        </main>
    </div>

    <script>
        const KDS_URL = @json(route('kds.data', ['token' => $token]));

        function escapeHtml(s) {
            return String(s ?? '').replace(/[&<>"']/g, c => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;',
            }[c]));
        }

        function renderTickets(data) {
            const grid = document.getElementById('ticketGrid');
            const empty = document.getElementById('emptyState');
            const count = document.getElementById('ticketCount');

            count.textContent = data.count ?? 0;

            if (!data.tickets || !data.tickets.length) {
                grid.innerHTML = '';
                empty.classList.remove('hidden');
                empty.classList.add('flex');
                return;
            }

            empty.classList.add('hidden');
            empty.classList.remove('flex');

            grid.innerHTML = data.tickets.map(ticket => `
                <article class="overflow-hidden rounded-2xl border border-surface-border bg-white shadow-subtle transition hover:border-brand-200 hover:shadow-card-hover">
                    <div class="border-b border-surface-border bg-surface-ivory/60 p-4 sm:p-5">
                        <div class="flex items-center justify-between gap-3">
                            <div class="flex shrink-0 flex-col items-start justify-center rounded-xl bg-brand-800 px-4 py-2 text-white">
                                <p class="text-[9px] font-bold uppercase tracking-widest text-white/70">
                                    Tiket
                                </p>
                                <p class="mt-0.5 whitespace-nowrap text-xl font-black leading-none tabular-nums">
                                    ${escapeHtml(ticket.ticket_number)}
                                </p>
                            </div>

                            <div class="flex min-w-0 items-center gap-1.5 text-right text-xs text-ink-muted">
                                <svg class="h-3.5 w-3.5 shrink-0" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="1.8">
                                    <circle cx="12" cy="12" r="9"/>
                                    <path stroke-linecap="round" d="M12 7v5l3 2"/>
                                </svg>
                                <span class="min-w-0 break-words">${escapeHtml(ticket.created_at)}</span>
                            </div>
                        </div>

                        <div class="mt-3 rounded-lg border border-surface-border bg-white px-3 py-2">
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-ink-subtle">
                                Nomor pesanan
                            </p>
                            <p class="mt-1 break-all font-mono text-xs font-semibold leading-5 text-ink-main sm:text-sm"
                                title="${escapeHtml(ticket.order_number)}">
                                ${escapeHtml(ticket.order_number)}
                            </p>
                        </div>

                        {{-- Baris 3: badge --}}
                        <div class="mt-3 flex flex-wrap items-center gap-2">
                            ${ticket.order_type === 'dine_in' ? `
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-sky-200 bg-sky-50 px-2.5 py-1.5 text-xs font-semibold text-sky-700">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 10h18M5 10l1 10h12l1-10M8 10V6a4 4 0 0 1 8 0v4"/>
                                    </svg>
                                    Dine-in
                                </span>
                            ` : `
                                <span class="inline-flex items-center gap-1.5 rounded-lg border border-violet-200 bg-violet-50 px-2.5 py-1.5 text-xs font-semibold text-violet-700">
                                    <svg class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M6 7h12M6 12h12M6 17h8"/>
                                    </svg>
                                    Takeaway
                                </span>
                            `}

                            <span class="inline-flex items-center gap-1.5 rounded-lg border border-amber-200 bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-800">
                                <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                Perlu disiapkan
                            </span>
                        </div>
                    </div>

                    {{-- BODY — detail pesanan --}}
                    <div class="p-4 sm:p-5">
                        <div class="mb-3 flex items-center justify-between gap-2">
                            <h4 class="text-xs font-bold uppercase tracking-widest text-ink-muted">
                                Detail pesanan
                            </h4>
                            <span class="rounded-md bg-surface-ivory px-2 py-1 text-[11px] font-semibold text-ink-main">
                                ${ticket.items.length} item
                            </span>
                        </div>

                        <div class="space-y-3">
                            ${ticket.items.map(item => `
                                <div class="rounded-xl border border-surface-border bg-surface-ivory/40 p-3">
                                    <div class="flex items-start gap-3">
                                        <span class="flex h-8 min-w-8 shrink-0 items-center justify-center rounded-lg bg-brand-800 px-2 text-sm font-extrabold text-white">
                                            ${escapeHtml(item.quantity)}×
                                        </span>

                                        <div class="min-w-0 flex-1 pt-1">
                                            <p class="break-words text-sm font-semibold leading-5 text-ink-main sm:text-base">
                                                ${escapeHtml(item.product_name)}
                                            </p>

                                            ${item.notes ? `
                                                <div class="mt-2 flex items-start gap-2 rounded-lg border border-amber-200 bg-amber-50 p-2.5">
                                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-amber-600" viewBox="0 0 24 24"
                                                        fill="none" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M12 9v4m0 4h.01M10.3 3.9 2.8 17a2 2 0 0 0 1.7 3h15a2 2 0 0 0 1.7-3l-7.5-13.1a2 2 0 0 0-3.4 0z"/>
                                                    </svg>
                                                    <div class="min-w-0">
                                                        <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">
                                                            Catatan khusus
                                                        </p>
                                                        <p class="mt-1 break-words text-xs leading-5 text-amber-800">
                                                            ${escapeHtml(item.notes)}
                                                        </p>
                                                    </div>
                                                </div>
                                            ` : ''}
                                        </div>
                                    </div>
                                </div>
                            `).join('')}
                        </div>

                        <div class="mt-4 flex items-center gap-2 border-t border-surface-border pt-3 text-xs text-ink-subtle">
                            <span>Pastikan seluruh item disiapkan.</span>
                        </div>
                    </div>
                </article>
            `).join('');
        }

        async function loadTickets() {
            try {
                const res = await fetch(KDS_URL, {
                    headers: { Accept: 'application/json' }
                });

                if (!res.ok) return;

                const data = await res.json();
                renderTickets(data);
            } catch (e) {
                console.warn('KDS refresh failed:', e);
            }
        }

        loadTickets();
        setInterval(loadTickets, 8000);
    </script>

</body>

</html>