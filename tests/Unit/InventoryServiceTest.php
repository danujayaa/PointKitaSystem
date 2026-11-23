<?php

use App\Models\Core\Store;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Models\Product\Product;
use App\Models\Product\Unit;
use App\Services\Inventory\InventoryService;
use Illuminate\Validation\ValidationException;

it('create inventory dengan stok awal mencatat StockMutation type initial', function () {
    $store = Store::factory()->create();
    $category = InventoryCategory::factory()->create(['store_id' => $store->id]);
    $unit     = Unit::factory()->create(['store_id' => $store->id]);

    $item = app(InventoryService::class)->create([
        'name'        => 'Beras',
        'category_id' => $category->id,
        'unit_id'     => $unit->id,
        'stock'       => 100,
        'cost_price'  => 12000,
    ], $store);

    expect((float) $item->stock)->toBe(100.0);
    expect((float) $item->cost_price)->toBe(12000.0);

    $mutation = StockMutation::where('inventory_item_id', $item->id)->first();
    expect($mutation->type)->toBe('initial');
    expect((float) $mutation->quantity)->toBe(100.0);
});

it('create menolak SKU duplikat di toko yang sama', function () {
    $store = Store::factory()->create();
    $category = InventoryCategory::factory()->create(['store_id' => $store->id]);
    $unit     = Unit::factory()->create(['store_id' => $store->id]);

    InventoryItem::factory()->create(['store_id' => $store->id, 'sku' => 'BRS-001']);

    expect(fn () => app(InventoryService::class)->create([
        'name'        => 'Beras 2',
        'category_id' => $category->id,
        'unit_id'     => $unit->id,
        'sku'         => 'BRS-001',
    ], $store))->toThrow(ValidationException::class);
});

it('update tidak mengubah stok', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create([
        'store_id' => $store->id,
        'stock'    => 50,
    ]);
    $category = InventoryCategory::factory()->create(['store_id' => $store->id]);
    $unit     = Unit::factory()->create(['store_id' => $store->id]);

    app(InventoryService::class)->update($store, $item, [
        'name'        => 'Beras Baru',
        'category_id' => $category->id,
        'unit_id'     => $unit->id,
        'stock'       => 999,   // ← harus diabaikan
    ]);

    expect((float) $item->fresh()->stock)->toBe(50.0);
});

it('changeStock in menambah stok + catat mutation', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 10]);

    $mutation = app(InventoryService::class)->changeStock(
        item: $item,
        type: 'in',
        quantity: 5,
        notes: 'Restock manual',
        reasonCode: 'manual_in',
    );

    expect((float) $item->fresh()->stock)->toBe(15.0);
    expect($mutation->reason_code)->toBe('manual_in');
    expect((float) $mutation->stock_before)->toBe(10.0);
    expect((float) $mutation->stock_after)->toBe(15.0);
});

it('changeStock out menolak kalau stok kurang', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 3]);

    expect(fn () => app(InventoryService::class)->changeStock(
        item: $item,
        type: 'out',
        quantity: 10,
        notes: 'Rusak',
        reasonCode: 'manual_adjustment',
    ))->toThrow(ValidationException::class);
});

it('changeStock adjustment menghitung selisih', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 10]);

    $mutation = app(InventoryService::class)->changeStock(
        item: $item,
        type: 'adjustment',
        stockActual: 7,
        notes: 'Hitung fisik',
        reasonCode: 'manual_adjustment',
    );

    expect((float) $item->fresh()->stock)->toBe(7.0);
    expect((float) $mutation->quantity)->toBe(-3.0);
});

it('changeStock adjustment menolak kalau stok fisik sama', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 10]);

    expect(fn () => app(InventoryService::class)->changeStock(
        item: $item,
        type: 'adjustment',
        stockActual: 10,
        notes: 'Sama',
        reasonCode: 'manual_adjustment',
    ))->toThrow(ValidationException::class);
});

it('changeStock manual wajib notes', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 10]);

    expect(fn () => app(InventoryService::class)->changeStock(
        item: $item,
        type: 'in',
        quantity: 5,
        notes: null,
        reasonCode: 'manual_in',
    ))->toThrow(ValidationException::class);
});

it('delete menonaktifkan item yang tidak dipakai produk aktif', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id, 'is_active' => true]);

    app(InventoryService::class)->delete($item);

    expect($item->fresh()->is_active)->toBeFalse();
});

it('delete menolak kalau item dipakai produk aktif', function () {
    $store = Store::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id]);

    $product = Product::factory()->create(['store_id' => $store->id, 'is_active' => true]);
    $product->bomItems()->attach($item->id, ['quantity' => 100]);

    expect(fn () => app(InventoryService::class)->delete($item))
        ->toThrow(ValidationException::class);
});
