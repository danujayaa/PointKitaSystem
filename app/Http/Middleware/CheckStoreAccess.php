<?php
namespace App\Http\Middleware;

use App\Models\StoreMember;
use App\Models\Store;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStoreAccess
{
    /**
     * Gunakan: ->middleware('store.access:admin')  → hanya owner & admin
     *          ->middleware('store.access:owner')  → hanya owner
     *          ->middleware('store.access')        → semua role (kasir juga boleh)
     */
    public function handle(Request $request, Closure $next, string $minRole = 'kasir'): Response
    {
        $userId  = session('supabase_user_id');
        $storeId = session('active_store_id');

        if (! $storeId) {
            return redirect()->route('stores.select')
                ->with('error', 'Pilih toko terlebih dahulu.');
        }

        // Cek apakah user punya akses ke toko ini
        $member = StoreMember::where('store_id', $storeId)
            ->where('user_id', $userId)
            ->where('status', 'aktif')
            ->first();

        $isOwner = Store::where('id', $storeId)
            ->where('owner_id', $userId)
            ->exists();

        if (! $member && ! $isOwner) {
            abort(403, 'Anda tidak memiliki akses ke toko ini.');
        }

        $userRole = $member?->role ?? 'owner';

        // Cek minimum role
        $roleHierarchy = ['kasir' => 1, 'admin' => 2, 'owner' => 3];
        $requiredLevel = $roleHierarchy[$minRole] ?? 1;
        $userLevel     = $roleHierarchy[$userRole] ?? 1;

        if ($userLevel < $requiredLevel) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        // Inject ke request
        $request->merge([
            'store_member' => $member,
            'auth_role'    => $userRole,
        ]);

        return $next($request);
    }
}
