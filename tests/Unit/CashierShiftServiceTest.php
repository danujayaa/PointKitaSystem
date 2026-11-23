<?php

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Transaction\CashierShift;
use App\Models\Transaction\CashMovement;
use App\Models\Transaction\ListPaymentMethod;
use App\Models\Transaction\Order;
use App\Models\Transaction\StorePaymentMethod;
use App\Services\Transaction\CashierShiftService;
use Illuminate\Validation\ValidationException;

it('activeShift return null kalau belum buka', function () {
    $store  = Store::factory()->create();
    $member = StoreMember::factory()->create(['store_id' => $store->id]);

    expect(app(CashierShiftService::class)->activeShift($store, $member))->toBeNull();
});

it('open membuat shift baru', function () {
    $store  = Store::factory()->create();
    $member = StoreMember::factory()->create(['store_id' => $store->id]);

    $shift = app(CashierShiftService::class)->open($store, $member, 100000);

    expect($shift->status)->toBe('open');
    expect((float) $shift->starting_cash)->toBe(100000.0);
    expect((float) $shift->expected_cash)->toBe(100000.0);
});

it('open menolak kalau sudah ada shift aktif', function () {
    $store  = Store::factory()->create();
    $member = StoreMember::factory()->create(['store_id' => $store->id]);

    app(CashierShiftService::class)->open($store, $member, 100000);

    expect(fn () => app(CashierShiftService::class)->open($store, $member, 50000))
        ->toThrow(ValidationException::class);
});

it('summary menghitung cash sales, non-cash, cash in/out', function () {
    $store  = Store::factory()->create();
    $member = StoreMember::factory()->create(['store_id' => $store->id]);
    $shift  = app(CashierShiftService::class)->open($store, $member, 100000);

    // Pakai firstOrCreate — aman kalau sudah ada di DB (seeder/test lain)
    $cashMethod = ListPaymentMethod::firstOrCreate(
        ['code' => 'cash'],
        ['name' => 'Tunai', 'is_active' => true]
    );
    $qrisMethod = ListPaymentMethod::firstOrCreate(
        ['code' => 'qris'],
        ['name' => 'QRIS', 'is_active' => true]
    );

    $cashSpm = StorePaymentMethod::factory()->create([
        'store_id'               => $store->id,
        'list_payment_method_id' => $cashMethod->id,   // ← sesuaikan nama kolom
    ]);
    $qrisSpm = StorePaymentMethod::factory()->create([
        'store_id'               => $store->id,
        'list_payment_method_id' => $qrisMethod->id,
    ]);

    Order::factory()->create([
        'store_id'                => $store->id,
        'cashier_shift_id'        => $shift->id,
        'order_status'            => 'completed',
        'total'                   => 50000,
        'store_payment_method_id' => $cashSpm->id,
    ]);
    Order::factory()->create([
        'store_id'                => $store->id,
        'cashier_shift_id'        => $shift->id,
        'order_status'            => 'completed',
        'total'                   => 30000,
        'store_payment_method_id' => $qrisSpm->id,
    ]);

    CashMovement::factory()->create(['cashier_shift_id' => $shift->id, 'type' => 'in',  'amount' => 10000]);
    CashMovement::factory()->create(['cashier_shift_id' => $shift->id, 'type' => 'out', 'amount' => 5000]);

    $summary = app(CashierShiftService::class)->summary($shift);

    expect((float) $summary['cash_sales'])->toBe(50000.0);
    expect((float) $summary['non_cash_sales'])->toBe(30000.0);
    expect((float) $summary['cash_in'])->toBe(10000.0);
    expect((float) $summary['cash_out'])->toBe(5000.0);
    expect((float) $summary['expected_cash'])->toBe(155000.0);
});

it('close menghitung selisih dan set status closed', function () {
    $store  = Store::factory()->create();
    $member = StoreMember::factory()->create(['store_id' => $store->id]);
    $shift  = app(CashierShiftService::class)->open($store, $member, 100000);

    $result = app(CashierShiftService::class)->close($shift, 95000);

    expect($shift->fresh()->status)->toBe('closed');
    expect((float) $shift->fresh()->difference)->toBe(-5000.0);
    expect((float) $result['difference'])->toBe(-5000.0);
});

it('close menolak kalau ada order pending', function () {
    $store  = Store::factory()->create();
    $member = StoreMember::factory()->create(['store_id' => $store->id]);
    $shift  = app(CashierShiftService::class)->open($store, $member, 100000);

    Order::factory()->create([
        'store_id'         => $store->id,
        'cashier_shift_id' => $shift->id,
        'order_status'     => 'preparing',   // ← pending
    ]);

    expect(fn () => app(CashierShiftService::class)->close($shift, 100000))
        ->toThrow(ValidationException::class);
});
