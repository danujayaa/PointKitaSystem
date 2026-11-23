@php
    $isEdit = isset($employee) && $employee;
    $action = $isEdit
        ? route('employee.update', $employee->id)
        : route('employee.store');

    $m = $isEdit ? [
        'name'             => $employee->user->name,
        'phone'            => $employee->user->phone,
        'role'             => $employee->role,
        'employee_code'    => $employee->employee_code,
        'job_title'        => $employee->job_title,
        'can_login_pos'    => (bool) $employee->can_login_pos,
        'page_ids'         => $employee->pages->pluck('id')->all(),
        'permission_names' => $employee->permissions->pluck('action_name')->all(),
    ] : [
        'name' => '', 'phone' => '', 'role' => $default_role ?? 'cashier',
        'employee_code' => '', 'job_title' => '', 'can_login_pos' => true,
        'page_ids' => [], 'permission_names' => [],
    ];

    $selectedPageIds = array_map('strval', old('page_ids', $m['page_ids']));
    $selectedPerms   = array_map('strval', old('permissions', $m['permission_names']));
@endphp

<div class="flex min-h-0 flex-1 flex-col" data-modal-size="3xl" data-init="employee-form">

    {{-- HEADER --}}
    <div class="flex shrink-0 items-center justify-between border-b border-surface-border px-6 py-4">
        <div class="flex items-center gap-3">
            <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 text-brand-800">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                    <circle cx="7.5" cy="6" r="3" />
                    <path d="M1 16c0-3 2.9-5.5 6.5-5.5" />
                    <circle cx="14" cy="8" r="3" />
                    <path d="M19 16c0-3-2.2-5.5-5-5.5s-5 2.5-5 5.5" />
                </svg>
            </div>
            <h2 class="text-base font-semibold text-ink-main">
                {{ $isEdit ? 'Edit Karyawan' : 'Tambah Karyawan' }}
            </h2>
        </div>
        <button type="button" onclick="closeAsyncModal()"
            class="flex h-9 w-9 items-center justify-center rounded-lg text-ink-muted hover:bg-surface-subtle"
            aria-label="Tutup">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    {{-- FORM --}}
    <form data-async-form
          data-confirm="{{ $isEdit ? 'Simpan perubahan data karyawan ini?' : 'Tambahkan karyawan ini?' }}"
          method="POST" action="{{ $action }}"
          class="flex min-h-0 flex-1 flex-col">
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="min-h-0 flex-1 space-y-6 overflow-y-auto p-6">

            {{-- NAMA & HP --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="field_name" class="mb-2 block text-sm font-medium text-ink-main">
                        Nama Lengkap <span class="text-red-600">*</span>
                    </label>
                    <input type="text" name="name" id="field_name" required maxlength="255"
                        value="{{ old('name', $m['name']) }}"
                        placeholder="Nama karyawan"
                        class="w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                    <span data-error-for="name" class="mt-1 block text-xs text-red-600"></span>
                </div>

                <div>
                    <label for="field_phone" class="mb-2 block text-sm font-medium text-ink-main">No. HP</label>
                    <input type="text" name="phone" id="field_phone" maxlength="30"
                        value="{{ old('phone', $m['phone']) }}"
                        placeholder="08xx-xxxx-xxxx"
                        class="w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                </div>
            </div>

            {{-- ROLE --}}
            <div>
                <label for="field_role" class="mb-2 block text-sm font-medium text-ink-main">
                    Role <span class="text-red-600">*</span>
                </label>
                <select name="role" id="field_role" required
                    @disabled(! $can_change_role)
                    class="w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100 disabled:bg-surface-subtle">
                    <option value="cashier" @selected(old('role', $m['role']) === 'cashier')>Kasir</option>
                    <option value="manager" @selected(old('role', $m['role']) === 'manager')>Manager</option>
                </select>
                @if (! $can_change_role)
                    <input type="hidden" name="role" value="{{ old('role', $m['role']) }}">
                    <p class="mt-1.5 text-xs text-ink-subtle">Hanya owner yang dapat mengubah role.</p>
                @endif
            </div>

            {{-- KODE & JABATAN --}}
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">
                <div>
                    <label for="field_employee_code" class="mb-2 block text-sm font-medium text-ink-main">Kode Pegawai</label>
                    <input type="text" name="employee_code" id="field_employee_code" maxlength="50"
                        value="{{ old('employee_code', $m['employee_code']) }}"
                        placeholder="Contoh: KSR-001"
                        class="w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                </div>
                <div>
                    <label for="field_job_title" class="mb-2 block text-sm font-medium text-ink-main">Jabatan</label>
                    <input type="text" name="job_title" id="field_job_title" maxlength="100"
                        value="{{ old('job_title', $m['job_title']) }}"
                        placeholder="Contoh: Barista"
                        class="w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100">
                </div>
            </div>

            {{-- LOGIN POS --}}
            <div>
                <label class="flex cursor-pointer items-center gap-3">
                    <input type="checkbox" name="can_login_pos" value="1" id="field_can_login_pos"
                        @checked(old('can_login_pos', $m['can_login_pos']))
                        class="h-4 w-4 rounded border-gray-300 accent-brand-800">
                    <span class="text-sm font-medium text-ink-main">Boleh login POS</span>
                </label>
                <p class="mt-1.5 text-xs text-ink-muted">
                    Jika dicentang, karyawan dapat membuka aplikasi kasir/POS.
                </p>
            </div>

            {{-- HAK AKSES MENU --}}
            <div>
                <div class="mb-3">
                    <label class="block text-sm font-semibold text-ink-main">Hak Akses Menu</label>
                    <p class="mt-1 text-xs text-ink-muted">Pilih menu yang dapat diakses oleh karyawan di toko ini.</p>
                </div>

                <div id="accessGrid" class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    @forelse ($pages as $page)
                        @php
                            $childIds = collect($page['children'] ?? [])->pluck('id')->map(fn ($id) => (string) $id)->all();
                            $allIds   = array_merge([(string) $page['id']], $childIds);

                            $checkedAny = count(array_intersect($allIds, $selectedPageIds)) > 0;
                            $checkedAll = count($childIds) > 0
                                ? count(array_intersect($childIds, $selectedPageIds)) === count($childIds)
                                : in_array((string) $page['id'], $selectedPageIds, true);

                            // permission untuk halaman ini
                            $pagePerms = collect();
                            foreach ($allIds as $pid) {
                                foreach ($permissionByPageId[$pid] ?? [] as $p) {
                                    $pagePerms->put($p['action'], $p);
                                }
                            }
                            $hasChildren = count($page['children'] ?? []) > 0;
                        @endphp

                        <div class="min-w-0 overflow-hidden rounded-xl border border-surface-border bg-white" data-access-group="{{ $page['id'] }}">
                            <label class="flex cursor-pointer items-center gap-3 border-b border-surface-border bg-surface-ivory px-4 py-3">
                                <input type="checkbox" name="page_ids[]" value="{{ $page['id'] }}"
                                    data-page-parent
                                    data-parent-id="{{ $page['id'] }}"
                                    @checked($checkedAll)
                                    class="h-4 w-4 shrink-0 cursor-pointer rounded border-gray-300 accent-brand-800">
                                <span class="min-w-0 flex-1 text-sm font-semibold text-ink-main">{{ $page['name'] }}</span>
                                @if ($hasChildren)
                                    <span class="ml-auto shrink-0 rounded-full bg-surface-subtle px-2 py-0.5 text-xs font-medium text-ink-muted"
                                          data-access-count>
                                        {{ count(array_intersect($childIds, $selectedPageIds)) }}/{{ count($childIds) }}
                                    </span>
                                @endif
                            </label>

                            @if ($hasChildren)
                                <div class="space-y-1 p-3">
                                    @foreach ($page['children'] as $child)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2 hover:bg-brand-50/40">
                                            <input type="checkbox" name="page_ids[]" value="{{ $child['id'] }}"
                                                data-page-child
                                                data-parent-id="{{ $page['id'] }}"
                                                @checked(in_array((string) $child['id'], $selectedPageIds, true))
                                                class="h-4 w-4 shrink-0 rounded border-gray-300 accent-brand-800">
                                            <span class="min-w-0 text-sm text-ink-main">{{ $child['name'] }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            @if ($pagePerms->isNotEmpty())
                                <div class="border-t border-surface-border bg-surface-ivory/50 px-4 py-3">
                                    <p class="mb-2 text-xs font-semibold uppercase tracking-wide text-ink-muted">Izin Aksi</p>
                                    <div class="space-y-1.5">
                                        @foreach ($pagePerms as $perm)
                                            <label class="flex cursor-pointer items-center gap-2.5">
                                                <input type="checkbox" name="permissions[]" value="{{ $perm['action'] }}"
                                                    data-permission
                                                    data-page-id="{{ $page['id'] }}"
                                                    @checked(in_array($perm['action'], $selectedPerms, true))
                                                    @disabled(! $checkedAny)
                                                    class="h-4 w-4 shrink-0 rounded border-gray-300 accent-brand-800">
                                                <span class="text-sm text-ink-main">{{ $perm['label'] }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="col-span-full rounded-xl border border-dashed border-surface-border px-4 py-6 text-center text-sm text-ink-muted">
                            Belum ada menu yang tersedia.
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- PIN --}}
            <div>
                <label for="field_pin" class="mb-2 block text-sm font-medium text-ink-main">
                    PIN Kasir <span class="font-normal text-ink-subtle">(6 digit)</span>
                </label>
                <input type="password" name="pin" id="field_pin" maxlength="6" inputmode="numeric" pattern="[0-9]{6}"
                    class="w-full rounded-xl border border-surface-border bg-white px-4 py-3 text-sm tracking-widest outline-none focus:border-brand-500 focus:ring-4 focus:ring-brand-100"
                    placeholder="••••••">
                <span data-error-for="pin" class="mt-1 block text-xs text-red-600"></span>
                <small class="mt-2 block text-xs text-ink-muted">Kosongkan jika tidak ingin mengubah PIN.</small>
            </div>
        </div>

        <div class="flex shrink-0 items-center justify-end gap-3 border-t border-surface-border bg-white px-6 py-4">
            <button type="button" onclick="closeAsyncModal()"
                class="rounded-xl border border-surface-border bg-white px-5 py-2.5 text-sm font-medium text-ink-muted hover:bg-surface-ivory">
                Batal
            </button>
            <button type="submit"
                class="rounded-xl bg-brand-800 px-6 py-2.5 text-sm font-semibold text-white hover:bg-brand-900 focus:outline-none focus:ring-4 focus:ring-brand-200">
                {{ $isEdit ? 'Simpan Perubahan' : 'Simpan' }}
            </button>
        </div>
    </form>
</div>