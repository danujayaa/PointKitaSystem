@extends('layouts.app')

@section('content')
    <div class="min-w-0 space-y-5">
        <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-bold text-ink-main">Stock Opname</h1>
                <p class="mt-0.5 text-sm text-ink-muted">Audit stok fisik vs sistem.</p>
            </div>

            <div>
                @if ($canCreate)
                    <button type="button" onclick="openAsyncModal('{{ route('stock-opname.create') }}')"
                        class="inline-flex gap-2 min-h-10 items-center justify-center rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg> 
                        Buat Opname
                    </button>
                @endif
                <a href="{{ route('stock-opname.export', request()->query()) }}"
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

        <div class="overflow-hidden rounded-xl border border-surface-border bg-white">
            <table class="w-full text-sm">
                <thead class="bg-surface-ivory text-left text-xs uppercase text-ink-muted">
                    <tr>
                        <th class="px-4 py-3">No. Opname</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Dibuat</th>
                        <th class="px-4 py-3">Disetujui</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-border">
                    @forelse ($opnames as $o)
                        <tr class="hover:bg-surface-subtle/40">
                            <td class="px-4 py-3 font-semibold text-ink-main">{{ $o->opname_number }}</td>
                            <td class="px-4 py-3 text-ink-muted">{{ $o->opname_date->format('d M Y') }}</td>
                            <td class="px-4 py-3">
                                @php
                                    $color = match ($o->status) {
                                        'draft' => 'bg-gray-100 text-gray-700',
                                        'in_progress' => 'bg-blue-100 text-blue-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'cancelled' => 'bg-red-100 text-red-700',
                                        default => 'bg-gray-100 text-gray-700',
                                    };
                                @endphp
                                <span class="rounded-full px-2 py-0.5 text-xs font-semibold {{ $color }}">
                                    {{ ucfirst(str_replace('_', ' ', $o->status)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-ink-muted">{{ $o->creator?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-ink-muted">{{ $o->approver?->name ?? '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <button type="button" onclick="openAsyncDrawer('{{ route('stock-opname.show', $o->id) }}')"
                                    class="text-sm font-semibold text-brand-800 hover:underline">
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-ink-muted">Belum ada stock opname.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4">{{ $opnames->links() }}</div>
    </div>
@endsection
