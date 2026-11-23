<?php

use App\Models\Core\Store;
use App\Models\Transaction\Customer;
use App\Services\Transaction\CustomerService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

it('storeMember menormalkan phone', function () {
    $store = Store::factory()->create();

    $customer = app(CustomerService::class)->storeMember($store, [
        'name'  => 'Budi',
        'phone' => '0812-3456-7890',
    ]);

    expect($customer->phone)->toBe('081234567890');
    expect($customer->points)->toBe(0);
});

it('storeMember menolak phone duplikat di toko yang sama', function () {
    $store = Store::factory()->create();
    Customer::factory()->create(['store_id' => $store->id, 'phone' => '081234567890', 'is_active' => true]);

    expect(fn () => app(CustomerService::class)->storeMember($store, [
        'name'  => 'Ani',
        'phone' => '081234567890',
    ]))->toThrow(ValidationException::class);
});

it('searchMember return null kalau tidak ditemukan', function () {
    $store = Store::factory()->create();

    expect(app(CustomerService::class)->searchMember($store, '0812'))->toBeNull();
});

it('update menolak phone duplikat', function () {
    $store = Store::factory()->create();
    $a = Customer::factory()->create(['store_id' => $store->id, 'phone' => '0811', 'is_active' => true]);
    Customer::factory()->create(['store_id' => $store->id, 'phone' => '0822', 'is_active' => true]);

    expect(fn () => app(CustomerService::class)->update($a, ['phone' => '0822']))
        ->toThrow(ValidationException::class);
});

it('update mengembalikan updated=false kalau tidak ada perubahan', function () {
    $customer = Customer::factory()->create(['name' => 'Budi']);

    $result = app(CustomerService::class)->update($customer, ['name' => 'Budi']);

    expect($result['updated'])->toBeFalse();
});

it('update menormalkan phone', function () {
    $customer = Customer::factory()->create(['phone' => '0811']);

    app(CustomerService::class)->update($customer, ['phone' => '0812-3456']);

    expect($customer->fresh()->phone)->toBe('08123456');
});

it('update menolak phone kosong setelah normalisasi', function () {
    $customer = Customer::factory()->create(['phone' => '0811']);

    expect(fn () => app(CustomerService::class)->update($customer, ['phone' => 'abc']))
        ->toThrow(ValidationException::class);
});

it('adjustPoints increment saldo dan catat ledger', function () {
    $customer = Customer::factory()->create(['points' => 10]);

    $ledger = app(CustomerService::class)->adjustPoints($customer, 5, 'earn', null, 'Poin transaksi');

    expect($customer->fresh()->points)->toBe(15);
    expect($ledger->type)->toBe('earn');
    expect($ledger->points)->toBe(5);
});

it('adjustPoints menolak tipe tidak valid', function () {
    $customer = Customer::factory()->create();

    expect(fn () => app(CustomerService::class)->adjustPoints($customer, 5, 'invalid'))
        ->toThrow(ValidationException::class);
});

it('index menghitung statistik customer', function () {
    $store = Store::factory()->create();
    Customer::factory()->count(3)->create(['store_id' => $store->id, 'is_active' => true]);
    Customer::factory()->create(['store_id' => $store->id, 'is_active' => false]);

    $result = app(CustomerService::class)->index($store, new Request());

    expect($result['totalCustomer'])->toBe(4);
    expect($result['activeCustomer'])->toBe(3);
    expect($result['activeCustomerPercentage'])->toBe(75);
});

it('index memfilter by search name/phone', function () {
    $store = Store::factory()->create();
    Customer::factory()->create(['store_id' => $store->id, 'name' => 'Budi', 'phone' => '0811']);
    Customer::factory()->create(['store_id' => $store->id, 'name' => 'Ani',  'phone' => '0822']);

    $result = app(CustomerService::class)->index($store, new Request(['q' => 'budi']));

    expect($result['customers']->total())->toBe(1);
});
