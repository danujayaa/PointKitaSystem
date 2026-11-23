@extends('layouts.app')

@section('title', 'Riwayat Shift Kasir')

@section('content')
    <div class="min-w-0 space-y-5">

        <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold tracking-tight text-ink-main sm:text-2xl">Riwayat Shift Kasir</h1>
                <p class="mt-1 text-sm text-ink-muted">Pantau shift kasir yang dibuka dan ditutup.</p>
            </div>

            <div>
                <a href="{{ route('cashier-shift.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </header>

        {{-- METRICS --}}
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <x-metric-card title="Total Shift" :value="$totalShifts" color="blue">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Shift Aktif" :value="$openShifts" color="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <circle cx="12" cy="12" r="9" />
                        <path d="M12 7v5l3 2" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Shift Ditutup" :value="$closedShifts" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="m5 12 4 4L19 6" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Total Selisih Kas" :value="'Rp ' . number_format($totalDifference, 0, ',', '.')" :color="$totalDifference < 0 ? 'red' : 'green'">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 1v22" />
                        <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>
        </div>

        {{-- TABLE --}}
        <section class="overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">
            <div
                class="flex flex-col gap-3 border-b border-surface-border p-4 sm:flex-row sm:items-center sm:justify-between sm:p-5">
                <div>
                    <h2 class="text-base font-bold text-ink-main">Daftar Shift</h2>
                    <p class="mt-1 text-sm text-ink-muted">Semua shift kasir di toko ini.</p>
                </div>

                <form method="GET" action="{{ route('cashier-shift.index') }}"
                    class="flex flex-col gap-2 sm:flex-row sm:items-center">
                    <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama kasir..."
                        class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm sm:w-48">
                    <select name="member_id" class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">
                        <option value="">Semua kasir</option>
                        @foreach ($members as $m)
                            <option value="{{ $m->id }}" @selected((string) request('member_id') === (string) $m->id)>
                                {{ $m->user?->name }} ({{ ucfirst($m->role) }})
                            </option>
                        @endforeach
                    </select>
                    <select name="status" class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">
                        <option value="">Semua status</option>
                        <option value="open" @selected(request('status') === 'open')>Aktif</option>
                        <option value="closed" @selected(request('status') === 'closed')>Ditutup</option>
                    </select>
                    <input type="date" name="date" value="{{ request('date') }}"
                        class="h-10 rounded-lg border border-surface-border bg-white px-3 text-sm">
                    <button type="submit"
                        class="inline-flex h-10 items-center justify-center rounded-lg bg-brand-800 px-4 text-sm font-semibold text-white hover:bg-brand-900">
                        Filter
                    </button>
                </form>
            </div>

            @if ($shifts->count())
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[900px] text-sm">
                        <thead class="bg-surface-ivory/70">
                            <tr class="text-left text-xs uppercase tracking-wide text-ink-muted">
                                <th class="px-5 py-3.5">Kasir</th>
                                <th class="px-4 py-3.5">Dibuka</th>
                                <th class="px-4 py-3.5">Ditutup</th>
                                <th class="px-4 py-3.5">Modal Awal</th>
                                <th class="px-4 py-3.5">Kas Seharusnya</th>
                                <th class="px-4 py-3.5">Kas Aktual</th>
                                <th class="px-4 py-3.5">Selisih</th>
                                <th class="px-4 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @foreach ($shifts as $shift)
                                @php
                                    $diff = (float) $shift->difference;
                                    $diffClass =
                                        $diff == 0 ? 'text-ink-muted' : ($diff > 0 ? 'text-amber-600' : 'text-red-600');
                                @endphp

                                <tr class="hover:bg-surface-ivory/50">
                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-ink-main">{{ $shift->member?->user?->name ?? '-' }}</p>
                                        <p class="mt-0.5 text-xs text-ink-subtle">
                                            @switch($shift->member?->role)
                                                @case('owner')
                                                    Pemilik Usaha
                                                @break

                                                @case('manager')
                                                    Manager
                                                @break

                                                @case('cashier')
                                                    Kasir
                                                @break

                                                @default
                                                    {{ ucfirst($shift->member?->role ?? '-') }}
                                            @endswitch
                                        </p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-ink-muted">
                                        {{ $shift->opened_at?->format('d M Y H:i') ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-ink-muted">
                                        {{ $shift->closed_at?->format('d M Y H:i') ?? '-' }}
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-ink-main">Rp
                                        {{ number_format($shift->starting_cash, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-ink-main">Rp
                                        {{ number_format($shift->expected_cash, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 text-ink-main">Rp
                                        {{ number_format($shift->closing_cash, 0, ',', '.') }}</td>
                                    <td class="whitespace-nowrap px-4 py-4 font-semibold {{ $diffClass }}">
                                        {{ $shift->status === 'closed' ? 'Rp ' . number_format($diff, 0, ',', '.') : '-' }}
                                    </td>
                                    <td class="px-4 py-4">
                                        @if ($shift->status === 'open')
                                            <span
                                                class="inline-flex rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-800">Aktif</span>
                                        @else
                                            <span
                                                class="inline-flex rounded-full bg-surface-ivory px-2.5 py-1 text-xs font-semibold text-ink-muted">Ditutup</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <button type="button"
                                            onclick="openAsyncDrawer('{{ route('cashier-shift.show', $shift->id) }}')"
                                            class="inline-flex items-center gap-1.5 rounded-lg border border-surface-border px-3 py-2 text-xs font-semibold text-ink-main hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7z" />
                                                <circle cx="12" cy="12" r="3" />
                                            </svg>
                                            Detail
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <footer class="border-t border-surface-border px-5 py-4">
                    {{ $shifts->links() }}
                </footer>
            @else
                <div class="px-5 py-16 text-center">
                    <p class="text-sm text-ink-muted">Belum ada shift kasir.</p>
                </div>
            @endif
        </section>
    </div>
@endsection
