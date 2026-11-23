@extends('layouts.app')

@section('content')
    <div class="min-w-0 space-y-5">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-ink-main">Penerimaan Barang</h1>
                <p class="mt-0.5 text-sm text-ink-muted">Catat barang datang dari supplier.</p>
            </div>

            <div>
                @if ($canManageReceipt)
                    <button type="button" onclick="openAsyncModal('{{ route('goods-receipt.create') }}')"
                        class="inline-flex gap-2 min-h-10 items-center justify-center rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg> Tambah Penerimaan
                    </button>
                @endif
                <a href="{{ route('goods-receipt.export', request()->query()) }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg border border-surface-border bg-surface-card px-4 py-2.5 text-sm font-semibold text-ink-main transition hover:bg-surface-subtle">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 3v12M7 10l5 5 5-5M5 17v4h14v-4" />
                    </svg>
                    Export Excel
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-xl border border-surface-border bg-white">
            <table class="w-full text-sm">
                <thead class="bg-surface-ivory text-left text-xs uppercase text-ink-muted">
                    <tr>
                        <th class="px-4 py-3">No. Terima</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Supplier</th>
                        <th class="px-4 py-3">PO</th>
                        <th class="px-4 py-3">Diterima Oleh</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($receipts as $r)
                        <tr class="hover:bg-surface-subtle/40">
                            <td class="px-4 py-3 font-semibold text-ink-main">{{ $r->receipt_number }}</td>
                            <td class="px-4 py-3 text-ink-muted">{{ $r->received_date->format('d M Y') }}</td>
                            <td class="px-4 py-3">{{ $r->supplier?->name }}</td>
                            <td class="px-4 py-3 text-ink-muted">{{ $r->purchaseOrder?->po_number ?? '—' }}</td>
                            <td class="px-4 py-3 text-ink-muted">{{ $r->receiver?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <button type="button"
                                    onclick="openAsyncDrawer('{{ route('goods-receipt.show', $r->id) }}')"
                                    class="text-sm font-semibold text-brand-800 hover:underline">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-ink-muted">
                                Belum ada penerimaan barang.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $receipts->links() }}</div>
    </div>
@endsection
