<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthSession
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (! session('auth_token')) {
            return redirect()->route('login')
                ->with('toast', [
                    'type'    => 'warning',
                    'title'   => 'Akses Ditolak',
                    'message' => 'Silakan login terlebih dahulu.',
                ]);
        }

        return $next($request);
    }
}
