<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsurePosSession
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->session()->has('store_member_id')) {
            return redirect()
                ->route('login')
                ->with('toast', [
                    'type'    => 'warning',
                    'title'   => 'Sesi Berakhir',
                    'message' => 'Silakan login ulang sebagai kasir.',
                ]);
        }

        return $next($request);
    }
}
