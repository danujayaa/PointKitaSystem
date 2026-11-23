<?php

use App\Models\Core\Store;
use App\Models\Core\User;
use App\Models\Inventory\InventoryItem;
use App\Models\Retail\GoodsReceipt;
use App\Models\Retail\PurchaseOrder;
use App\Models\Retail\Supplier;
use App\Services\Retail\PurchaseOrderService;
use Illuminate\Validation\ValidationException;

function makePoContext(): array
{
    $store    = Store::factory()->create();
    $user     = User::factory()->create();
    $supplier = Supplier::factory()->create(['store_id' => $store->id, 'is_active' => true]);
    $item     = InventoryItem::factory()->create(['store_id' => $store->id, 'cost_price' => 10000]);

    return [$store, $user, $supplier, $item];
}

it('store membuat PO dengan nomor dan total yang benar', function () {
    [$store, $user, $supplier, $item] = makePoContext();

    $po = app(PurchaseOrderService::class)->store([
        'supplier_id' => $supplier->id,
        'order_date'  => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'ordered_quantity' => 5, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id);

    expect($po->po_number)->toStartWith('PO-');
    expect($po->status)->toBe('draft');
    expect((float) $po->subtotal)->toBe(50000.0);
    expect((float) $po->total_amount)->toBe(50000.0);
    expect($po->items)->toHaveCount(1);
});

it('store menghitung tax_amount dan total_amount', function () {
    [$store, $user, $supplier, $item] = makePoContext();

    $po = app(PurchaseOrderService::class)->store([
        'supplier_id' => $supplier->id,
        'order_date'  => now()->toDateString(),
        'tax_amount'  => 5000,
        'items'       => [
            ['inventory_item_id' => $item->id, 'ordered_quantity' => 2, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id);

    expect((float) $po->subtotal)->toBe(20000.0);
    expect((float) $po->tax_amount)->toBe(5000.0);
    expect((float) $po->total_amount)->toBe(25000.0);
});

it('store menolak supplier yang bukan milik toko', function () {
    [$store, $user] = makePoContext();
    $otherSupplier = Supplier::factory()->create(['store_id' => Store::factory()->create()->id]);
    $item = InventoryItem::factory()->create(['store_id' => $store->id]);

    expect(fn () => app(PurchaseOrderService::class)->store([
        'supplier_id' => $otherSupplier->id,
        'order_date'  => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'ordered_quantity' => 1, 'unit_cost' => 10000],
        ],
    ], $store->id, $user->id))->toThrow(\Illuminate\Database\Eloquent\ModelNotFoundException::class);
});

it('markOrdered mengubah status draft → ordered', function () {
    $po = PurchaseOrder::factory()->create(['status' => 'draft']);

    $updated = app(PurchaseOrderService::class)->markOrdered($po);

    expect($updated->status)->toBe('ordered');
});

it('markOrdered menolak kalau bukan draft', function () {
    $po = PurchaseOrder::factory()->create(['status' => 'ordered']);

    expect(fn () => app(PurchaseOrderService::class)->markOrdered($po))
        ->toThrow(ValidationException::class);
});

it('cancel mengubah status ke cancelled', function () {
    $po = PurchaseOrder::factory()->create(['status' => 'ordered']);

    $updated = app(PurchaseOrderService::class)->cancel($po);

    expect($updated->status)->toBe('cancelled');
});

it('cancel menolak kalau sudah received atau cancelled', function () {
    $received  = PurchaseOrder::factory()->create(['status' => 'received']);
    $cancelled = PurchaseOrder::factory()->create(['status' => 'cancelled']);

    expect(fn () => app(PurchaseOrderService::class)->cancel($received))
        ->toThrow(ValidationException::class);
    expect(fn () => app(PurchaseOrderService::class)->cancel($cancelled))
        ->toThrow(ValidationException::class);
});

it('cancel menolak kalau sudah ada goods receipt', function () {
    $po = PurchaseOrder::factory()->create(['status' => 'ordered']);
    GoodsReceipt::factory()->create(['purchase_order_id' => $po->id]);

    expect(fn () => app(PurchaseOrderService::class)->cancel($po))
        ->toThrow(ValidationException::class);
});
