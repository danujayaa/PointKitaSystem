<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Core\User;
use App\Services\Auth\EmailVerificationService;
use Illuminate\Http\Request;

class EmailVerificationController extends Controller
{
    public function __construct(
        protected EmailVerificationService $verificationService
    ) {}

    public function show(Request $request)
    {
        return view('auth.verify-email', [
            'email' => $request->query('email'),
        ]);
    }


    public function verify(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'otp' => ['required', 'digits:6'],
        ]);

        $email = strtolower(trim($validated['email']));

        $user = User::query()
            ->where('email', $email)
            ->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'otp' => 'Kode verifikasi tidak valid.',
                ]);
        }

        $verified = $this->verificationService->verifyEmail(
            $user,
            $validated['otp']
        );

        if (!$verified) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa. Silakan minta kode baru jika diperlukan.',
                ]);
        }

        return redirect()
            ->route('login')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Email Terverifikasi',
                'message' => 'Email berhasil diverifikasi. Silakan login.',
            ]);
    }

    public function resend(Request $request)
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:255'],
        ]);

        $email = strtolower(trim($validated['email']));

        $user = User::query()
            ->where('email', $email)
            ->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tidak ditemukan.',
            ]);
        }

        if ($user->email_verified_at) {
            return redirect()
                ->route('login')
                ->with('toast', [
                    'type' => 'info',
                    'title' => 'Email Sudah Terverifikasi',
                    'message' => 'Silakan login ke akun Anda.',
                ]);
        }

        $this->verificationService->sendOtp(
            $user,
            'email_verification'
        );

        return back()->with('toast', [
            'type' => 'success',
            'title' => 'OTP Diproses',
            'message' => 'Kode verifikasi sedang diproses untuk dikirim ke email Anda.',
        ]);
    }
}
