<?php

use App\Models\Core\Page;
use App\Models\Core\Permission;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use App\Services\Store\EmployeeService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

it('store membuat user + store member dengan pin hashed', function () {
    $store = Store::factory()->create();

    $result = app(EmployeeService::class)->store($store->id, [
        'name'          => 'Ani',
        'phone'         => '081234567890',
        'role'          => 'cashier',
        'pin'           => '123456',
        'can_login_pos' => true,
    ]);

    expect($result['created'])->toBeTrue();
    expect($result['user']->name)->toBe('Ani');
    expect($result['member']->role)->toBe('cashier');
    expect(Hash::check('123456', $result['member']->pin))->toBeTrue();
    expect($result['member']->pin)->not->toBe('123456');   // harus hashed
});

it('store menolak PIN duplikat di toko yang sama', function () {
    $store = Store::factory()->create();

    app(EmployeeService::class)->store($store->id, [
        'name' => 'Ani',
        'pin'  => '123456',
    ]);

    expect(fn () => app(EmployeeService::class)->store($store->id, [
        'name' => 'Budi',
        'pin'  => '123456',
    ]))->toThrow(ValidationException::class);
});

it('store mengizinkan PIN sama di toko berbeda', function () {
    $storeA = Store::factory()->create();
    $storeB = Store::factory()->create();

    app(EmployeeService::class)->store($storeA->id, [
        'name' => 'Ani',
        'pin'  => '123456',
    ]);

    $result = app(EmployeeService::class)->store($storeB->id, [
        'name' => 'Budi',
        'pin'  => '123456',
    ]);

    expect($result['created'])->toBeTrue();
});

it('update tanpa mengubah PIN tidak memicu validasi duplikat', function () {
    $store = Store::factory()->create();

    $result = app(EmployeeService::class)->store($store->id, [
        'name' => 'Ani',
        'pin'  => '123456',
    ]);

    $member = $result['member'];

    // Update nama saja — PIN tidak diubah
    $updated = app(EmployeeService::class)->update($member, [
        'name' => 'Ani Baru',
    ]);

    expect($updated['updated'])->toBeTrue();
    expect($member->fresh()->user->name)->toBe('Ani Baru');
    expect(Hash::check('123456', $member->fresh()->pin))->toBeTrue();
});

it('update PIN baru divalidasi duplikat terhadap pegawai lain', function () {
    $store = Store::factory()->create();

    $ani = app(EmployeeService::class)->store($store->id, [
        'name' => 'Ani', 'pin' => '123456',
    ])['member'];

    app(EmployeeService::class)->store($store->id, [
        'name' => 'Budi', 'pin' => '654321',
    ]);

    expect(fn () => app(EmployeeService::class)->update($ani, [
        'pin' => '654321',   // ← sama dengan Budi
    ]))->toThrow(ValidationException::class);
});

it('update role hanya kalau canChangeRole=true', function () {
    $store = Store::factory()->create();
    $member = app(EmployeeService::class)->store($store->id, [
        'name' => 'Ani', 'role' => 'cashier',
    ])['member'];

    // Tanpa izin ubah role
    app(EmployeeService::class)->update($member, ['role' => 'manager'], false);
    expect($member->fresh()->role)->toBe('cashier');

    // Dengan izin ubah role
    app(EmployeeService::class)->update($member, ['role' => 'manager'], true);
    expect($member->fresh()->role)->toBe('manager');
});

it('deactivate menonaktifkan member', function () {
    $store = Store::factory()->create();
    $member = app(EmployeeService::class)->store($store->id, [
        'name' => 'Ani',
    ])['member'];

    app(EmployeeService::class)->deactivate($member);

    expect($member->fresh()->is_active)->toBeFalse();
});

it('activate mengaktifkan kembali member', function () {
    $store = Store::factory()->create();
    $member = app(EmployeeService::class)->store($store->id, [
        'name' => 'Ani',
    ])['member'];
    $member->update(['is_active' => false]);

    app(EmployeeService::class)->activate($member);

    expect($member->fresh()->is_active)->toBeTrue();
});

it('store menyinkronkan pages dan permissions', function () {
    $store = Store::factory()->create();
    $page  = Page::factory()->create(['panel' => 'user', 'is_active' => true]);
    $perm  = Permission::factory()->create(['is_active' => true]);

    $perm->pages()->sync([$page->id]);

    $member = app(EmployeeService::class)->store($store->id, [
        'name'        => 'Ani',
        'page_ids'    => [$page->id],
        'permissions' => [$perm->action_name],
    ])['member'];

    expect($member->pages()->pluck('pages.id')->all())->toContain($page->id);
    expect($member->permissions()->pluck('action_name')->all())->toContain($perm->action_name);
});
