<?php

use App\Models\Core\Store;
use App\Models\Product\Product;
use App\Services\Product\ProductStatisticService;

it('summary menghitung total, aktif, barang, jasa', function () {
    $store = Store::factory()->create();

    Product::factory()->count(2)->create([
        'store_id'     => $store->id,
        'product_kind' => 'retail',
        'is_active'    => true,
    ]);
    Product::factory()->create([
        'store_id'     => $store->id,
        'product_kind' => 'menu',
        'is_active'    => true,
    ]);
    Product::factory()->create([
        'store_id'     => $store->id,
        'product_kind' => 'service',
        'is_active'    => true,
    ]);
    Product::factory()->create([
        'store_id'     => $store->id,
        'product_kind' => 'retail',
        'is_active'    => false,   // ← nonaktif
    ]);

    $summary = app(ProductStatisticService::class)->summary($store);

    expect($summary['totalProduct'])->toBe(5);
    expect($summary['activeProduct'])->toBe(4);
    expect($summary['totalBarang'])->toBe(3);   // retail + menu
    expect($summary['totalJasa'])->toBe(1);
});
