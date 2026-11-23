<?php

namespace App\Services\Auth;

use App\Mail\PasswordResetOtpMail;
use App\Mail\VerifyEmailOtpMail;
use App\Models\Auth\EmailVerification;
use App\Models\Core\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class EmailVerificationService
{
    public function sendOtp(User $user, string $type): void
    {
        if (!in_array($type, [
            'email_verification',
            'password_reset',
        ], true)) {
            throw new \InvalidArgumentException(
                'Tipe OTP tidak valid.'
            );
        }

        if (!$user->email) {
            throw new \InvalidArgumentException(
                'Pengguna tidak memiliki alamat email.'
            );
        }

        if (
            $type === 'email_verification'
            && $user->email_verified_at
        ) {
            return;
        }

        $otp = (string) random_int(100000, 999999);

        DB::transaction(function () use ($user, $type, $otp) {
            EmailVerification::query()
                ->where('user_id', $user->id)
                ->where('type', $type)
                ->delete();

            EmailVerification::create([
                'user_id' => $user->id,
                'type' => $type,
                'otp_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes(5),
                'attempts' => 0,
            ]);
        });

        $mail = match ($type) {
            'email_verification' => new VerifyEmailOtpMail(
                $user,
                $otp
            ),
            'password_reset' => new PasswordResetOtpMail(
                $user,
                $otp
            ),
        };

        Mail::to($user->email)->queue($mail);
    }

    /**
     * Verifikasi email dan aktivasi akun secara atomik.
     */
    public function verifyEmail(User $user, string $otp): bool
    {
        return DB::transaction(function () use ($user, $otp) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedUser) {
                return false;
            }

            if ($lockedUser->email_verified_at) {
                return true;
            }

            $verification = EmailVerification::query()
                ->where('user_id', $lockedUser->id)
                ->where('type', 'email_verification')
                ->lockForUpdate()
                ->first();

            if (!$verification) {
                return false;
            }

            if ($verification->expires_at->isPast()) {
                $verification->delete();

                return false;
            }

            if ($verification->attempts >= 5) {
                $verification->delete();

                return false;
            }

            $verification->attempts++;
            $verification->save();

            if (!Hash::check($otp, $verification->otp_hash)) {
                return false;
            }

            $lockedUser->forceFill([
                'email_verified_at' => now(),
                'is_active' => true,
            ])->save();

            $verification->delete();

            return true;
        });
    }

    /**
     * Verifikasi OTP umum, misalnya untuk reset password.
     */
    public function verify(
        User $user,
        string $type,
        string $otp
    ): bool {
        if (!in_array($type, [
            'email_verification',
            'password_reset',
        ], true)) {
            throw new \InvalidArgumentException(
                'Tipe OTP tidak valid.'
            );
        }

        return DB::transaction(function () use ($user, $type, $otp) {
            $verification = EmailVerification::query()
                ->where('user_id', $user->id)
                ->where('type', $type)
                ->lockForUpdate()
                ->first();

            if (!$verification) {
                return false;
            }

            if ($verification->expires_at->isPast()) {
                $verification->delete();

                return false;
            }

            if ($verification->attempts >= 5) {
                $verification->delete();

                return false;
            }

            $verification->attempts++;
            $verification->save();

            return Hash::check($otp, $verification->otp_hash);
        });
    }

    public function deleteOtp(
        User $user,
        string $type
    ): void {
        EmailVerification::query()
            ->where('user_id', $user->id)
            ->where('type', $type)
            ->delete();
    }
}
