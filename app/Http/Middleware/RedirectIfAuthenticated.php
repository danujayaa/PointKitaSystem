<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (session('supabase_access_token')) {
            return redirect()->route('dashboard');
        }
        return $next($request);
    }
}
