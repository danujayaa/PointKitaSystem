<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStoreCompleted
{
    /**
     * Handle an incoming request.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        $user = auth()->user();

        if (!$user) {
            return $next($request);
        }

        // Superadmin tidak membutuhkan store
        if ($user->role === 'superadmin') {
            return $next($request);
        }

        // Owner / Cashier wajib mempunyai StoreMember
        if (!$user->member) {
            return redirect()->route('store.create');
        }

        return $next($request);
    }
}
