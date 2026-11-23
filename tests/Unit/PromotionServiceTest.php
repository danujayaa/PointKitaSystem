<?php

use App\Models\Core\Store;
use App\Models\Marketing\Promotion;
use App\Services\Marketing\PromotionService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

it('create menyimpan promo dengan kode uppercase', function () {
    $store = Store::factory()->create();

    $promo = app(PromotionService::class)->create($store, [
        'name'  => 'Promo Kemerdekaan',
        'code'  => 'merdeka17',
        'type'  => 'percentage',
        'value' => 17,
    ]);

    expect($promo->code)->toBe('MERDEKA17');
    expect((float) $promo->value)->toBe(17.0);
    expect($promo->is_active)->toBeTrue();
});

it('create menolak kode duplikat di toko yang sama', function () {
    $store = Store::factory()->create();
    Promotion::factory()->create([
        'store_id' => $store->id,
        'code'     => 'MERDEKA17',
    ]);

    expect(fn () => app(PromotionService::class)->create($store, [
        'name'  => 'Promo Lain',
        'code'  => 'MERDEKA17',
        'type'  => 'percentage',
        'value' => 10,
    ]))->toThrow(ValidationException::class);
});

it('create mengizinkan kode sama di toko berbeda', function () {
    $storeA = Store::factory()->create();
    $storeB = Store::factory()->create();

    Promotion::factory()->create(['store_id' => $storeA->id, 'code' => 'MERDEKA17']);

    $promo = app(PromotionService::class)->create($storeB, [
        'name'  => 'Promo',
        'code'  => 'MERDEKA17',
        'type'  => 'percentage',
        'value' => 10,
    ]);

    expect($promo->code)->toBe('MERDEKA17');
});

it('calculateDiscount percentage dengan max_discount', function () {
    $promo = Promotion::factory()->make([
        'type'         => 'percentage',
        'value'        => 10,
        'min_purchase' => 0,
        'max_discount' => 5000,
    ]);

    // 100.000 × 10% = 10.000, tapi max 5.000
    expect($promo->calculateDiscount(100000))->toBe(5000.0);
});

it('calculateDiscount fixed_amount tidak melebihi subtotal', function () {
    $promo = Promotion::factory()->make([
        'type'  => 'fixed_amount',
        'value' => 50000,
    ]);

    // Subtotal 30.000, diskon 50.000 → tidak boleh melebihi subtotal
    expect($promo->calculateDiscount(30000))->toBe(30000.0);
});

it('calculateDiscount return 0 kalau subtotal < min_purchase', function () {
    $promo = Promotion::factory()->make([
        'type'         => 'percentage',
        'value'        => 10,
        'min_purchase' => 50000,
    ]);

    expect($promo->calculateDiscount(30000))->toBe(0.0);
});

it('isCurrentlyActive mempertimbangkan periode', function () {
    $future = Promotion::factory()->make([
        'is_active'  => true,
        'start_date' => now()->addDay(),
    ]);
    expect($future->isCurrentlyActive())->toBeFalse();

    $expired = Promotion::factory()->make([
        'is_active' => true,
        'end_date'  => now()->subDay(),
    ]);
    expect($expired->isCurrentlyActive())->toBeFalse();

    $active = Promotion::factory()->make([
        'is_active'  => true,
        'start_date' => now()->subDay(),
        'end_date'   => now()->addDay(),
    ]);
    expect($active->isCurrentlyActive())->toBeTrue();
});

it('isCurrentlyActive mempertimbangkan usage_limit', function () {
    $promo = Promotion::factory()->make([
        'is_active'   => true,
        'usage_limit' => 5,
        'usage_count' => 5,
    ]);

    expect($promo->isCurrentlyActive())->toBeFalse();
});

it('update promo mengubah field', function () {
    $promo = Promotion::factory()->create(['name' => 'Lama', 'value' => 10]);

    $updated = app(PromotionService::class)->update($promo, [
        'name'  => 'Baru',
        'type'  => 'percentage',
        'value' => 20,
    ]);

    expect($updated->name)->toBe('Baru');
    expect((float) $updated->value)->toBe(20.0);
});

it('delete menonaktifkan promo', function () {
    $promo = Promotion::factory()->create(['is_active' => true]);

    app(PromotionService::class)->delete($promo);

    expect($promo->fresh()->is_active)->toBeFalse();
});

it('paginate memfilter by type dan is_active', function () {
    $store = Store::factory()->create();
    Promotion::factory()->create(['store_id' => $store->id, 'type' => 'percentage', 'is_active' => true]);
    Promotion::factory()->create(['store_id' => $store->id, 'type' => 'fixed_amount', 'is_active' => true]);
    Promotion::factory()->create(['store_id' => $store->id, 'type' => 'percentage', 'is_active' => false]);

    $result = app(PromotionService::class)->paginate($store, new Request([
        'type'      => 'percentage',
        'is_active' => 1,
    ]));

    expect($result->total())->toBe(1);
});
