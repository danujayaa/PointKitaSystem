<?php

use App\Models\Core\BusinessType;
use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use App\Models\Product\Product;
use App\Models\Product\ProductVariant;
use App\Models\Inventory\InventoryItem;
use App\Models\FnB\ModifierGroup;
use App\Models\FnB\ModifierOption;
use App\Models\FnB\DiningTable;
use App\Models\Transaction\StorePaymentMethod;
use App\Models\Transaction\PaymentMethod;
use App\Models\Transaction\Customer;
use App\Models\Marketing\Promotion;
use App\Models\Transaction\ListPaymentMethod;
use App\Services\Transaction\CheckoutService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

function makeCheckoutContext(array $storeAttributes = [], string $paymentCode = 'cash'): array
{
    $store  = Store::factory()->create($storeAttributes);
    $user   = User::factory()->create();
    $member = StoreMember::factory()->create([
        'store_id' => $store->id,
        'user_id'  => $user->id,
        'role'     => 'owner',
    ]);

    $pm = ListPaymentMethod::factory()->create(['code' => $paymentCode, 'is_active' => true]);
    $spm = StorePaymentMethod::factory()->create([
        'store_id'         => $store->id,
        'list_payment_method_id' => $pm->id,
        'is_active'        => true,
    ]);

    return [$store, $user, $member, $spm];
}

it('checkout gagal kalau keranjang kosong', function () {
    [$store, $user, $member] = makeCheckoutContext();

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, ['items' => []]))
        ->toThrow(ValidationException::class);
});

it('checkout gagal kalau metode pembayaran tidak dikirim', function () {
    [$store, $user, $member] = makeCheckoutContext();

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => 'x', 'quantity' => 1]],
    ]))->toThrow(ValidationException::class);
});

it('checkout sukses dengan tunai, hitung total, kembalian, dan stok turun', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');

    $product = Product::factory()->create([
        'store_id'    => $store->id,
        'price'       => 25000,
        'track_stock' => false,
        'product_kind' => 'menu',
    ]);

    $order = app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]);

    expect((float) $order->subtotal)->toBe(50000.0);
    expect((float) $order->total)->toBe(50000.0);
    expect((float) $order->cash_paid)->toBe(100000.0);
    expect((float) $order->change_amount)->toBe(50000.0);
    expect($order->payment_status)->toBe('paid');
});

it('checkout tunai gagal kalau uang kurang', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 50000]);

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 30000,
    ]))->toThrow(ValidationException::class);
});

it('checkout menghitung pajak', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([
        'tax_enabled' => true,
        'tax_rate'    => 10,
    ], 'cash');

    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 50000]);

    $order = app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]);

    expect((float) $order->subtotal)->toBe(50000.0);
    expect((float) $order->tax_amount)->toBe(5000.0);
    expect((float) $order->total)->toBe(55000.0);
});

it('checkout menerapkan promo percentage', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');

    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 50000]);
    $promo = Promotion::factory()->create([
        'store_id'     => $store->id,
        'type'         => 'percentage',
        'value'        => 10,
        'min_purchase' => 0,
        'is_active'    => true,
    ]);

    $order = app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
        'store_payment_method_id' => $spm->id,
        'promotion_id' => $promo->id,
        'cash_paid' => 200000,
    ]);

    expect((float) $order->subtotal)->toBe(100000.0);
    expect((float) $order->discount_amount)->toBe(10000.0);
    expect((float) $order->total)->toBe(90000.0);
    expect($order->promotion_id)->toBe($promo->id);
    expect($promo->fresh()->usage_count)->toBe(1);
});

it('checkout menolak promo kalau subtotal < min_purchase', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 10000]);
    $promo = Promotion::factory()->create([
        'store_id'     => $store->id,
        'min_purchase' => 50000,
        'is_active'    => true,
    ]);

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'promotion_id' => $promo->id,
        'cash_paid' => 100000,
    ]))->toThrow(ValidationException::class);
});

it('checkout menolak promo yang sudah expired', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 50000]);
    $promo = Promotion::factory()->create([
        'store_id'   => $store->id,
        'is_active'  => true,
        'start_date' => now()->subDays(10),
        'end_date'   => now()->subDay(),   // ← expired
    ]);

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'promotion_id' => $promo->id,
        'cash_paid' => 100000,
    ]))->toThrow(ValidationException::class);
});

it('checkout menghitung poin customer', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $customer = Customer::factory()->create(['store_id' => $store->id, 'points' => 0]);
    $product  = Product::factory()->create(['store_id' => $store->id, 'price' => 60000]);

    $order = app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'customer_id' => $customer->id,
        'cash_paid' => 100000,
    ]);

    // 60.000 / 20.000 = 3 poin
    expect($customer->fresh()->points)->toBe(3);
    expect($order->points_earned)->toBe(3);
});

