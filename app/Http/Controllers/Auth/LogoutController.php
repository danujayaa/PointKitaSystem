<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    public function logout(Request $request): RedirectResponse
    {
        // Logout user Laravel
        Auth::logout();

        // Hapus session
        $request->session()->invalidate();

        // Regenerate CSRF token
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('toast', [
                'type'    => 'info',
                'title'   => 'Sampai Jumpa!',
                'message' => 'Anda telah berhasil keluar.',
            ]);
    }
}
