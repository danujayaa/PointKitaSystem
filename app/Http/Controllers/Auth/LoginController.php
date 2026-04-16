<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Services\SupabaseService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    public function __construct(
        private SupabaseService $supabase
    ) {}

    // GET /login → tampilkan form
    public function show(): View
    {
        return view('auth.loginPage');
    }

    // POST /login → proses login
    public function store(LoginRequest $request): RedirectResponse
    {
        // Kirim ke Supabase Auth API
        $result = $this->supabase->login(
            email:    $request->email,
            password: $request->password,
        );

        // Jika gagal → kembali ke form dengan error
        if (! $result['success']) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type'    => 'error',
                    'title'   => 'Login Gagal',
                    'message' => $result['message'],
                ]);
        }

        // Simpan token ke session Laravel
        session([
            'auth_token'   => $result['access_token'],
            'refresh_token'=> $result['refresh_token'],
            'user_id'      => $result['user_id'],
            'user_email'   => $result['email'],
        ]);

        // Redirect ke dashboard
        return redirect()
            ->intended(route('dashboard'))
            ->with('toast', [
                'type'    => 'success',
                'title'   => 'Selamat Datang!',
                'message' => 'Anda berhasil masuk ke PointKita.',
            ]);
    }

    // POST /logout → proses logout
    public function destroy(): RedirectResponse
    {
        $token = session('auth_token');

        if ($token) {
            $this->supabase->logout($token);
        }

        session()->flush();

        return redirect()
            ->route('login')
            ->with('toast', [
                'type'    => 'info',
                'title'   => 'Sampai Jumpa!',
                'message' => 'Anda telah berhasil keluar.',
            ]);
    }
}