it('checkout mewajibkan varian kalau produk punya varian', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 10000]);
    ProductVariant::factory()->create(['product_id' => $product->id, 'is_active' => true]);

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]))->toThrow(ValidationException::class);
});

it('checkout mewajibkan modifier group required', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 10000]);
    $group = ModifierGroup::factory()->create([
        'store_id'     => $store->id,
        'is_required'  => true,
        'min_selection' => 1,
        'max_selection' => 1,
    ]);
    $product->modifierGroups()->attach($group->id);

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]))->toThrow(ValidationException::class);
});

it('checkout non-tunai menghasilkan payment pending', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'qris');
    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 50000]);

    $order = app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
    ]);

    expect($order->payment_status)->toBe('unpaid');
    expect($order->order_status)->toBe('open');

    $trx = DB::table('payment_transactions')->where('order_id', $order->id)->first();
    expect($trx->payment_status)->toBe('pending');
});


it('checkout dine-in mewajibkan table_id', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');

    $businessType = BusinessType::factory()->create([
        'slug' => 'restoran',
        'uses_table' => true,
        'uses_kitchen' => true,
    ]);

    $store->update([
        'business_type_id' => $businessType->id,
        'uses_table' => null,
    ]);

    $store->refresh()->load('businessType');

    expect($store->effectiveUsesTable())->toBeTrue();

    $product = Product::factory()->create([
        'store_id' => $store->id,
        'price' => 50000,
    ]);

    expect(fn () => app(CheckoutService::class)->checkout(
        $store->fresh(),
        $user,
        $member,
        [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                ],
            ],
            'store_payment_method_id' => $spm->id,
            'order_type' => 'dine_in',
            'cash_paid' => 100000,
        ]
    ))->toThrow(ValidationException::class);
});



it('checkout dine-in mengubah status meja jadi occupied', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');

    $businessType = BusinessType::factory()->create([
        'slug' => 'restoran',
        'uses_table' => true,
        'uses_kitchen' => true,
    ]);

    $store->update([
        'business_type_id' => $businessType->id,
        'uses_table' => null,
    ]);

    $store->refresh()->load('businessType');

    expect($store->effectiveUsesTable())->toBeTrue();

    $table = DiningTable::factory()->create([
        'store_id' => $store->id,
        'status' => 'available',
    ]);

    $product = Product::factory()->create([
        'store_id' => $store->id,
        'price' => 50000,
    ]);

    app(CheckoutService::class)->checkout(
        $store->fresh(),
        $user,
        $member,
        [
            'items' => [
                [
                    'product_id' => $product->id,
                    'quantity' => 1,
                ],
            ],
            'store_payment_method_id' => $spm->id,
            'order_type' => 'dine_in',
            'table_id' => $table->id,
            'cash_paid' => 100000,
        ]
    );

    expect($table->fresh()->status)->toBe('occupied');
});


it('checkout kasir tanpa shift aktif ditolak', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $member->update(['role' => 'cashier']);

    $product = Product::factory()->create(['store_id' => $store->id, 'price' => 50000]);

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 1]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]))->toThrow(ValidationException::class);
});

it('checkout mengurangi stok retail', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create([
        'store_id'     => $store->id,
        'price'        => 10000,
        'product_kind' => 'retail',
        'track_stock'  => true,
    ]);
    InventoryItem::factory()->create([
        'store_id'   => $store->id,
        'product_id' => $product->id,
        'stock'      => 10,
    ]);

    app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 3]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]);

    expect((float) InventoryItem::where('product_id', $product->id)->first()->stock)->toBe(7.0);
});

it('checkout mengurangi stok menu via BOM', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create([
        'store_id'     => $store->id,
        'price'        => 25000,
        'product_kind' => 'menu',
        'track_stock'  => true,
    ]);
    $beras = InventoryItem::factory()->create(['store_id' => $store->id, 'stock' => 1000]);
    $product->bomItems()->attach($beras->id, [
        'quantity' => 200, 'yield_quantity' => 1, 'waste_percentage' => 0,
    ]);

    app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 2]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]);

    // 1000 - (200 × 2) = 600
    expect((float) $beras->fresh()->stock)->toBe(600.0);
});

it('checkout menolak kalau stok tidak cukup', function () {
    [$store, $user, $member, $spm] = makeCheckoutContext([], 'cash');
    $product = Product::factory()->create([
        'store_id'     => $store->id,
        'price'        => 10000,
        'product_kind' => 'retail',
        'track_stock'  => true,
    ]);
    InventoryItem::factory()->create([
        'store_id'   => $store->id,
        'product_id' => $product->id,
        'stock'      => 2,
    ]);

    expect(fn () => app(CheckoutService::class)->checkout($store, $user, $member, [
        'items' => [['product_id' => $product->id, 'quantity' => 5]],
        'store_payment_method_id' => $spm->id,
        'cash_paid' => 100000,
    ]))->toThrow(ValidationException::class);
});
