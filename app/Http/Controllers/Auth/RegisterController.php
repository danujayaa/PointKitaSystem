<?php
// ============================================================
//  1. app/Http/Controllers/Auth/RegisterController.php
//  Setelah register → redirect ke login dengan flash message
// ============================================================

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterRequest;
use App\Services\SupabaseService;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class RegisterController extends Controller
{
    public function __construct(
        private SupabaseService $supabase
    ) {}

    // GET /register → tampilkan form
    public function show(): View
    {
        return view('auth.registerPage');
    }

    // POST /register → proses pendaftaran
    public function store(RegisterRequest $request): RedirectResponse
    {
        // Kirim ke Supabase Auth API
        $result = $this->supabase->register(
            email:    $request->email,
            password: $request->password,
            name:     $request->name,
        );

        // Jika gagal → kembali ke form dengan pesan error
        if (! $result['success']) {
            return back()
                ->withInput()
                ->with('toast', [
                    'type'    => 'error',
                    'title'   => 'Pendaftaran Gagal',
                    'message' => $result['message'],
                ]);
        }

        // Jika berhasil → redirect ke LOGIN dengan notifikasi sukses
        return redirect()
            ->route('login')
            ->with('toast', [
                'type'    => 'success',
                'title'   => 'Akun Berhasil Dibuat! 🎉',
                'message' => 'Selamat datang, ' . $request->name . '! Silakan masuk.',
            ]);
    }
}
