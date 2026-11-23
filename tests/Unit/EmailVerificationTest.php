<?php

use App\Models\Auth\EmailVerification;
use App\Models\Core\User;
use App\Services\Auth\EmailVerificationService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

it('sendOtp membuat record verification dengan expiry 5 menit', function () {
    Mail::fake();

    $user = User::factory()->unverified()->create([
        'email' => 'budi@pointkita.test',
    ]);

    app(EmailVerificationService::class)->sendOtp(
        $user,
        'email_verification'
    );

    $verification = EmailVerification::where('user_id', $user->id)
        ->where('type', 'email_verification')
        ->first();

    expect($verification)->not->toBeNull();
    expect($verification->expires_at->between(
        now()->addMinutes(4),
        now()->addMinutes(5)->addSeconds(5)
    ))->toBeTrue();
    expect($verification->attempts)->toBe(0);

    Mail::assertQueued(\App\Mail\VerifyEmailOtpMail::class);
});

it('sendOtp menolak tipe tidak valid', function () {
    $user = User::factory()->unverified()->create();

    expect(fn () => app(EmailVerificationService::class)
        ->sendOtp($user, 'invalid')
    )->toThrow(InvalidArgumentException::class);
});

it('verifyEmail sukses dengan OTP benar', function () {
    $user = User::factory()->unverified()->create();

    EmailVerification::create([
        'user_id'    => $user->id,
        'type'       => 'email_verification',
        'otp_hash'   => Hash::make('123456'),
        'expires_at' => now()->addMinutes(5),
        'attempts'   => 0,
    ]);

    $ok = app(EmailVerificationService::class)
        ->verifyEmail($user, '123456');

    expect($ok)->toBeTrue();
    expect($user->fresh()->email_verified_at)->not->toBeNull();
    expect($user->fresh()->is_active)->toBeTrue();

    expect(
        EmailVerification::where('user_id', $user->id)->exists()
    )->toBeFalse();
});

it('verifyEmail gagal kalau OTP salah dan increment attempts', function () {
    $user = User::factory()->unverified()->create();

    EmailVerification::create([
        'user_id'    => $user->id,
        'type'       => 'email_verification',
        'otp_hash'   => Hash::make('123456'),
        'expires_at' => now()->addMinutes(5),
        'attempts'   => 0,
    ]);

    $ok = app(EmailVerificationService::class)
        ->verifyEmail($user, '000000');

    expect($ok)->toBeFalse();

    $verification = EmailVerification::where('user_id', $user->id)
        ->first();

    expect($verification)->not->toBeNull();
    expect($verification->attempts)->toBe(1);
    expect($user->fresh()->email_verified_at)->toBeNull();
});

it('verifyEmail gagal kalau OTP expired', function () {
    $user = User::factory()->unverified()->create();

    EmailVerification::create([
        'user_id'    => $user->id,
        'type'       => 'email_verification',
        'otp_hash'   => Hash::make('123456'),
        'expires_at' => now()->subMinute(),
        'attempts'   => 0,
    ]);

    $ok = app(EmailVerificationService::class)
        ->verifyEmail($user, '123456');

    expect($ok)->toBeFalse();

    expect(
        EmailVerification::where('user_id', $user->id)->exists()
    )->toBeFalse();

    expect($user->fresh()->email_verified_at)->toBeNull();
});

it('verifyEmail gagal setelah 5 attempts', function () {
    $user = User::factory()->unverified()->create();

    EmailVerification::create([
        'user_id'    => $user->id,
        'type'       => 'email_verification',
        'otp_hash'   => Hash::make('123456'),
        'expires_at' => now()->addMinutes(5),
        'attempts'   => 5,
    ]);

    $ok = app(EmailVerificationService::class)
        ->verifyEmail($user, '123456');

    expect($ok)->toBeFalse();

    expect(
        EmailVerification::where('user_id', $user->id)->exists()
    )->toBeFalse();

    expect($user->fresh()->email_verified_at)->toBeNull();
});
