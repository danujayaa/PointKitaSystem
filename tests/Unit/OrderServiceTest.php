<?php

use App\Models\Core\Store;
use App\Models\Core\User;
use App\Models\Transaction\Customer;
use App\Models\Transaction\Order;
use App\Models\Transaction\OrderRefund;
use App\Models\Inventory\InventoryItem;
use App\Models\FnB\DiningTable;
use App\Services\Transaction\OrderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

it('index hanya mengembalikan order aktif di store', function () {
    $store = Store::factory()->create();
    Order::factory()->create(['store_id' => $store->id, 'is_active' => true]);
    Order::factory()->create(['store_id' => $store->id, 'is_active' => false]);
    Order::factory()->create(['store_id' => Store::factory()->create()->id]);

    $result = app(OrderService::class)->index($store, new Request());

    expect($result['orders']->total())->toBe(1);
});

it('index memfilter by status', function () {
    $store = Store::factory()->create();
    Order::factory()->create(['store_id' => $store->id, 'order_status' => 'completed', 'is_active' => true]);
    Order::factory()->create(['store_id' => $store->id, 'order_status' => 'open',      'is_active' => true]);

    $result = app(OrderService::class)->index($store, new Request(['status' => 'completed']));

    expect($result['orders']->total())->toBe(1);
});

it('index memfilter status "process" → open + preparing', function () {
    $store = Store::factory()->create();
    Order::factory()->create(['store_id' => $store->id, 'order_status' => 'open',      'is_active' => true]);
    Order::factory()->create(['store_id' => $store->id, 'order_status' => 'preparing', 'is_active' => true]);
    Order::factory()->create(['store_id' => $store->id, 'order_status' => 'completed', 'is_active' => true]);

    $result = app(OrderService::class)->index($store, new Request(['status' => 'process']));

    expect($result['orders']->total())->toBe(2);
});

it('index memfilter by customer_id', function () {
    $store = Store::factory()->create();
    $customer = Customer::factory()->create(['store_id' => $store->id]);
    Order::factory()->create(['store_id' => $store->id, 'customer_id' => $customer->id, 'is_active' => true]);
    Order::factory()->create(['store_id' => $store->id, 'is_active' => true]);

    $result = app(OrderService::class)->index($store, new Request(['customer_id' => $customer->id]));

    expect($result['orders']->total())->toBe(1);
});

it('index 404 kalau user_id bukan anggota toko', function () {
    $store = Store::factory()->create();
    $user  = User::factory()->create();

    expect(fn() => app(OrderService::class)->index($store, new Request(['user_id' => $user->id])))
        ->toThrow(\Symfony\Component\HttpKernel\Exception\HttpException::class);
});

it('complete mengubah status ke completed dan release meja', function () {
    $store = Store::factory()->create();
    $table = DiningTable::factory()->create(['store_id' => $store->id, 'status' => 'occupied']);
    $order = Order::factory()->create([
        'store_id'     => $store->id,
        'order_status' => 'preparing',
    ]);
    DB::table('order_tables')->insert(['order_id' => $order->id, 'dining_table_id' => $table->id]);

    $result = app(OrderService::class)->complete($order);

    expect($result['updated'])->toBeTrue();
    expect($order->fresh()->order_status)->toBe('completed');
    expect($table->fresh()->status)->toBe('available');
});

it('complete menolak kalau sudah completed', function () {
    $order = Order::factory()->create(['order_status' => 'completed']);

    $result = app(OrderService::class)->complete($order);

    expect($result['updated'])->toBeFalse();
});

it('serve mengubah status ke served untuk dine-in', function () {
    $order = Order::factory()->create(['order_type' => 'dine_in', 'order_status' => 'preparing']);

    $result = app(OrderService::class)->serve($order);

    expect($result['updated'])->toBeTrue();
    expect($order->fresh()->order_status)->toBe('served');
});

it('serve menolak kalau bukan dine_in', function () {
    $order = Order::factory()->create(['order_type' => 'takeaway', 'order_status' => 'preparing']);

    $result = app(OrderService::class)->serve($order);

    expect($result['updated'])->toBeFalse();
});

it('cancel reversal stok dan buat void', function () {
    $user = User::factory()->create();
    Auth::login($user);
    $store = Store::factory()->create();
    $inventory = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 10]);
    $order = Order::factory()->create(['store_id' => $store->id, 'order_status' => 'preparing']);

    // Simulasi stok keluar 2
    $order->stockMutations()->create([
        'store_id'          => $store->id,
        'inventory_item_id' => $inventory->id,
        'type'              => 'out',
        'movement_date'     => now(),
        'quantity'          => -2,
        'stock_before'      => 12,
        'stock_after'       => 10,
        'reason_code'       => 'sold',
    ]);
    $inventory->update(['stock' => 10]);

    $result = app(OrderService::class)->cancel($order, 'Salah input');

    expect($result['updated'])->toBeTrue();
    expect($order->fresh()->order_status)->toBe('cancelled');
    expect((float) $inventory->fresh()->stock)->toBe(12.0);
    expect(
        DB::table('order_voids')
            ->where('order_id', $order->id)
            ->where('voided_by', $user->id)
            ->exists()
    )->toBeTrue();
});

it('cancel menolak kalau sudah cancelled', function () {
    $order = Order::factory()->create(['order_status' => 'cancelled']);

    $result = app(OrderService::class)->cancel($order);

    expect($result['updated'])->toBeFalse();
});

it('completeRefund mengubah status refund ke completed', function () {
    $order  = Order::factory()->create();
    $refund = OrderRefund::factory()->create([
        'order_id' => $order->id,
        'status'   => 'pending',
    ]);

    $result = app(OrderService::class)->completeRefund($order, $refund->id, 'Sudah ditransfer');

    expect($result['updated'])->toBeTrue();
    expect($refund->fresh()->status)->toBe('completed');
});

it('completeRefund menolak refund dari order lain', function () {
    $orderA = Order::factory()->create();
    $orderB = Order::factory()->create();
    $refund = OrderRefund::factory()->create(['order_id' => $orderB->id, 'status' => 'pending']);

    $result = app(OrderService::class)->completeRefund($orderA, $refund->id);

    expect($result['updated'])->toBeFalse();
});

it('rejectRefund mengubah status ke failed', function () {
    $refund = OrderRefund::factory()->create(['status' => 'pending']);

    $result = app(OrderService::class)->rejectRefund($refund->id, 'Bukti tidak valid');

    expect($result['updated'])->toBeTrue();
    expect($refund->fresh()->status)->toBe('failed');
    expect($refund->fresh()->notes)->toBe('Bukti tidak valid');
});

it('rejectRefund menolak alasan kosong', function () {
    $refund = OrderRefund::factory()->create(['status' => 'pending']);

    $result = app(OrderService::class)->rejectRefund($refund->id, '   ');

    expect($result['updated'])->toBeFalse();
});
