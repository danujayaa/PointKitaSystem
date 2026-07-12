<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthSession
{
    public function handle(Request $request, Closure $next): mixed
    {
        // Cek apakah user sudah login
        if (! Auth::check()) {

            return redirect()
                ->route('login')
                ->with('toast', [
                    'type'    => 'warning',
                    'title'   => 'Akses Ditolak',
                    'message' => 'Silakan login terlebih dahulu.',
                ]);
        }

        return $next($request);
    }
}
