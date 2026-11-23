@php
    use Carbon\Carbon;

    $user = $employee->user;

    $name = $user?->name ?? '-';
    $email = $user?->email;
    $phone = $user?->phone;

    $words = collect(explode(' ', trim($name)))->filter()->take(2);
    $initials = $words->map(fn($w) => strtoupper(substr($w, 0, 1)))->implode('') ?: '?';

    $roleLabel = match ($employee->role) {
        'owner' => 'Owner',
        'manager' => 'Manager',
        'cashier' => 'Kasir',
        default => ucfirst($employee->role),
    };

    $roleBadge = match ($employee->role) {
        'owner' => 'bg-purple-50 text-purple-700 ring-purple-200',
        'manager' => 'bg-blue-50 text-blue-700 ring-blue-200',
        default => 'bg-brand-50 text-brand-800 ring-brand-200',
    };

    $joinedAt = $employee->joined_at
        ? Carbon::parse($employee->joined_at)->locale('id')->translatedFormat('d F Y')
        : '-';

    $tenure = $employee->joined_at
        ? Carbon::parse($employee->joined_at)->locale('id')->diffForHumans(null, true)
        : null;

    $emailVerified = $user?->email_verified_at !== null;

    $totalTransactions = (int) ($employee->total_transactions ?? 0);
    $monthlyTransactions = (int) ($employee->monthly_transactions ?? 0);
    $todayTransactions = (int) ($employee->today_transactions ?? 0);
    $totalRevenue = (float) ($employee->total_revenue ?? 0);
    $avgPerTrx = $totalTransactions > 0 ? $totalRevenue / $totalTransactions : 0;

    $recentOrders = $employee->orders ?? collect();

    $pages = $employee->pages ?? collect();
    $pageParents = $pages->whereNull('parent_id');
    $childByParent = $pages->whereNotNull('parent_id')->groupBy('parent_id');

    $permissions = $employee->permissions ?? collect();

    $statusMap = [
        'open' => ['label' => 'Menunggu Bayar', 'classes' => 'bg-amber-50 text-amber-800'],
        'preparing' => ['label' => 'Disiapkan', 'classes' => 'bg-blue-50 text-blue-700'],
        'served' => ['label' => 'Disajikan', 'classes' => 'bg-purple-50 text-purple-700'],
        'completed' => ['label' => 'Selesai', 'classes' => 'bg-brand-50 text-brand-800'],
        'cancelled' => ['label' => 'Dibatalkan', 'classes' => 'bg-red-50 text-red-700'],
    ];

    $formatDate = function ($date) {
        if (!$date) {
            return '-';
        }
        $d = Carbon::parse($date);
        if ($d->isToday()) {
            return 'Hari ini, ' . $d->format('H:i');
        }
        if ($d->isYesterday()) {
            return 'Kemarin, ' . $d->format('H:i');
        }
        return $d->locale('id')->translatedFormat('d M Y, H:i');
    };
@endphp

