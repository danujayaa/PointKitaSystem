<?php

namespace App\Services\Auth;

use App\Models\Auth\Term;
use App\Models\Core\User;
use App\Models\Auth\UserTerm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function login(
        array $credentials,
        bool $remember = false
    ): array {
        $email = strtolower(trim($credentials['email'] ?? ''));

        $user = User::query()
            ->where('email', $email)
            ->first();

        if (
            !$user ||
            !$user->password ||
            !Hash::check(
                $credentials['password'] ?? '',
                $user->password
            )
        ) {
            return [
                'success' => false,
                'reason' => 'invalid_credentials',
            ];
        }

        if (!$user->email_verified_at) {
            return [
                'success' => false,
                'reason' => 'email_not_verified',
            ];
        }

        if (!$user->is_active) {
            return [
                'success' => false,
                'reason' => 'account_inactive',
            ];
        }

        if (!Auth::attempt([
            'email' => $email,
            'password' => $credentials['password'],
        ], $remember)) {
            return [
                'success' => false,
                'reason' => 'invalid_credentials',
            ];
        }

        return [
            'success' => true,
            'user' => Auth::user(),
        ];
    }

    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name'     => $data['name'],
                'email'    => strtolower(trim($data['email'])),
                'password' => Hash::make($data['password']),
                'is_active' => false,
                'is_superadmin' => false,
            ]);

            $terms = Term::query()
                ->whereIn('type', ['terms', 'privacy_policy'])
                ->where('is_active', true)
                ->get();

            foreach ($terms as $term) {
                UserTerm::create([
                    'user_id'     => $user->id,
                    'term_id'     => $term->id,
                    'accepted_at' => now(),
                ]);
            }

            return $user;
        });
    }

    public function logout(Request $request): void
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    public function emailExists(string $email): bool
    {
        return User::query()
            ->where('email', strtolower(trim($email)))
            ->exists();
    }

    public function emailAvailable(string $email): bool
    {
        return !$this->emailExists($email);
    }
}
