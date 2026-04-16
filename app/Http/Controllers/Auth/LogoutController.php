<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SupabaseAuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function __construct(private SupabaseAuthService $auth) {}

    public function logout(Request $request): RedirectResponse
    {
        // Invalidasi token di Supabase
        $token = session('supabase_access_token');
        if ($token) {
            $this->auth->logout($token);
        }

        // Hapus session Laravel
        $request->session()->flush();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('success', 'Anda telah berhasil keluar.');
    }
}
