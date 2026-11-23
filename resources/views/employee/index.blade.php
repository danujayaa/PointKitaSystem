@extends('layouts.app')

@section('title', 'Karyawan')

@section('content')
    <div class="min-w-0 space-y-6">
        {{-- HEADER --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="mt-1 text-2xl font-bold tracking-tight text-ink-main sm:text-3xl">
                    Karyawan
                </h1>
                <p class="mt-1 text-sm text-ink-muted">Kelola akses dan aktivitas karyawan toko Anda.</p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <form method="GET"
                    class="flex min-w-0 items-center gap-2 rounded-lg border border-surface-border bg-surface-card px-3 py-2 sm:w-72">
                    <svg class="h-4 w-4 shrink-0 text-ink-subtle" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m20 20-4-4" />
                    </svg>
                    <input type="search" name="q" value="{{ request('q') }}"
                        class="w-full min-w-0 border-0 bg-transparent p-0 text-sm text-ink-main outline-none placeholder:text-ink-subtle focus:ring-0"
                        placeholder="Cari karyawan...">
                    <button type="submit" class="shrink-0 text-xs font-semibold text-brand-800">Cari</button>
                </form>

                @if ($canManageEmployee)
                    <button type="button" onclick="openAsyncModal('{{ route('employee.create') }}')"
                        class="inline-flex min-h-10 items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2 text-sm font-semibold text-white shadow-sm transition hover:bg-brand-900">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 5v14M5 12h14" />
                        </svg>
                        Tambah Karyawan
                    </button>
                @endif
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 2xl:grid-cols-4">
            <x-metric-card title="Total Karyawan" :value="$totalEmployees" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="7.5" cy="7" r="3" />
                        <path d="M1 17c0-3 2.9-5.5 6.5-5.5" />
                        <circle cx="14" cy="9" r="3" />
                        <path d="M19 17c0-3-2.2-5.5-5-5.5s-5 2.5-5 5.5" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Karyawan Aktif" :value="$activeEmployees" color="green">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="6" r="3" />
                        <path d="M2.5 17c0-3.1 2.2-5.5 5.5-5.5s5.5 2.4 5.5 5.5" />
                        <path d="m13 13.5 2 2 3.5-4" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Karyawan Nonaktif" :value="$inactiveEmployees" color="amber">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="8" cy="6" r="3" />
                        <path d="M2.5 17c0-3.1 2.2-5.5 5.5-5.5 1.4 0 2.7.5 3.7 1.3" />
                        <path d="m13 13 4 4M17 13l-4 4" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>

            <x-metric-card title="Transaksi Hari Ini" :value="$totalTransactionsToday" color="red">
                <x-slot:icon>
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 15l4-5 4 3 4-7" />
                        <path d="M3 17h14" />
                    </svg>
                </x-slot:icon>
            </x-metric-card>
        </div>

        <section class="min-w-0 overflow-hidden rounded-2xl border border-surface-border bg-surface-card shadow-subtle">
            {{-- header tabel --}}
            <div class="flex items-center justify-between border-b border-surface-border px-5 py-4 sm:px-6">
                <div>
                    <h2 class="text-base font-semibold text-ink-main">Daftar Karyawan</h2>
                    <p class="mt-1 text-sm text-ink-muted">Informasi karyawan dan status akses toko.</p>
                </div>
            </div>

            @if ($members->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-surface-border text-left">
                        <thead class="bg-surface-ivory">
                            <tr>
                                <th
                                    class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-ink-muted sm:px-6">
                                    Nomor Karyawan</th>
                                <th
                                    class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-ink-muted sm:px-6">
                                    Karyawan</th>
                                <th
                                    class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    No. HP</th>
                                <th
                                    class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    Role</th>
                                <th
                                    class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    Transaksi Bulan Ini</th>
                                <th
                                    class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    Status</th>
                                <th
                                    class="whitespace-nowrap px-5 py-3 text-xs font-semibold uppercase tracking-wide text-ink-muted">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border bg-surface-card">
                            @foreach ($members as $member)
                                @php
                                    $initials = collect(explode(' ', trim($member->user->name)))
                                        ->filter()
                                        ->take(2)
                                        ->map(fn($w) => strtoupper(substr($w, 0, 1)))
                                        ->implode('');
                                @endphp
                                <tr class="transition hover:bg-surface-ivory/70">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <div class="text-sm font-semibold text-ink-main">{{ $member->employee_code ?? '-' }}
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-md bg-brand-50 text-xs font-semibold text-brand-800">
                                                {{ $initials }}
                                            </div>
                                            <div class="text-sm font-semibold text-ink-main">{{ $member->user->name }}</div>
                                        </div>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm text-ink-muted">
                                        {{ $member->user->phone ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-sm font-semibold">
                                        {{ match ($member->role) {
                                            'owner' => 'Pemilik Usaha',
                                            'manager' => 'Manager',
                                            'cashier' => 'Kasir',
                                            default => ucfirst($member->role),
                                        } }}
                                    </td>
                                    <td
                                        class="whitespace-nowrap px-5 py-4 text-sm font-semibold tabular-nums text-ink-main">
                                        {{ $member->monthly_transactions }}</td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @if ($member->is_active)
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-800">
                                                <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>Aktif
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 rounded-full bg-surface-subtle px-2.5 py-1 text-xs font-medium text-ink-muted">
                                                <span class="h-1.5 w-1.5 rounded-full bg-ink-subtle"></span>Nonaktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        <div class="flex items-center gap-2">
                                            @if ($member->role !== 'owner' && $canManageEmployee)
                                                <button type="button"
                                                    onclick="openAsyncDrawer('{{ route('employee.show', $member->id) }}')"
                                                    title="Detail karyawan" aria-label="Detail {{ $member->user->name }}"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-surface-border text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                                                    <svg width="14" height="14" viewBox="0 0 16 16"
                                                        fill="none" stroke="currentColor" stroke-width="1.6">
                                                        <circle cx="8" cy="8" r="3" />
                                                        <path
                                                            d="M1.5 8C3 4.5 5 2.5 8 2.5S13 4.5 14.5 8C13 11.5 11 13.5 8 13.5S3 11.5 1.5 8z" />
                                                    </svg>
                                                </button>
                                                <button type="button"
                                                    onclick="openAsyncModal('{{ route('employee.edit', $member->id) }}')"
                                                    title="Edit" aria-label="Edit karyawan"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-surface-border text-ink-muted transition hover:border-brand-300 hover:bg-brand-50 hover:text-brand-800">
                                                    <svg width="14" height="14" viewBox="0 0 16 16"
                                                        fill="none" stroke="currentColor" stroke-width="1.6">
                                                        <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                                                    </svg>
                                                </button>

                                                @if ($member->is_active)
                                                    <form method="POST"
                                                        action="{{ route('employee.destroy', $member->id) }}"
                                                        data-confirm="Nonaktifkan karyawan {{ $member->user->name }}?">
                                                        @csrf @method('DELETE')
                                                        <button type="submit" title="Nonaktifkan"
                                                            aria-label="Nonaktifkan karyawan"
                                                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-red-100 text-red-600 transition hover:bg-red-50">
                                                            <svg width="14" height="14" viewBox="0 0 16 16"
                                                                fill="none" stroke="currentColor" stroke-width="1.6">
                                                                <circle cx="8" cy="8" r="6.5" />
                                                                <line x1="5.5" y1="5.5" x2="10.5"
                                                                    y2="10.5" />
                                                                <line x1="10.5" y1="5.5" x2="5.5"
                                                                    y2="10.5" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @else
                                                    <form method="POST"
                                                        action="{{ route('employee.activate', $member->id) }}"
                                                        data-confirm="Aktifkan kembali karyawan {{ $member->user->name }}?">
                                                        @csrf @method('PATCH')
                                                        <button type="submit" title="Aktifkan"
                                                            aria-label="Aktifkan karyawan"
                                                            class="inline-flex h-8 w-8 items-center justify-center rounded-md border border-brand-100 text-brand-700 transition hover:bg-brand-50">
                                                            <svg width="14" height="14" viewBox="0 0 16 16"
                                                                fill="none" stroke="currentColor" stroke-width="1.6">
                                                                <circle cx="8" cy="8" r="6.5" />
                                                                <polyline points="4.5,8.2 7,10.5 11.5,5.5" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif
                                            @else
                                                <span class="text-xs text-ink-subtle">—</span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex min-h-72 flex-col items-center justify-center px-6 py-14 text-center">
                    <h3 class="text-base font-semibold text-ink-main">Belum Ada Karyawan</h3>
                    <p class="mt-1.5 max-w-sm text-sm text-ink-muted">Belum ada data karyawan.</p>
                </div>
            @endif

            <footer
                class="flex flex-col gap-3 border-t border-surface-border px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-ink-muted">
                    Menampilkan
                    <span
                        class="font-semibold text-ink-main">{{ $members->firstItem() ?? 0 }}–{{ $members->lastItem() ?? 0 }}</span>
                    dari total
                    <span class="font-semibold text-ink-main">{{ $members->total() }}</span>
                    karyawan
                </p>

                <nav class="flex flex-wrap items-center gap-1" aria-label="Pagination">
                    <a href="{{ $members->previousPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $members->previousPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$members->previousPageUrl(),
                    ])>
                        Sebelumnya
                    </a>

                    @foreach ($members->getUrlRange(max(1, $members->currentPage() - 2), min($members->lastPage(), $members->currentPage() + 2)) as $page => $url)
                        <a href="{{ $url }}" @class([
                            'flex h-9 min-w-9 items-center justify-center rounded-lg border px-3 text-sm font-semibold',
                            'border-brand-800 bg-brand-800 text-white' =>
                                $page === $members->currentPage(),
                            'border-surface-border text-ink-main hover:bg-surface-subtle' =>
                                $page !== $members->currentPage(),
                        ])>
                            {{ $page }}
                        </a>
                    @endforeach

                    <a href="{{ $members->nextPageUrl() ?? '#' }}" @class([
                        'rounded-lg border px-3 py-2 text-sm font-medium',
                        'border-surface-border text-ink-main hover:bg-surface-subtle' => $members->nextPageUrl(),
                        'pointer-events-none border-surface-border/60 text-ink-subtle opacity-50' => !$members->nextPageUrl(),
                    ])>
                        Berikutnya
                    </a>
                </nav>
            </footer>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        (function() {
            window.INIT = window.INIT || {};
            window.ACTIONS = window.ACTIONS || {};

            /* ============ INIT FORM KARYAWAN ============ */
            window.INIT['employee-form'] = function(root) {
                // Bind parent → child
                root.querySelectorAll('[data-page-parent]').forEach((parent) => {
                    parent.addEventListener('change', () => {
                        const parentId = parent.dataset.parentId;
                        root.querySelectorAll(`[data-page-child][data-parent-id="${parentId}"]`)
                            .forEach((c) => {
                                c.checked = parent.checked;
                            });
                        parent.indeterminate = false;
                        syncPermissions(root);
                        updateCount(root, parent);
                    });
                });

                // Bind child → parent
                root.querySelectorAll('[data-page-child]').forEach((child) => {
                    child.addEventListener('change', () => {
                        const parentId = child.dataset.parentId;
                        const parent = root.querySelector(
                            `[data-page-parent][data-parent-id="${parentId}"]`);
                        if (!parent) return;

                        const children = root.querySelectorAll(
                            `[data-page-child][data-parent-id="${parentId}"]`);
                        const checked = Array.from(children).filter((c) => c.checked);

                        if (checked.length === children.length) {
                            parent.checked = true;
                            parent.indeterminate = false;
                        } else if (checked.length === 0) {
                            parent.checked = false;
                            parent.indeterminate = false;
                        } else {
                            parent.checked = false;
                            parent.indeterminate = true;
                        }

                        syncPermissions(root);
                        updateCount(root, parent);
                    });
                });

                // Init count & permission state
                root.querySelectorAll('[data-page-parent]').forEach((parent) => updateCount(root, parent));
                syncPermissions(root);
            };

            function updateCount(root, parent) {
                const group = parent.closest('[data-access-group]');
                if (!group) return;
                const countEl = group.querySelector('[data-access-count]');
                if (!countEl) return;

                const children = group.querySelectorAll('[data-page-child]');
                const checked = Array.from(children).filter((c) => c.checked).length;
                countEl.textContent = children.length ? `${checked}/${children.length}` : '';
            }

            function syncPermissions(root) {
                root.querySelectorAll('[data-permission]').forEach((cb) => {
                    const pageId = cb.dataset.pageId;
                    const parent = root.querySelector(`[data-page-parent][value="${pageId}"]`);
                    const menuChecked = parent ? (parent.checked || parent.indeterminate) : false;

                    if (!menuChecked) {
                        cb.checked = false;
                        cb.disabled = true;
                    } else {
                        cb.disabled = false;
                    }
                });
            }

            window.ACTIONS['employee-edit'] = (btn, id) => {
                window.closeAsyncDrawer();
                setTimeout(() => window.openAsyncModal(`/employee/${id}/edit`), 320);
            };
        })();
    </script>
@endpush
