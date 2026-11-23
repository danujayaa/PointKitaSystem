<?php

use App\Models\Core\BusinessType;
use App\Models\Core\Store;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Services\Inventory\InventoryCategoryService;
use Illuminate\Validation\ValidationException;

it('typesForBusinessType mengembalikan tipe sesuai slug', function () {
    $service = app(InventoryCategoryService::class);

    expect(array_keys($service->typesForBusinessType('restoran')))
        ->toContain('raw_material', 'packaging', 'consumable');
    expect(array_keys($service->typesForBusinessType('retail')))
        ->toContain('finished_goods', 'packaging', 'consumable');
});

it('create menolak tipe yang tidak sesuai business type', function () {
    $store = Store::factory()->create();
    $store->businessType()->associate(BusinessType::factory()->create(['slug' => 'retail']))->save();

    expect(fn () => app(InventoryCategoryService::class)->create($store->fresh(), [
        'name' => 'Bahan',
        'type' => 'raw_material',   // ← tidak valid untuk retail
    ]))->toThrow(ValidationException::class);
});

it('update menolak circular parent', function () {
    $store = Store::factory()->create();
    $a = InventoryCategory::factory()->create(['store_id' => $store->id, 'type' => 'raw_material']);
    $b = InventoryCategory::factory()->create(['store_id' => $store->id, 'parent_id' => $a->id, 'type' => 'raw_material']);

    expect(fn () => app(InventoryCategoryService::class)->update($a, ['parent_id' => $b->id]))
        ->toThrow(ValidationException::class);
});

it('delete menolak kalau masih punya item aktif', function () {
    $store = Store::factory()->create();
    $category = InventoryCategory::factory()->create(['store_id' => $store->id]);
    InventoryItem::factory()->create([
        'store_id'    => $store->id,
        'category_id' => $category->id,
        'is_active'   => true,
    ]);

    expect(fn () => app(InventoryCategoryService::class)->delete($category))
        ->toThrow(ValidationException::class);
});

it('delete menonaktifkan kategori tanpa item', function () {
    $store = Store::factory()->create();
    $category = InventoryCategory::factory()->create(['store_id' => $store->id, 'is_active' => true]);

    app(InventoryCategoryService::class)->delete($category);

    expect($category->fresh()->is_active)->toBeFalse();
});
