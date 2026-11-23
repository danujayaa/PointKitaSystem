<?php

use App\Models\Inventory\InventoryItem;
use App\Models\Product\Product;
use App\Services\Product\ProductStockService;

it('calculate return 0 untuk service', function () {
    $product = Product::factory()->make(['product_kind' => 'service', 'track_stock' => true]);

    expect(app(ProductStockService::class)->calculate($product))->toBe(0.0);
});

it('calculate return 0 kalau track_stock false', function () {
    $product = Product::factory()->make(['product_kind' => 'menu', 'track_stock' => false]);

    expect(app(ProductStockService::class)->calculate($product))->toBe(0.0);
});

it('calculate retail mengambil stok dari inventory item', function () {
    $product = Product::factory()->create(['product_kind' => 'retail', 'track_stock' => true]);
    InventoryItem::factory()->create([
        'product_id' => $product->id,
        'store_id'   => $product->store_id,
        'stock'      => 25,
    ]);

    expect(app(ProductStockService::class)->calculate($product->fresh()))->toBe(25.0);
});

it('calculate menu menghitung dari BOM — min dari semua bahan', function () {
    $product = Product::factory()->create(['product_kind' => 'menu', 'track_stock' => true]);

    $beras = InventoryItem::factory()->create(['store_id' => $product->store_id, 'stock' => 1000]);
    $ayam  = InventoryItem::factory()->create(['store_id' => $product->store_id, 'stock' => 500]);

    // 1 porsi butuh 200g beras + 100g ayam
    $product->bomItems()->attach($beras->id, ['quantity' => 200, 'yield_quantity' => 1, 'waste_percentage' => 0]);
    $product->bomItems()->attach($ayam->id,  ['quantity' => 100, 'yield_quantity' => 1, 'waste_percentage' => 0]);

    // Beras: 1000/200 = 5 porsi. Ayam: 500/100 = 5 porsi. Min = 5.
    expect(app(ProductStockService::class)->calculate($product->fresh()))->toBe(5.0);
});

it('calculate menu memperhitungkan waste_percentage', function () {
    $product = Product::factory()->create(['product_kind' => 'menu', 'track_stock' => true]);
    $beras = InventoryItem::factory()->create(['store_id' => $product->store_id, 'stock' => 1000]);

    // 200g + waste 10% = 220g efektif → 1000/220 = 4.54 → floor 4
    $product->bomItems()->attach($beras->id, [
        'quantity' => 200, 'yield_quantity' => 1, 'waste_percentage' => 10,
    ]);

    expect(app(ProductStockService::class)->calculate($product->fresh()))->toBe(4.0);
});

it('calculate menu return 0 kalau BOM kosong', function () {
    $product = Product::factory()->create(['product_kind' => 'menu', 'track_stock' => true]);

    expect(app(ProductStockService::class)->calculate($product))->toBe(0.0);
});
