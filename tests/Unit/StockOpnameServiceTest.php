<?php

use App\Models\Core\Store;
use App\Models\Core\User;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Models\Retail\StockOpname;
use App\Services\Inventory\StockOpnameService;
use Illuminate\Validation\ValidationException;

function makeOpnameContext(): array
{
    $store = Store::factory()->create();
    $user  = User::factory()->create();
    $item  = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 100]);

    return [$store, $user, $item];
}

it('store membuat opname draft dengan selisih', function () {
    [$store, $user, $item] = makeOpnameContext();

    $opname = app(StockOpnameService::class)->store([
        'opname_date' => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'physical_stock' => 95],
        ],
    ], $store->id, $user->id);

    expect($opname->status)->toBe('draft');
    expect($opname->opname_number)->toStartWith('OPN-');
    expect($opname->items)->toHaveCount(1);
    expect((float) $opname->items->first()->system_stock)->toBe(100.0);
    expect((float) $opname->items->first()->physical_stock)->toBe(95.0);
    expect((float) $opname->items->first()->difference)->toBe(-5.0);
});

it('approve menyesuaikan stok dan catat mutation', function () {
    [$store, $user, $item] = makeOpnameContext();

    $opname = app(StockOpnameService::class)->store([
        'opname_date' => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'physical_stock' => 95],
        ],
    ], $store->id, $user->id);

    app(StockOpnameService::class)->approve($opname, $user->id);

    expect($opname->fresh()->status)->toBe('completed');
    expect($opname->fresh()->approved_by)->toBe($user->id);
    expect((float) $item->fresh()->stock)->toBe(95.0);

    $mutation = StockMutation::where('inventory_item_id', $item->id)
        ->where('reason_code', 'stock_opname')
        ->first();
    expect($mutation)->not->toBeNull();
    expect((float) $mutation->quantity)->toBe(-5.0);
});

it('approve tidak mengubah item dengan selisih 0', function () {
    [$store, $user, $item] = makeOpnameContext();

    $opname = app(StockOpnameService::class)->store([
        'opname_date' => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'physical_stock' => 100],   // ← sama
        ],
    ], $store->id, $user->id);

    app(StockOpnameService::class)->approve($opname, $user->id);

    expect((float) $item->fresh()->stock)->toBe(100.0);
    expect(StockMutation::where('inventory_item_id', $item->id)
        ->where('reason_code', 'stock_opname')->exists())->toBeFalse();
});

it('approve menolak kalau sudah completed', function () {
    [$store, $user, $item] = makeOpnameContext();

    $opname = StockOpname::factory()->create([
        'store_id' => $store->id,
        'status'   => 'completed',
    ]);

    expect(fn () => app(StockOpnameService::class)->approve($opname, $user->id))
        ->toThrow(ValidationException::class);
});

it('approve menolak kalau sudah cancelled', function () {
    [$store, $user] = makeOpnameContext();

    $opname = StockOpname::factory()->create([
        'store_id' => $store->id,
        'status'   => 'cancelled',
    ]);

    expect(fn () => app(StockOpnameService::class)->approve($opname, $user->id))
        ->toThrow(ValidationException::class);
});

it('cancel mengubah status ke cancelled', function () {
    [$store, $user, $item] = makeOpnameContext();

    $opname = app(StockOpnameService::class)->store([
        'opname_date' => now()->toDateString(),
        'items'       => [
            ['inventory_item_id' => $item->id, 'physical_stock' => 95],
        ],
    ], $store->id, $user->id);

    app(StockOpnameService::class)->cancel($opname);

    expect($opname->fresh()->status)->toBe('cancelled');
    expect((float) $item->fresh()->stock)->toBe(100.0);   // ← stok tidak berubah
});

it('cancel menolak kalau sudah completed', function () {
    $opname = StockOpname::factory()->create(['status' => 'completed']);

    expect(fn () => app(StockOpnameService::class)->cancel($opname))
        ->toThrow(ValidationException::class);
});

it('generateNumber unik per hari', function () {
    [$store, $user, $item] = makeOpnameContext();

    $opname1 = app(StockOpnameService::class)->store([
        'opname_date' => now()->toDateString(),
        'items'       => [['inventory_item_id' => $item->id, 'physical_stock' => 95]],
    ], $store->id, $user->id);

    $opname2 = app(StockOpnameService::class)->store([
        'opname_date' => now()->toDateString(),
        'items'       => [['inventory_item_id' => $item->id, 'physical_stock' => 90]],
    ], $store->id, $user->id);

    expect($opname1->opname_number)->not->toBe($opname2->opname_number);
    expect($opname2->opname_number)->toStartWith('OPN-' . now()->format('Ymd'));
});
