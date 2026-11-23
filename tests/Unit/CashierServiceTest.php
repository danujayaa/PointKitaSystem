<?php

use App\Models\Core\BusinessType;
use App\Models\Core\Store;
use App\Models\Marketing\Promotion;
use App\Models\Product\Category;
use App\Models\Product\Product;
use App\Services\Transaction\CashierService;
use Illuminate\Http\Request;

it('products hanya mengembalikan produk sellable & sesuai business type', function () {
    $store = restoranStore();

    Product::factory()->create([
        'store_id'     => $store->id,
        'product_kind' => 'menu',
        'is_active'    => true,
        'is_sellable'  => true,
    ]);
    Product::factory()->create([
        'store_id'     => $store->id,
        'product_kind' => 'menu',
        'is_active'    => true,
        'is_sellable'  => false,   // ← tidak sellable
    ]);

    $result = app(CashierService::class)->products($store->fresh(), new Request());

    expect($result)->toHaveCount(1);
});

it('products memfilter by search name/sku/barcode', function () {
    $store = restoranStore();

    Product::factory()->create([
        'store_id'     => $store->id,
        'product_kind' => 'menu',
        'name'         => 'Nasi Goreng',
        'is_sellable'  => true,
    ]);
    Product::factory()->create([
        'store_id'     => $store->id,
        'product_kind' => 'menu',
        'name'         => 'Es Teh',
        'is_sellable'  => true,
    ]);

    $result = app(CashierService::class)->products($store->fresh(), new Request(['q' => 'goreng']));

    expect($result)->toHaveCount(1);
    expect($result->first()['name'])->toBe('Nasi Goreng');
});

it('categories hanya mengembalikan kategori aktif', function () {
    $store = Store::factory()->create();
    Category::factory()->create(['store_id' => $store->id, 'is_active' => true]);
    Category::factory()->create(['store_id' => $store->id, 'is_active' => false]);

    $result = app(CashierService::class)->categories($store);

    expect($result)->toHaveCount(1);
});

it('promotions hanya mengembalikan promo aktif dalam periode', function () {
    $store = Store::factory()->create();
    Promotion::factory()->create([
        'store_id'   => $store->id,
        'is_active'  => true,
        'start_date' => now()->subDay(),
        'end_date'   => now()->addDay(),
    ]);
    Promotion::factory()->create([
        'store_id'   => $store->id,
        'is_active'  => true,
        'start_date' => now()->addDay(),   // ← belum mulai
    ]);
    Promotion::factory()->create([
        'store_id'   => $store->id,
        'is_active'  => true,
        'usage_limit' => 5,
        'usage_count' => 5,                // ← limit tercapai
    ]);

    $result = app(CashierService::class)->promotions($store);

    expect($result)->toHaveCount(1);
});
