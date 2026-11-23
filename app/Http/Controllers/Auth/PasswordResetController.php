<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Core\User;
use App\Rules\StrongPassword;
use App\Services\Auth\EmailVerificationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function __construct(
        protected EmailVerificationService $verificationService
    ) {}

    /**
     * Halaman input email.
     */
    public function showRequest(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Kirim OTP reset password.
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => [
                'required',
                'email',
            ],
        ]);

        $email = strtolower(trim($request->email));

        $user = User::query()
            ->where('email', $email)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | Jangan bocorkan apakah email terdaftar
        |--------------------------------------------------------------------------
        */

        if (!$user) {
            return back()->with('toast', [
                'type' => 'success',
                'title' => 'Permintaan Diproses',
                'message' => 'Jika email tersebut terdaftar, kode OTP akan dikirim.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Email harus sudah diverifikasi
        |--------------------------------------------------------------------------
        */

        if (!$user->email_verified_at) {
            return back()->with('toast', [
                'type' => 'error',
                'title' => 'Email Belum Diverifikasi',
                'message' => 'Email akun Anda belum diverifikasi.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Akun tidak aktif
        |--------------------------------------------------------------------------
        */

        if (!$user->is_active) {
            return back()->with('toast', [
                'type' => 'error',
                'title' => 'Akun Tidak Aktif',
                'message' => 'Akun Anda sedang tidak aktif.',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Kirim OTP
        |--------------------------------------------------------------------------
        */

        $this->verificationService->sendOtp(
            $user,
            'password_reset'
        );

        session([
            'password_reset_email' => $user->email,
        ]);

        return redirect()
            ->route('password.otp')
            ->with('toast', [
                'type' => 'success',
                'title' => 'OTP Dikirim',
                'message' => 'Kode OTP telah dikirim ke email Anda.',
            ]);
    }

    /**
     * Halaman input OTP.
     */
    public function showOtp(): View|\Illuminate\Http\RedirectResponse
    {
        $email = session('password_reset_email');

        if (!$email) {
            return redirect()
                ->route('password.request');
        }

        return view('auth.verify-password-otp', [
            'email' => $email,
        ]);
    }

    /**
     * Verifikasi OTP.
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => [
                'required',
                'digits:6',
            ],
        ]);

        $email = session('password_reset_email');

        if (!$email) {
            return redirect()
                ->route('password.request');
        }

        $user = User::query()
            ->where('email', $email)
            ->first();

        if (!$user) {
            return redirect()
                ->route('password.request');
        }

        $verified = $this->verificationService->verify(
            $user,
            'password_reset',
            $request->otp
        );

        if (!$verified) {
            return back()
                ->withInput()
                ->withErrors([
                    'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.',
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Tandai session sebagai OTP yang sudah diverifikasi
        |--------------------------------------------------------------------------
        */

        session([
            'password_reset_user_id' => $user->id,
            'password_reset_verified' => true,
        ]);

        return redirect()
            ->route('password.reset');
    }

    /**
     * Halaman password baru.
     */
    public function showReset(): View|\Illuminate\Http\RedirectResponse
    {
        if (
            !session('password_reset_verified') ||
            !session('password_reset_user_id')
        ) {
            return redirect()
                ->route('password.request');
        }

        return view('auth.reset-password');
    }

    /**
     * Simpan password baru.
     */
    public function reset(Request $request)
    {
        $request->validate([
            'password' => [
                'required',
                'confirmed',
                new StrongPassword(),
            ],
        ], [
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pastikan OTP sudah diverifikasi
        |--------------------------------------------------------------------------
        */

        if (
            !session('password_reset_verified') ||
            !session('password_reset_user_id')
        ) {
            return redirect()
                ->route('password.request');
        }

        $user = User::find(
            session('password_reset_user_id')
        );

        if (!$user) {
            $this->clearResetSession();

            return redirect()
                ->route('password.request');
        }

        /*
        |--------------------------------------------------------------------------
        | Update password
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($user, $request) {

            $user->password = Hash::make(
                $request->password
            );

            $user->save();

            /*
            |--------------------------------------------------------------------------
            | OTP hanya boleh digunakan sekali
            |--------------------------------------------------------------------------
            */

            $this->verificationService->deleteOtp(
                $user,
                'password_reset'
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Invalidate session reset
        |--------------------------------------------------------------------------
        */

        $request->session()->invalidate();

        /*
        |--------------------------------------------------------------------------
        | Generate CSRF token baru
        |--------------------------------------------------------------------------
        */

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Password Berhasil Diubah',
                'message' => 'Password berhasil diubah. Silakan login kembali.',
            ]);
    }

    /**
     * Kirim ulang OTP.
     */
    public function resendOtp()
    {
        $email = session('password_reset_email');

        if (!$email) {
            return redirect()
                ->route('password.request');
        }

        $user = User::query()
            ->where('email', $email)
            ->first();

        if (!$user) {
            return redirect()
                ->route('password.request');
        }

        $this->verificationService->sendOtp(
            $user,
            'password_reset'
        );

        return back()->with('toast', [
            'type' => 'success',
            'title' => 'OTP Dikirim',
            'message' => 'Kode OTP baru telah dikirim ke email Anda.',
        ]);
    }

    /**
     * Bersihkan session reset password.
     */
    private function clearResetSession(): void
    {
        session()->forget([
            'password_reset_email',
            'password_reset_user_id',
            'password_reset_verified',
        ]);
    }
}
