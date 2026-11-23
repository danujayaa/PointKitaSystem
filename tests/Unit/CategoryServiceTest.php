<?php

use App\Models\Core\Store;
use App\Models\Product\Category;
use App\Services\Product\CategoryService;

it('create membuat kategori aktif di store', function () {
    $store = Store::factory()->create();

    $category = app(CategoryService::class)->create($store, ['name' => 'Makanan']);

    expect($category->name)->toBe('Makanan');
    expect($category->is_active)->toBeTrue();
    expect($category->store_id)->toBe($store->id);
});

it('update mengembalikan updated=true kalau ada perubahan', function () {
    $category = Category::factory()->create(['name' => 'Lama']);

    $result = app(CategoryService::class)->update($category, ['name' => 'Baru']);

    expect($result['updated'])->toBeTrue();
    expect($category->fresh()->name)->toBe('Baru');
});

it('update mengembalikan updated=false kalau tidak ada perubahan', function () {
    $category = Category::factory()->create(['name' => 'Sama']);

    $result = app(CategoryService::class)->update($category, ['name' => 'Sama']);

    expect($result['updated'])->toBeFalse();
});

it('delete menonaktifkan kategori', function () {
    $category = Category::factory()->create(['is_active' => true]);

    app(CategoryService::class)->delete($category);

    expect($category->fresh()->is_active)->toBeFalse();
});
