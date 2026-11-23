<?php

namespace App\Services\Superadmin;

use App\Models\Core\Page;
use App\Models\Core\Store;
use App\Models\Core\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function index(Request $request): array
    {
        /*
        |--------------------------------------------------------------------------
        | USER QUERY — hanya non-superadmin
        |--------------------------------------------------------------------------
        */
        $query = User::query()
            ->where('is_superadmin', false);

        /*
        |--------------------------------------------------------------------------
        | SEARCH
        |--------------------------------------------------------------------------
        */
        if ($request->filled('q')) {
            $search = trim($request->input('q'));

            $query->where(function ($userQuery) use ($search) {
                $userQuery
                    ->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        /*
        |--------------------------------------------------------------------------
        | METRICS
        |--------------------------------------------------------------------------
        */
        $totalUsers = (clone $query)->count();

        $activeUsers = (clone $query)
            ->where('is_active', true)
            ->count();

        $inactiveUsers = (clone $query)
            ->where('is_active', false)
            ->count();

        // Owner & kasir ada di store_members, bukan di users
        $totalOwners = DB::table('store_members')
            ->where('role', 'owner')
            ->where('is_active', true)
            ->distinct('user_id')
            ->count('user_id');

        $totalCashiers = DB::table('store_members')
            ->where('role', 'cashier')
            ->where('is_active', true)
            ->distinct('user_id')
            ->count('user_id');

        /*
        |--------------------------------------------------------------------------
        | PAGINATION
        |--------------------------------------------------------------------------
        */
        $users = $query
            ->with([
                'member.store',
                'member.pages',
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        // Data tambahan untuk modal edit
        $users->getCollection()->transform(function ($user) {
            $user->page_ids = $user->member
                ? $user->member->pages->pluck('id')->values()
                : collect();

            $user->store_id   = $user->member?->store_id;
            $user->store_name = $user->member?->store?->name;
            $user->role_label = $user->member?->role
                ? ucfirst($user->member->role)
                : '-';

            return $user;
        });

        /*
        |--------------------------------------------------------------------------
        | PAGES untuk modal hak akses
        |--------------------------------------------------------------------------
        */
        $pages = Page::with([
            'children' => function ($query) {
                $query
                    ->where('is_active', true)
                    ->where('is_ready', true)
                    ->orderBy('sort_order');
            }
        ])
            ->whereNull('parent_id')
            ->where('panel', 'user')
            ->where('is_active', true)
            ->where('is_ready', true)
            ->orderBy('sort_order')
            ->get();

        return [
            'totalUsers'     => $totalUsers,
            'activeUsers'    => $activeUsers,
            'inactiveUsers'  => $inactiveUsers,
            'totalOwners'    => $totalOwners,
            'totalCashiers'  => $totalCashiers,
            'users'          => $users,
            'pages'          => $pages,
        ];
    }

    public function searchStores(string $search = '')
    {
        $search = trim($search);

        // Jangan mengirim semua toko ketika input masih kosong.
        if (mb_strlen($search) < 2) {
            return collect();
        }

        return Store::query()
            ->select(['id', 'name', 'address'])
            ->where('name', 'like', '%' . $search . '%')
            ->orderBy('name')
            ->limit(10)
            ->get()
            ->map(fn($store) => [
                'id'      => $store->id,
                'name'    => $store->name,
                'address' => $store->address,
            ]);
    }

    public function deactivate(User $user): array
    {
        return DB::transaction(function () use ($user) {
            $user->update(['is_active' => false]);

            return [
                'updated' => true,
                'message' => 'User berhasil dinonaktifkan',
            ];
        });
    }

    public function activate(User $user): array
    {
        return DB::transaction(function () use ($user) {
            $user->update(['is_active' => true]);

            return [
                'updated' => true,
                'message' => 'User berhasil diaktifkan kembali',
            ];
        });
    }
}
