<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LoginController extends Controller
{
    // GET /login
    public function show(): View
    {
        return view('auth.loginPage');
    }

    // POST /login
    public function store(LoginRequest $request): RedirectResponse
    {
        // Data login
        $credentials = [
            'email'    => $request->email,
            'password' => $request->password,
        ];

        // Coba login
        if (! Auth::attempt($credentials, $request->boolean('remember'))) {

            return back()
                ->withInput()
                ->with('toast', [
                    'type'    => 'error',
                    'title'   => 'Login Gagal',
                    'message' => 'Email atau password salah.',
                ]);
        }

        // Regenerate session agar aman
        $request->session()->regenerate();

        // Redirect ke dashboard
        return redirect()
            ->intended(route('dashboard'))
            ->with('toast', [
                'type'    => 'success',
                'title'   => 'Selamat Datang!',
                'message' => 'Anda berhasil masuk ke PointKita.',
            ]);
    }

    // POST /logout
    public function destroy(): RedirectResponse
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('toast', [
                'type'    => 'info',
                'title'   => 'Sampai Jumpa!',
                'message' => 'Anda telah berhasil keluar.',
            ]);
    }
}
