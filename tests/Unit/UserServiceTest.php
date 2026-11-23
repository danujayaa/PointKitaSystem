<?php

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use App\Services\Superadmin\UserService;
use Illuminate\Http\Request;

it('index hanya mengembalikan user non-superadmin', function () {
    User::factory()->create(['is_superadmin' => false, 'name' => 'Budi']);
    User::factory()->create(['is_superadmin' => true,  'name' => 'Super']);

    $result = app(UserService::class)->index(new Request());

    expect($result['totalUsers'])->toBe(1);
    expect($result['users']->first()->name)->toBe('Budi');
});

it('index memfilter by search name/email/phone', function () {
    User::factory()->create(['name' => 'Budi', 'email' => 'budi@x.test', 'phone' => '0811']);
    User::factory()->create(['name' => 'Ani',  'email' => 'ani@x.test',  'phone' => '0822']);

    $result = app(UserService::class)->index(new Request(['q' => '0811']));

    expect($result['totalUsers'])->toBe(1);
});

it('index menghitung owner & cashier dari store_members', function () {
    $owner  = User::factory()->create(['is_superadmin' => false]);
    $cashier = User::factory()->create(['is_superadmin' => false]);

    StoreMember::factory()->create(['user_id' => $owner->id,  'role' => 'owner',  'is_active' => true]);
    StoreMember::factory()->create(['user_id' => $cashier->id, 'role' => 'cashier', 'is_active' => true]);

    $result = app(UserService::class)->index(new Request());

    expect($result['totalOwners'])->toBe(1);
    expect($result['totalCashiers'])->toBe(1);
});

it('searchStores return kosong kalau query < 2 karakter', function () {
    Store::factory()->count(5)->create();

    expect(app(UserService::class)->searchStores('a'))->toHaveCount(0);
    expect(app(UserService::class)->searchStores(''))->toHaveCount(0);
});

it('searchStores return toko yang cocok', function () {
    Store::factory()->create(['name' => 'Resto Point Kita']);

    $result = app(UserService::class)->searchStores('resto');

    expect($result)->toHaveCount(1);
    expect($result->first()['name'])->toBe('Resto Point Kita');
});

it('deactivate & activate mengubah is_active', function () {
    $user = User::factory()->create(['is_active' => true]);
    $service = app(UserService::class);

    $service->deactivate($user);
    expect($user->fresh()->is_active)->toBeFalse();

    $service->activate($user);
    expect($user->fresh()->is_active)->toBeTrue();
});
