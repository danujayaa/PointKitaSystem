<?php

use App\Models\Core\Store;
use App\Models\Core\User;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Models\Retail\Supplier;
use App\Services\Retail\GoodsReceiptService;
use App\Services\Retail\PurchaseOrderService;
use Illuminate\Validation\ValidationException;

function makeGrContext(): array
{
    $store    = Store::factory()->create();
    $user     = User::factory()->create();
    $supplier = Supplier::factory()->create(['store_id' => $store->id, 'is_active' => true]);
    $item     = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 0]);

    return [$store, $user, $supplier, $item];
}

it('store membuat GR dan menambah stok via InventoryService', function () {
    [$store, $user, $supplier, $item] = makeGrContext();

    $gr = app(GoodsReceiptService::class)->store([
        'supplier_id'    => $supplier->id,
        'receipt_number' => 'GR-001',
        'received_date'  => now()->toDateString(),
        'items'          => [
            ['inventory_item_id' => $item->id, 'quantity' => 10, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id);

    expect($gr->receipt_number)->toBe('GR-001');
    expect($gr->items)->toHaveCount(1);
    expect((float) $item->fresh()->stock)->toBe(10.0);

    $mutation = StockMutation::where('inventory_item_id', $item->id)->first();
    expect($mutation->reason_code)->toBe('goods_receipt');
    expect((float) $mutation->quantity)->toBe(10.0);
});

it('store menghitung ulang received_quantity di PO', function () {
    [$store, $user, $supplier, $item] = makeGrContext();

    $po = app(PurchaseOrderService::class)->store([
        'supplier_id' => $supplier->id,
        'order_date'  => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'ordered_quantity' => 10, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id);

    app(GoodsReceiptService::class)->store([
        'supplier_id'       => $supplier->id,
        'purchase_order_id' => $po->id,
        'receipt_number'    => 'GR-001',
        'received_date'     => now()->toDateString(),
        'items'             => [
            ['inventory_item_id' => $item->id, 'quantity' => 6, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id);

    $po->refresh()->load('items');
    expect((float) $po->items->first()->received_quantity)->toBe(6.0);
    expect($po->status)->toBe('partial');   // 6 dari 10

    // GR kedua melengkapi
    app(GoodsReceiptService::class)->store([
        'supplier_id'       => $supplier->id,
        'purchase_order_id' => $po->id,
        'receipt_number'    => 'GR-002',
        'received_date'     => now()->toDateString(),
        'items'             => [
            ['inventory_item_id' => $item->id, 'quantity' => 4, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id);

    $po->refresh()->load('items');
    expect((float) $po->items->first()->received_quantity)->toBe(10.0);
    expect($po->status)->toBe('received');
});

it('store menolak supplier yang tidak sesuai dengan PO', function () {
    [$store, $user, $supplierA, $item] = makeGrContext();
    $supplierB = Supplier::factory()->create(['store_id' => $store->id]);

    $po = app(PurchaseOrderService::class)->store([
        'supplier_id' => $supplierA->id,
        'order_date'  => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'ordered_quantity' => 10, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id);

    expect(fn () => app(GoodsReceiptService::class)->store([
        'supplier_id'       => $supplierB->id,   // ← beda
        'purchase_order_id' => $po->id,
        'receipt_number'    => 'GR-001',
        'received_date'     => now()->toDateString(),
        'items'             => [
            ['inventory_item_id' => $item->id, 'quantity' => 5, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id))->toThrow(ValidationException::class);
});

it('store memperbarui cost_price inventory ke unit_cost terakhir', function () {
    [$store, $user, $supplier, $item] = makeGrContext();

    app(GoodsReceiptService::class)->store([
        'supplier_id'    => $supplier->id,
        'receipt_number' => 'GR-001',
        'received_date'  => now()->toDateString(),
        'items'          => [
            ['inventory_item_id' => $item->id, 'quantity' => 5, 'unit_cost' => 25000],
        ],
    ], $store->id, $user->id);

    expect((float) $item->fresh()->cost_price)->toBe(25000.0);
});
