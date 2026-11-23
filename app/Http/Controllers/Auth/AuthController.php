<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\CheckEmailRequest;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Requests\Auth\CashierLoginRequest;
use App\Models\Auth\Term;
use App\Models\Core\Store;
use App\Services\Auth\AuthService;
use App\Services\Auth\EmailVerificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
        protected EmailVerificationService $emailVerificationService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | Login
    |--------------------------------------------------------------------------
    */

    public function showLogin(): View
    {
        return view('auth.loginPage');
    }

    public function login(
        LoginRequest $request
    ): RedirectResponse {

        $result = $this->authService->login(
            $request->only([
                'email',
                'password',
            ]),
            $request->boolean('remember')
        );

        if (!$result['success']) {

            if ($result['reason'] === 'email_not_verified') {
                return redirect()
                    ->route('verification.notice', [
                        'email' => $request->input('email'),
                    ])
                    ->with('toast', [
                        'type' => 'warning',
                        'title' => 'Email Belum Diverifikasi',
                        'message' => 'Silakan verifikasi email Anda terlebih dahulu.',
                    ]);
            }

            if ($result['reason'] === 'account_inactive') {
                return back()
                    ->withInput($request->only('email'))
                    ->with('toast', [
                        'type' => 'error',
                        'title' => 'Akun Tidak Aktif',
                        'message' => 'Akun Anda sedang tidak aktif.',
                    ]);
            }

            return back()
                ->withInput($request->only('email'))
                ->with('toast', [
                    'type' => 'error',
                    'title' => 'Login Gagal',
                    'message' => 'Email atau password salah.',
                ]);
        }

        $request->session()->regenerate();

        $user = $request->user();

        // Superadmin → dashboard khusus superadmin
        if ($user->is_superadmin) {
            return redirect()
                ->route('superadmin.dashboard.index')
                ->with('toast', [
                    'type' => 'success',
                    'title' => 'Selamat Datang!',
                    'message' => 'Anda berhasil masuk sebagai Superadmin.',
                ]);
        }

        return redirect()
            ->intended(route('dashboard.index'))
            ->with('toast', [
                'type' => 'success',
                'title' => 'Selamat Datang!',
                'message' => 'Anda berhasil masuk ke PointKita.',
            ]);
    }

    public function cashierLogin(
        CashierLoginRequest $request
    ): RedirectResponse {
        $store = Store::query()
            ->where(
                'store_code',
                strtoupper(trim($request->input('store_code')))
            )
            ->where('is_active', true)
            ->first();

        if (!$store) {
            return back()
                ->withInput($request->only('store_code'))
                ->with('toast', [
                    'type' => 'error',
                    'title' => 'Login Gagal',
                    'message' => 'Kode toko atau PIN kasir salah.',
                ]);
        }

        $members = $store->members()
            ->with('user')
            ->whereIn('role', ['cashier', 'manager'])
            ->where('is_active', true)
            ->where('can_login_pos', true)
            ->whereHas('user', function ($query) {
                $query->where('is_active', true);
            })
            ->get();

        $matchedMembers = $members->first(function ($member) use ($request) {
            return $member->pin
                && Hash::check(
                    (string) $request->input('pin'),
                    $member->pin
                );
        });

        if ($matchedMembers->count() > 1) {
            // Data lama duplikat — tolak login, minta admin perbaiki PIN
            return back()
                ->withInput($request->only('store_code'))
                ->with('toast', [
                    'type' => 'error',
                    'title' => 'Login Gagal',
                    'message' => 'PIN ini terdaftar di lebih dari satu pegawai. Hubungi owner untuk memperbaiki PIN.',
                ]);
        }

        $member = $matchedMembers->first();

        if (!$member || !$member->user) {
            return back()
                ->withInput($request->only('store_code'))
                ->with('toast', [
                    'type' => 'error',
                    'title' => 'Login Gagal',
                    'message' => 'Kode toko atau PIN salah.',
                ]);
        }

        Auth::login($member->user);

        $request->session()->regenerate();

        $request->session()->put([
            'current_store_id' => $store->id,
            'store_member_id' => $member->id,
        ]);

        return redirect()
            ->route('dashboard.index')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Selamat Datang!',
                'message' => 'Anda berhasil masuk sebagai kasir.',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Register
    |--------------------------------------------------------------------------
    */

    public function showRegister(): View
    {
        $terms = Term::query()
            ->where('type', 'terms')
            ->where('is_active', true)
            ->latest('published_at')
            ->first();

        $privacyPolicy = Term::query()
            ->where('type', 'privacy_policy')
            ->where('is_active', true)
            ->latest('published_at')
            ->first();

        return view('auth.registerPage', [
            'terms' => $terms ? [
                'title' => $terms->title,
                'version' => $terms->version,
                'content' => $terms->content,
            ] : null,

            'privacyPolicy' => $privacyPolicy ? [
                'title' => $privacyPolicy->title,
                'version' => $privacyPolicy->version,
                'content' => $privacyPolicy->content,
            ] : null,
        ]);
    }

    public function register(
        RegisterRequest $request
    ): RedirectResponse {

        $user = $this->authService->register(
            $request->validated()
        );

        $this->emailVerificationService->sendOtp($user, 'email_verification');

        return redirect()
            ->route('verification.notice', ['email' => $user->email])
            ->with('toast', [
                'type' => 'success',
                'title' => 'Pendaftaran Berhasil',
                'message' => 'Kode verifikasi telah dikirim ke email Anda.',
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    public function logout(
        Request $request
    ): RedirectResponse {

        $this->authService->logout($request);

        return redirect()
            ->route('login')
            ->with('toast', [
                'type' => 'success',
                'title' => 'Sampai Jumpa!',
                'message' => 'Anda telah berhasil keluar.',
            ]);
    }

    public function checkEmail(CheckEmailRequest $request)
    {
        return response()->json([
            'available' => $this->authService->emailAvailable(
                $request->validated('email')
            ),
        ]);
    }
}
