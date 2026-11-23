<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPagePermission
{
    /**
     * Handle an incoming request.
     *
     * Parameter:
     * permission:product
     * permission:inventory
     * permission:cashier
     * permission:employee
     */
    public function handle(
        Request $request,
        Closure $next,
        string $page
    ): Response {
        $user = auth()->user();

        if (!$user || !$user->is_active) {
            abort(403, 'Akun tidak aktif atau tidak memiliki akses.');
        }

        /*
        |--------------------------------------------------------------------------
        | Superadmin
        |--------------------------------------------------------------------------
        */

        if ($user->is_superadmin) {
            return $next($request);
        }

        $storeMember = $user->member;

        if (
            !$storeMember ||
            !$storeMember->is_active ||
            !$storeMember->store?->is_active
        ) {
            abort(403, 'Akun belum terhubung dengan toko yang aktif.');
        }

        /*
        |--------------------------------------------------------------------------
        | Owner
        |--------------------------------------------------------------------------
        |
        | Owner mempunyai akses ke seluruh fitur yang terdaftar
        | di dalam sistem.
        |
        */

        if ($storeMember->role === 'owner') {
            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | Manajer dan Cashier
        |--------------------------------------------------------------------------
        */

        $hasPermission = $storeMember->pages()
            ->where('pages.panel', 'user')
            ->where('pages.route_name', $page . '.index')
            ->where('pages.is_active', true)
            ->where('pages.is_ready', true)
            ->exists();

        if (!$hasPermission) {
            abort(403, 'Anda tidak memiliki akses ke fitur ini.');
        }

        return $next($request);
    }
}