<div class="flex h-full flex-col" data-drawer-size="md">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-5 py-4">
        <h2 class="text-base font-bold text-ink-main">Detail Karyawan</h2>
        <button type="button" onclick="closeAsyncDrawer()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <div class="min-h-0 flex-1 space-y-6 overflow-y-auto p-5">

        {{-- PROFIL --}}
        <section>
            <div class="flex items-center gap-4">
                <div
                    class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-brand-50 text-lg font-bold text-brand-800">
                    {{ $initials }}
                </div>
                <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="truncate text-lg font-bold text-ink-main">{{ $name }}</h3>
                        <span
                            class="inline-flex items-center rounded-full px-2 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $roleBadge }}">
                            {{ $roleLabel }}
                        </span>
                    </div>
                    @if ($email)
                        <p class="mt-1 break-all text-xs text-ink-subtle">{{ $email }}</p>
                    @endif
                    @if ($phone)
                        <p class="mt-1 text-sm text-ink-muted">{{ $phone }}</p>
                    @endif
                </div>
            </div>

            <div class="mt-3 flex flex-wrap gap-2">
                @if ($employee->is_active)
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-800 ring-1 ring-inset ring-brand-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-600"></span>
                        Aktif
                    </span>
                @else
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-surface-subtle px-2.5 py-1 text-xs font-medium text-ink-muted ring-1 ring-inset ring-surface-border">
                        <span class="h-1.5 w-1.5 rounded-full bg-ink-subtle"></span>
                        Nonaktif
                    </span>
                @endif

                @if ($employee->can_login_pos)
                    <span
                        class="inline-flex items-center gap-1.5 rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-200">
                        Boleh login POS
                    </span>
                @endif
            </div>
        </section>

        {{-- INFO KEPEGAWAIAN --}}
        <section>
            <h4 class="mb-3 text-sm font-bold text-ink-main">Info Kepegawaian</h4>
            <div class="divide-y divide-surface-border rounded-xl border border-surface-border bg-white px-4">
                <div class="flex justify-between gap-4 py-3 text-sm">
                    <span class="text-ink-muted">Kode pegawai</span>
                    <span class="font-medium text-ink-main">{{ $employee->employee_code ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4 py-3 text-sm">
                    <span class="text-ink-muted">Jabatan</span>
                    <span class="font-medium text-ink-main">{{ $employee->job_title ?? '—' }}</span>
                </div>
                <div class="flex justify-between gap-4 py-3 text-sm">
                    <span class="text-ink-muted">Tanggal bergabung</span>
                    <span class="font-medium text-ink-main">{{ $joinedAt }}</span>
                </div>
                @if ($tenure)
                    <div class="flex justify-between gap-4 py-3 text-sm">
                        <span class="text-ink-muted">Durasi bekerja</span>
                        <span class="font-medium text-ink-main">{{ $tenure }}</span>
                    </div>
                @endif
                <div class="flex justify-between gap-4 py-3 text-sm">
                    <span class="text-ink-muted">Toko</span>
                    <span class="font-medium text-ink-main">{{ $employee->store?->name ?? '—' }}</span>
                </div>
                @if ($employee->store?->businessType)
                    <div class="flex justify-between gap-4 py-3 text-sm">
                        <span class="text-ink-muted">Tipe bisnis</span>
                        <span class="font-medium text-ink-main">{{ $employee->store->businessType->name }}</span>
                    </div>
                @endif
            </div>
        </section>

        {{-- STATISTIK TRANSAKSI --}}
        <section>
            <h4 class="mb-3 text-sm font-bold text-ink-main">Statistik Transaksi</h4>
            <div class="grid grid-cols-2 gap-3">
                <div class="rounded-xl border border-surface-border bg-surface-ivory p-3">
                    <p class="text-xs text-ink-muted">Total transaksi</p>
                    <p class="mt-1 text-lg font-bold text-ink-main">
                        {{ number_format($totalTransactions, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl border border-surface-border bg-surface-ivory p-3">
                    <p class="text-xs text-ink-muted">Bulan ini</p>
                    <p class="mt-1 text-lg font-bold text-ink-main">
                        {{ number_format($monthlyTransactions, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl border border-surface-border bg-surface-ivory p-3">
                    <p class="text-xs text-ink-muted">Hari ini</p>
                    <p class="mt-1 text-lg font-bold text-ink-main">
                        {{ number_format($todayTransactions, 0, ',', '.') }}</p>
                </div>
                <div class="rounded-xl border border-surface-border bg-surface-ivory p-3">
                    <p class="text-xs text-ink-muted">Rata-rata / transaksi</p>
                    <p class="mt-1 text-base font-bold text-ink-main">Rp {{ number_format($avgPerTrx, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            <div class="mt-3 rounded-xl border border-brand-100 bg-brand-50 p-4">
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-sm font-semibold text-brand-800">Total pendapatan</p>
                        <p class="mt-1 text-xs text-brand-800/80">Dari order berstatus selesai</p>
                    </div>
                    <p class="shrink-0 text-lg font-bold text-brand-800">
                        Rp {{ number_format($totalRevenue, 0, ',', '.') }}
                    </p>
                </div>
            </div>
        </section>

        {{-- TRANSAKSI TERBARU --}}
        <section>
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h4 class="text-sm font-bold text-ink-main">Transaksi Terbaru</h4>
                    <p class="mt-1 text-xs text-ink-muted">5 transaksi terakhir</p>
                </div>
                <span class="shrink-0 text-xs text-ink-muted">
                    {{ $recentOrders->count() }} dari {{ number_format($totalTransactions, 0, ',', '.') }}
                </span>
            </div>

            <div class="mt-3 space-y-2">
                @forelse ($recentOrders as $order)
                    @php
                        $st = $statusMap[$order->order_status] ?? [
                            'label' => $order->order_status,
                            'classes' => 'bg-surface-ivory text-ink-muted',
                        ];
                    @endphp
                    <div class="rounded-xl border border-surface-border bg-white p-3">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-ink-main">
                                    {{ $order->order_number ?? '#' . $order->id }}
                                </p>
                                <p class="mt-0.5 text-xs text-ink-muted">{{ $formatDate($order->created_at) }}</p>
                            </div>
                            <span
                                class="shrink-0 rounded-full px-2 py-0.5 text-[11px] font-medium {{ $st['classes'] }}">
                                {{ $st['label'] }}
                            </span>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-3 border-t border-surface-border pt-2">
                            <span class="text-xs text-ink-muted">Total</span>
                            <span class="text-sm font-bold text-ink-main">
                                Rp {{ number_format($order->total ?? 0, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl border border-dashed border-surface-border px-4 py-6 text-center">
                        <p class="text-sm font-medium text-ink-main">Belum ada transaksi</p>
                        <p class="mt-1 text-xs text-ink-muted">Riwayat transaksi karyawan akan muncul di sini.</p>
                    </div>
                @endforelse
            </div>

            @if ($totalTransactions > 0)
                <a href="{{ route('order.index', ['user_id' => $employee->user_id]) }}"
                    class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl border border-surface-border px-4 py-3 text-sm font-semibold text-ink-main transition hover:bg-surface-ivory">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01" />
                    </svg>
                    Lihat Semua Transaksi
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M5 12h14M13 6l6 6-6 6" />
                    </svg>
                </a>
            @endif
        </section>

        {{-- HAK AKSES MENU --}}
        <section>
            <div class="flex items-center justify-between gap-3">
                <h4 class="text-sm font-bold text-ink-main">Hak Akses Menu</h4>
                <span class="text-xs text-ink-muted">{{ $pages->count() }} menu</span>
            </div>

            @if ($pageParents->count())
                <div class="mt-3 space-y-2">
                    @foreach ($pageParents as $parent)
                        @php
                            $children = $childByParent[$parent->id] ?? collect();
                        @endphp
                        <div class="rounded-xl border border-surface-border bg-white p-3">
                            <div class="flex items-center gap-2">
                                <span class="text-sm font-semibold text-ink-main">{{ $parent->name }}</span>
                                @if ($children->count())
                                    <span
                                        class="rounded-full bg-surface-ivory px-2 py-0.5 text-[11px] font-medium text-ink-muted">
                                        {{ $children->count() }} submenu
                                    </span>
                                @endif
                            </div>
                            @if ($children->count())
                                <div class="mt-2 flex flex-wrap gap-1.5">
                                    @foreach ($children as $child)
                                        <span
                                            class="inline-flex items-center rounded bg-surface-ivory px-2 py-0.5 text-xs text-ink-main">
                                            {{ $child->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="mt-3 rounded-xl border border-dashed border-surface-border px-4 py-6 text-center">
                    <p class="text-sm font-medium text-ink-main">Belum ada menu</p>
                    <p class="mt-1 text-xs text-ink-muted">Menu yang di-assign akan muncul di sini.</p>
                </div>
            @endif
        </section>

        {{-- IZIN AKSI --}}
        <section>
            <div class="flex items-center justify-between gap-3">
                <h4 class="text-sm font-bold text-ink-main">Izin Aksi</h4>
                <span class="text-xs text-ink-muted">{{ $permissions->count() }} izin</span>
            </div>

            @if ($permissions->count())
                <div class="mt-3 flex flex-wrap gap-1.5">
                    @foreach ($permissions as $perm)
                        <span
                            class="inline-flex items-center rounded-lg bg-brand-50 px-2.5 py-1 text-xs font-medium text-brand-800 ring-1 ring-inset ring-brand-200">
                            {{ $perm->label ?? $perm->action_name }}
                        </span>
                    @endforeach
                </div>
            @else
                <div class="mt-3 rounded-xl border border-dashed border-surface-border px-4 py-6 text-center">
                    <p class="text-sm font-medium text-ink-main">Belum ada izin aksi</p>
                    <p class="mt-1 text-xs text-ink-muted">Izin yang di-assign akan muncul di sini.</p>
                </div>
            @endif
        </section>
    </div>

    {{-- FOOTER AKSI --}}
    @if ($canManageEmployee && $employee->role !== 'owner')
        <div
            class="flex shrink-0 flex-col gap-2 border-t border-surface-border bg-white px-5 py-4 sm:flex-row sm:justify-end">
            @if ($employee->is_active)
                <form method="POST" action="{{ route('employee.destroy', $employee->id) }}"
                    data-confirm="Nonaktifkan karyawan {{ $name }}?">
                    @csrf @method('DELETE')
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 hover:bg-red-50 sm:w-auto">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="m9 9 6 6m0-6-6 6" />
                        </svg>
                        Nonaktifkan
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('employee.activate', $employee->id) }}"
                    data-confirm="Aktifkan kembali karyawan {{ $name }}?">
                    @csrf @method('PATCH')
                    <button type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-lg border border-brand-200 bg-white px-4 py-2.5 text-sm font-semibold text-brand-800 hover:bg-brand-50 sm:w-auto">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="1.8">
                            <circle cx="12" cy="12" r="9" />
                            <path d="m8 12 3 3 5-6" />
                        </svg>
                        Aktifkan
                    </button>
                </form>
            @endif

            <button type="button" data-action="employee-edit" data-id="{{ $employee->id }}"
                class="inline-flex w-full items-center justify-center gap-2 rounded-lg bg-brand-800 px-4 py-2.5 text-sm font-semibold text-white hover:bg-brand-900 sm:w-auto">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                    <path d="M11 2l3 3-9 9H2v-3L11 2z" />
                </svg>
                Edit Karyawan
            </button>
        </div>
    @endif
</div>
