@extends('layouts.app')

@section('content')
    <div class="min-w-0 space-y-5">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-ink-main">Pembelian</h1>
                <p class="mt-0.5 text-sm text-ink-muted">Purchase Order ke supplier.</p>
            </div>

            <div>
                @if ($canCreatePO)
                    <button type="button" onclick="openAsyncModal('{{ route('purchase-order.create') }}')"
                        class="inline-flex gap-2 min-h-10 items-center justify-center rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg> Buat PO
                    </button>
                @endif

                <a href="{{ route('purchase-order.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        {{-- Filter --}}
        <form method="GET" class="mb-4 flex flex-wrap gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari No. PO / supplier…"
                class="rounded-lg border border-surface-border px-3 py-2 text-sm w-64">
            <select name="status" class="rounded-lg border border-surface-border px-3 py-2 text-sm">
                <option value="">Semua status</option>
                @foreach (['draft', 'ordered', 'partial', 'received', 'cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                @endforeach
            </select>
            <button
                class="rounded-lg bg-surface-ivory px-4 py-2 text-sm font-semibold border border-surface-border">Filter</button>
        </form>

        <div class="overflow-hidden rounded-xl border border-surface-border bg-white">
            <table class="w-full text-sm">
                <thead class="bg-surface-ivory text-left text-xs uppercase text-ink-muted">
                    <tr>
                        <th class="px-4 py-3">No. PO</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Supplier</th>
                        <th class="px-4 py-3 text-right">Total</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($purchaseOrders as $po)
                        <tr class="hover:bg-surface-subtle/40">
                            <td class="px-4 py-3 font-semibold text-ink-main">{{ $po->po_number }}</td>
                            <td class="px-4 py-3 text-ink-muted">{{ $po->order_date->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $po->supplier?->name }}</td>
                            <td class="px-4 py-3 text-right">Rp {{ number_format($po->total_amount) }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $color = match ($po->status) {
                                        'draft' => 'bg-gray-100 text-gray-700',
                                        'ordered' => 'bg-blue-100 text-blue-700',
                                        'partial' => 'bg-amber-100 text-amber-700',
                                        'received' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $color }}">
                                    {{ ucfirst($po->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <button type="button"
                                    onclick="openAsyncDrawer('{{ route('purchase-order.show', $po->id) }}')"
                                    class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-surface-ivory"
                                    title="Detail" aria-label="Detail PO {{ $po->po_number }}">
                                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                        stroke-width="1.8">
                                        <circle cx="12" cy="12" r="3" />
                                        <path d="M2 12c2-5 5-7 10-7s8 2 10 7c-2 5-5 7-10 7s-8-2-10-7z" />
                                    </svg>
                                </button>

                                @if ($po->status === 'draft')
                                    {{-- Edit --}}
                                    @if ($canUpdatePO)
                                        <button type="button"
                                            onclick="openAsyncModal('{{ route('purchase-order.edit', $po->id) }}')"
                                            class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-surface-border text-ink-muted hover:bg-surface-ivory"
                                            title="Edit" aria-label="Edit PO {{ $po->po_number }}">
                                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="1.8">
                                                <path d="M12 20h9" />
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4 12.5-12.5z" />
                                            </svg>
                                        </button>
                                    @endif

                                    @if ($canDeletePO)
                                        {{-- Hapus --}}
                                        <form method="POST" action="{{ route('purchase-order.destroy', $po->id) }}"
                                            data-confirm="Hapus PO {{ $po->po_number }}? Tindakan ini tidak bisa dibatalkan."
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-red-200 text-red-600 hover:bg-red-50"
                                                title="Hapus" aria-label="Hapus PO {{ $po->po_number }}">
                                                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="1.8">
                                                    <path d="M3 6h18" />
                                                    <path d="M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2" />
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6" />
                                                    <path d="M10 11v6M14 11v6" />
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-ink-muted">Belum ada Purchase Order.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $purchaseOrders->links() }}</div>
    </div>
@endsection
