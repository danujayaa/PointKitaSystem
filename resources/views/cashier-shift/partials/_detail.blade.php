@php
    use Carbon\Carbon;

    $memberName = $shift->member?->user?->name ?? '-';
    $memberRole = match ($shift->member?->role) {
        'owner'   => 'Pemilik Usaha',
        'manager' => 'Manager',
        'cashier' => 'Kasir',
        default   => ucfirst($shift->member?->role ?? 'Kasir'),
    };

    $diff = (float) ($shift->difference ?? 0);
    $isClosed = $shift->closed_at !== null;

    $diffClass = ! $isClosed
        ? 'bg-surface-ivory text-ink-muted'
        : ($diff === 0.0
            ? 'bg-brand-50 text-brand-800'
            : ($diff > 0
                ? 'bg-amber-50 text-amber-700'
                : 'bg-red-50 text-red-700'));

    $diffLabel = ! $isClosed
        ? 'Belum ditutup'
        : ($diff === 0.0 ? 'Sesuai' : ($diff > 0 ? 'Kas lebih' : 'Kas kurang'));

    $fmt = fn ($v) => 'Rp ' . number_format((float) $v, 0, ',', '.');
    $fmtDate = function ($date) {
        if (! $date) return '-';
        return Carbon::parse($date)->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d M Y, H:i');
    };

    $summary = $summary ?? [];
@endphp

<div class="flex h-full flex-col" data-drawer-size="md">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <div>
            <h2 class="text-base font-bold text-ink-main">Detail Shift</h2>
            <p class="mt-1 text-xs text-ink-muted">Informasi kasir dan rekonsiliasi kas</p>
        </div>
        <button type="button" onclick="closeAsyncDrawer()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <div class="min-h-0 flex-1 space-y-4 overflow-y-auto bg-surface-ivory/40 p-5">

        {{-- IDENTITAS KASIR --}}
        <section class="rounded-2xl border border-surface-border bg-white p-4">
            <div class="flex items-center gap-3">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                        <circle cx="12" cy="7" r="4" />
                    </svg>
                </div>
                <div class="min-w-0 flex-1">
                    <h3 class="truncate text-base font-bold text-ink-main">{{ $memberName }}</h3>
                    <p class="mt-1 text-sm text-ink-muted">{{ $memberRole }}</p>
                </div>
                <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold
                    {{ $isClosed ? 'bg-brand-50 text-brand-800' : 'bg-amber-50 text-amber-700' }}">
                    {{ $isClosed ? 'Selesai' : 'Berlangsung' }}
                </span>
            </div>
        </section>

        {{-- WAKTU SHIFT --}}
        <section class="rounded-2xl border border-surface-border bg-white p-4">
            <div class="mb-4 flex items-center gap-2">
                <svg class="h-5 w-5 text-brand-800" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9" />
                    <path d="M12 7v5l3 2" />
                </svg>
                <h4 class="text-sm font-bold text-ink-main">Waktu Shift</h4>
            </div>

            <div class="space-y-4">
                <div class="flex gap-3">
                    <div class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full bg-brand-500"></div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-ink-muted">Shift dibuka</p>
                        <p class="mt-1 text-sm font-semibold text-ink-main">{{ $fmtDate($shift->opened_at) }}</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <div class="mt-1 h-2.5 w-2.5 shrink-0 rounded-full {{ $isClosed ? 'bg-ink-muted' : 'bg-amber-500' }}"></div>
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-ink-muted">Shift ditutup</p>
                        <p class="mt-1 text-sm font-semibold text-ink-main">{{ $fmtDate($shift->closed_at) }}</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- RINGKASAN KAS --}}
        <section class="overflow-hidden rounded-2xl border border-surface-border bg-white">
            <div class="border-b border-surface-border px-4 py-3.5">
                <h4 class="text-sm font-bold text-ink-main">Ringkasan Kas</h4>
                <p class="mt-1 text-xs text-ink-muted">Rincian pergerakan uang selama shift</p>
            </div>

            <div class="divide-y divide-surface-border px-4">
                <div class="flex items-start justify-between gap-4 py-2.5">
                    <span class="text-sm text-ink-muted">Modal awal</span>
                    <span class="text-right text-sm font-semibold text-ink-main">{{ $fmt($shift->starting_cash) }}</span>
                </div>
                <div class="flex items-start justify-between gap-4 py-2.5">
                    <span class="text-sm text-ink-muted">Penjualan tunai</span>
                    <span class="text-right text-sm font-semibold text-brand-800">
                        + {{ $fmt($summary['cash_sales'] ?? 0) }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-4 py-2.5">
                    <span class="text-sm text-ink-muted">Penjualan non-tunai</span>
                    <span class="text-right text-sm font-semibold text-ink-main">{{ $fmt($summary['non_cash_sales'] ?? 0) }}</span>
                </div>
                <div class="flex items-start justify-between gap-4 py-2.5">
                    <span class="text-sm text-ink-muted">Kas masuk</span>
                    <span class="text-right text-sm font-semibold text-brand-800">
                        + {{ $fmt($summary['cash_in'] ?? 0) }}
                    </span>
                </div>
                <div class="flex items-start justify-between gap-4 py-2.5">
                    <span class="text-sm text-ink-muted">Kas keluar</span>
                    <span class="text-right text-sm font-semibold text-red-600">
                        − {{ $fmt($summary['cash_out'] ?? 0) }}
                    </span>
                </div>
            </div>

            <div class="border-y border-surface-border bg-surface-ivory/70 px-4 py-3">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm font-bold text-ink-main">Kas seharusnya</span>
                    <span class="text-right text-base font-bold text-brand-800">{{ $fmt($shift->expected_cash) }}</span>
                </div>
                <p class="mt-1 text-xs text-ink-muted">Berdasarkan modal awal dan transaksi kas</p>
            </div>

            <div class="space-y-3 p-4">
                <div class="flex items-center justify-between gap-4">
                    <span class="text-sm text-ink-muted">Kas aktual</span>
                    <span class="text-right text-sm font-semibold text-ink-main">
                        {{ $shift->closing_cash === null ? '-' : $fmt($shift->closing_cash) }}
                    </span>
                </div>

                <div class="rounded-xl border border-surface-border p-3">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-bold text-ink-main">Selisih kas</p>
                            <p class="mt-1 text-xs text-ink-muted">{{ $diffLabel }}</p>
                        </div>
                        <span class="rounded-lg px-3 py-2 text-sm font-bold {{ $diffClass }}">
                            {{ $isClosed ? $fmt($diff) : '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- CATATAN --}}
        @if ($shift->notes)
            <section class="rounded-2xl border border-surface-border bg-white p-4">
                <div class="mb-2 flex items-center gap-2">
                    <svg class="h-5 w-5 text-ink-muted" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 20h9" />
                        <path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z" />
                    </svg>
                    <h4 class="text-sm font-bold text-ink-main">Catatan Shift</h4>
                </div>
                <p class="whitespace-pre-line break-words text-sm leading-6 text-ink-muted">{{ $shift->notes }}</p>
            </section>
        @endif
    </div>
</div>