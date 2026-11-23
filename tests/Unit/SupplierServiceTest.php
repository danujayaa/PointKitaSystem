<?php

use App\Models\Core\Store;
use App\Models\Inventory\InventoryItem;
use App\Models\Retail\Supplier;
use App\Services\Retail\SupplierService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

it('create menyimpan supplier aktif', function () {
    $store = Store::factory()->create();

    $supplier = app(SupplierService::class)->create($store, [
        'name'           => 'Supplier A',
        'contact_person' => 'Budi',
        'phone'          => '081234567890',
        'email'          => 'SUPPLIER@example.com',
    ]);

    expect($supplier->name)->toBe('Supplier A');
    expect($supplier->email)->toBe('supplier@example.com');   // lowercase
    expect($supplier->is_active)->toBeTrue();
});

it('create menolak nama duplikat case-insensitive di toko yang sama', function () {
    $store = Store::factory()->create();
    Supplier::factory()->create(['store_id' => $store->id, 'name' => 'Supplier A']);

    expect(fn () => app(SupplierService::class)->create($store, [
        'name' => 'supplier a',   // ← beda case
    ]))->toThrow(ValidationException::class);
});

it('update menormalkan email & nullable string', function () {
    $supplier = Supplier::factory()->create([
        'contact_person' => 'Budi',
        'email'          => 'budi@x.test',
    ]);

    app(SupplierService::class)->update($supplier->store, $supplier, [
        'contact_person' => '   ',
        'email'          => 'BUDI@Y.TEST',
    ]);

    expect($supplier->fresh()->contact_person)->toBeNull();
    expect($supplier->fresh()->email)->toBe('budi@y.test');
});

it('update mengembalikan updated=false kalau tidak ada perubahan', function () {
    $supplier = Supplier::factory()->create(['name' => 'Supplier A']);

    $result = app(SupplierService::class)->update($supplier->store, $supplier, [
        'name' => 'Supplier A',
    ]);

    expect($result['updated'])->toBeFalse();
});

it('delete menolak kalau supplier masih dipakai item aktif', function () {
    $store = Store::factory()->create();
    $supplier = Supplier::factory()->create(['store_id' => $store->id]);
    InventoryItem::factory()->create([
        'store_id'    => $store->id,
        'supplier_id' => $supplier->id,
        'is_active'   => true,
    ]);

    expect(fn () => app(SupplierService::class)->delete($store, $supplier))
        ->toThrow(ValidationException::class);
});

it('delete menonaktifkan supplier tanpa item', function () {
    $store = Store::factory()->create();
    $supplier = Supplier::factory()->create(['store_id' => $store->id, 'is_active' => true]);

    app(SupplierService::class)->delete($store, $supplier);

    expect($supplier->fresh()->is_active)->toBeFalse();
});

it('paginate memfilter by search name/phone/email', function () {
    $store = Store::factory()->create();
    Supplier::factory()->create(['store_id' => $store->id, 'name' => 'Supplier A', 'phone' => '0811']);
    Supplier::factory()->create(['store_id' => $store->id, 'name' => 'Supplier B', 'phone' => '0822']);

    $result = app(SupplierService::class)->paginate($store, new Request(['q' => '0811']));

    expect($result->total())->toBe(1);
});
