<?php

use App\Models\Auth\Term;
use App\Models\Core\User;
use App\Services\Auth\AuthService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('login sukses dengan email dan password valid', function () {
    $user = User::factory()->create([
        'email'             => 'test@pointkita.test',
        'password'          => Hash::make('secret123'),
        'email_verified_at' => now(),
        'is_active'         => true,
    ]);

    $result = app(AuthService::class)->login([
        'email'    => 'TEST@pointkita.test',   // uppercase + spasi
        'password' => 'secret123',
    ]);

    expect($result['success'])->toBeTrue();
    expect($result['user']->id)->toBe($user->id);
    $this->assertAuthenticatedAs($user);
});

it('login gagal kalau password salah', function () {
    User::factory()->create([
        'email'    => 'test@pointkita.test',
        'password' => Hash::make('secret123'),
    ]);

    $result = app(AuthService::class)->login([
        'email'    => 'test@pointkita.test',
        'password' => 'salah',
    ]);

    expect($result['success'])->toBeFalse();
    expect($result['reason'])->toBe('invalid_credentials');
});

it('login gagal kalau email belum diverifikasi', function () {
    User::factory()->create([
        'email'             => 'test@pointkita.test',
        'password'          => Hash::make('secret123'),
        'email_verified_at' => null,
        'is_active'         => true,
    ]);

    $result = app(AuthService::class)->login([
        'email'    => 'test@pointkita.test',
        'password' => 'secret123',
    ]);

    expect($result['success'])->toBeFalse();
    expect($result['reason'])->toBe('email_not_verified');
});

it('login gagal kalau akun tidak aktif', function () {
    User::factory()->create([
        'email'             => 'test@pointkita.test',
        'password'          => Hash::make('secret123'),
        'email_verified_at' => now(),
        'is_active'         => false,
    ]);

    $result = app(AuthService::class)->login([
        'email'    => 'test@pointkita.test',
        'password' => 'secret123',
    ]);

    expect($result['success'])->toBeFalse();
    expect($result['reason'])->toBe('account_inactive');
});

it('register membuat user nonaktif dan mencatat term', function () {
    Term::factory()->terms()->create();
    Term::factory()->privacyPolicy()->create();

    $user = app(AuthService::class)->register([
        'name'     => 'Budi',
        'email'    => 'BUDI@pointkita.test',
        'password' => 'secret123',
    ]);

    expect($user->email)->toBe('budi@pointkita.test');
    expect($user->is_active)->toBeFalse();
    expect($user->is_superadmin)->toBeFalse();
    expect($user->userTerms()->count())->toBe(2);
});

it('emailExists case-insensitive', function () {
    User::factory()->create(['email' => 'budi@pointkita.test']);

    expect(app(AuthService::class)->emailExists('BUDI@pointkita.test'))->toBeTrue();
    expect(app(AuthService::class)->emailExists('lain@pointkita.test'))->toBeFalse();
});
