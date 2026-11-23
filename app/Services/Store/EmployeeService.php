<?php

namespace App\Services\Store;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use App\Models\Transaction\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\Core\Permission;

class EmployeeService
{
    public function index(Store $store, Request $request): array
    {
        $storeId = $store->id;
        $search  = trim($request->input('q', ''));

        /* METRICS */
        $employeeStats = StoreMember::query()
            ->leftJoin('users', 'users.id', '=', 'store_members.user_id')
            ->where('store_members.store_id', $storeId)
            ->when($search !== '', function ($query) use ($search) {
                $query->where('users.name', 'like', '%' . $search . '%');
            })
            ->selectRaw('
                COUNT(store_members.id) AS total_employees,
                COALESCE(SUM(CASE WHEN store_members.is_active = 1 THEN 1 ELSE 0 END), 0) AS active_employees,
                COALESCE(SUM(CASE WHEN store_members.is_active = 0 THEN 1 ELSE 0 END), 0) AS inactive_employees
            ')
            ->first();

        $totalEmployees    = (int) $employeeStats->total_employees;
        $activeEmployees   = (int) $employeeStats->active_employees;
        $inactiveEmployees = (int) $employeeStats->inactive_employees;

        /* TRANSAKSI HARI INI */
        $todayStart = today()->startOfDay();
        $todayEnd   = today()->endOfDay();

        $totalTransactionsToday = Order::query()
            ->where('store_id', $storeId)
            ->whereBetween('created_at', [$todayStart, $todayEnd])
            ->count();

        /* PAGINATION */
        $monthStart = now()->startOfMonth();
        $monthEnd   = now()->endOfMonth();

        $members = StoreMember::query()
            ->where('store_id', $storeId)
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', '%' . $search . '%');
                });
            })
            ->with(['user'])
            ->withCount([
                'orders as monthly_transactions' => function ($query) use ($monthStart, $monthEnd) {
                    $query->whereBetween('created_at', [$monthStart, $monthEnd]);
                },
            ])
            ->orderBy('joined_at', 'asc')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return [
            'totalEmployees'         => $totalEmployees,
            'activeEmployees'        => $activeEmployees,
            'inactiveEmployees'      => $inactiveEmployees,
            'totalTransactionsToday' => $totalTransactionsToday,
            'members'                => $members,
        ];
    }

    public function store(string $storeId, array $data): array
    {
        return DB::transaction(function () use ($storeId, $data) {

            $this->assertPinUnique($storeId, $data['pin'] ?? null);

            $user = User::create([
                'name'          => $data['name'],
                'phone'         => $data['phone'] ?? null,
                'is_active'     => true,
                'is_superadmin' => false,
            ]);

            $member = StoreMember::create([
                'store_id'      => $storeId,
                'user_id'       => $user->id,
                'role'          => $data['role'] ?? 'cashier',
                'employee_code' => $data['employee_code'] ?? null,
                'job_title'     => $data['job_title'] ?? null,
                'pin'           => !empty($data['pin']) ? Hash::make($data['pin']) : null,
                'is_active'     => true,
                'can_login_pos' => $data['can_login_pos'] ?? true,
                'joined_at'     => now()->toDateString(),
            ]);

            $member->pages()->sync($data['page_ids'] ?? []);
            $this->syncPermissions($member, $data['permissions'] ?? []);

            return [
                'created' => true,
                'message' => 'Karyawan berhasil ditambahkan.',
                'user'    => $user,
                'member'  => $member,
            ];
        });
    }

    public function update(StoreMember $member, array $data, bool $canChangeRole = false): array
    {
        return DB::transaction(function () use ($member, $data, $canChangeRole) {

            if (!empty($data['pin'])) {
                $this->assertPinUnique(
                    $member->store_id,
                    $data['pin'],
                    $member->id
                );
            }

            $memberData = [];

            if ($canChangeRole && !empty($data['role'])) {
                $memberData['role'] = $data['role'];
            }
            if (array_key_exists('employee_code', $data)) {
                $memberData['employee_code'] = $data['employee_code'];
            }
            if (array_key_exists('job_title', $data)) {
                $memberData['job_title'] = $data['job_title'];
            }
            if (array_key_exists('can_login_pos', $data)) {
                $memberData['can_login_pos'] = (bool) $data['can_login_pos'];
            }
            if (!empty($data['pin'])) {
                $memberData['pin'] = Hash::make($data['pin']);
            }

            if (!empty($memberData)) {
                $member->update($memberData);
            }

            $userData = [];
            if (array_key_exists('name', $data))  $userData['name']  = $data['name'];
            if (array_key_exists('phone', $data)) $userData['phone'] = $data['phone'];

            if (!empty($userData)) {
                $member->user()->update($userData);
            }

            $member->pages()->sync($data['page_ids'] ?? []);

            $this->syncPermissions($member, $data['permissions'] ?? []);

            return [
                'updated' => true,
                'message' => 'Data karyawan berhasil diperbarui.',
                'member'  => $member->fresh(),
            ];
        });
    }

    public function deactivate(StoreMember $member): array
    {
        return DB::transaction(function () use ($member) {
            $member->update(['is_active' => false]);

            return [
                'updated' => true,
                'message' => 'Karyawan berhasil dinonaktifkan.',
            ];
        });
    }

    public function activate(StoreMember $member): array
    {
        return DB::transaction(function () use ($member) {
            $member->update(['is_active' => true]);

            return [
                'updated' => true,
                'message' => 'Karyawan berhasil diaktifkan kembali.',
            ];
        });
    }

    private function syncPermissions(StoreMember $member, array $actionNames): void
    {
        $actionNames = array_values(array_unique(array_filter($actionNames)));

        if (empty($actionNames)) {
            $member->permissions()->sync([]);
            return;
        }

        $memberPageIds = $member->pages()->pluck('pages.id')->all();

        $valid = Permission::query()
            ->whereIn('action_name', $actionNames)
            ->where('is_active', true)
            ->whereHas('pages', function ($q) use ($memberPageIds) {
                $q->whereIn('pages.id', $memberPageIds);
            })
            ->get(['id', 'action_name']);

        $validActionNames = $valid->pluck('action_name')->all();
        $invalid          = array_diff($actionNames, $validActionNames);

        if (!empty($invalid)) {
            throw ValidationException::withMessages([
                'permissions' => 'Izin berikut membutuhkan akses menu yang sesuai: '
                    . implode(', ', $invalid),
            ]);
        }

        $member->permissions()->sync($valid->pluck('id')->all());
    }

    private function assertPinUnique(
        string $storeId,
        ?string $pin,
        ?string $ignoreMemberId = null
    ): void {
        if (blank($pin)) {
            return;
        }

        // Ambil semua PIN pegawai aktif di toko ini (kecuali diri sendiri)
        $query = StoreMember::where('store_id', $storeId)
            ->whereNotNull('pin')
            ->where('is_active', true);

        if ($ignoreMemberId) {
            $query->where('id', '!=', $ignoreMemberId);
        }

        $existingPins = $query->pluck('pin', 'id');

        // Cek satu per satu pakai Hash::check
        foreach ($existingPins as $memberId => $hashedPin) {
            if (Hash::check($pin, $hashedPin)) {
                throw ValidationException::withMessages([
                    'pin' => 'PIN ini sudah digunakan oleh pegawai lain di toko ini. Silakan pilih PIN lain.',
                ]);
            }
        }
    }
}
