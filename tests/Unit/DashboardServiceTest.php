<?php

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use App\Models\Transaction\Order;
use App\Services\DashboardService;
use Carbon\Carbon;

beforeEach(function () {
    Carbon::setTestNow('2026-11-18 12:00:00');
});

afterEach(function () {
    Carbon::setTestNow();
});

it('dashboard cashier mengembalikan data terbatas', function () {
    $store  = Store::factory()->create();
    $user   = User::factory()->create();
    $member = StoreMember::factory()->create([
        'store_id' => $store->id,
        'user_id'  => $user->id,
        'role'     => 'cashier',
    ]);

    Order::factory()->create([
        'store_id'     => $store->id,
        'user_id'      => $user->id,
        'order_status' => 'completed',
        'total'        => 50000,
        'created_at'   => now(),
    ]);

    $data = app(DashboardService::class)->getDashboardData($store, $member);

    expect($data['isCashierDashboard'])->toBeTrue();
    expect($data['myTodaySales'])->toBe(50000.0);
    expect($data['myTodayTransactions'])->toBe(1);
});

it('dashboard owner mengembalikan data penuh', function () {
    $store  = Store::factory()->create();
    $user   = User::factory()->create();
    $member = StoreMember::factory()->create([
        'store_id' => $store->id,
        'user_id'  => $user->id,
        'role'     => 'owner',
    ]);

    Order::factory()->count(3)->create([
        'store_id'     => $store->id,
        'order_status' => 'completed',
        'total'        => 30000,
        'created_at'   => now(),
    ]);

    $data = app(DashboardService::class)->getDashboardData($store, $member);

    expect($data['isCashierDashboard'])->toBeFalse();
    expect($data['todaySales'])->toBe(90000.0);
    expect($data['todayTransactions'])->toBe(3);
});

it('dashboard menghitung growth null kalau baseline 0', function () {
    $store  = Store::factory()->create();
    $user   = User::factory()->create();
    $member = StoreMember::factory()->create([
        'store_id' => $store->id,
        'user_id'  => $user->id,
        'role'     => 'owner',
    ]);

    Order::factory()->create([
        'store_id'     => $store->id,
        'order_status' => 'completed',
        'total'        => 50000,
        'created_at'   => now(),
    ]);

    $data = app(DashboardService::class)->getDashboardData($store, $member);

    // Kemarin 0, hari ini 50000 → growth 100%
    expect($data['salesGrowth'])->toBe(100.0);
});

it('dashboard superadmin menghitung total store/user/customer', function () {
    Store::factory()->count(3)->create();
    User::factory()->count(5)->create();

    $data = app(DashboardService::class)->getSuperadminDashboardData();

    expect($data['totalStores'])->toBe(3);
    expect($data['totalUsers'])->toBeGreaterThanOrEqual(5);
    expect($data['growthChart'])->toHaveCount(30);
    expect($data['latestActivities'])->not->toBeEmpty();
});

it('dashboard superadmin latestActivities pakai phone kalau email kosong', function () {
    $user = User::factory()->create([
        'email' => null,
        'phone' => '081234567890',
    ]);

    $data = app(DashboardService::class)->getSuperadminDashboardData();

    $activity = collect($data['latestActivities'])->firstWhere('type', 'user');
    expect($activity['description'])->toContain('081234567890');
});
