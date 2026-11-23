<?php

namespace Database\Factories\Transaction;

use App\Models\Core\Store;
use App\Models\Core\User;
use App\Models\Transaction\Order;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        return [
            'id'              => (string) Str::uuid(),
            'store_id'        => Store::factory(),
            'user_id'         => User::factory(),
            'customer_id'     => null,
            'cashier_shift_id' => null,
            'table_id'        => null,
            'order_number'    => 'ORD-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4)),
            'order_status'    => 'open',
            'payment_status'  => 'unpaid',
            'order_type'      => 'retail',
            'channel'         => 'pos',
            'business_date'   => now()->toDateString(),
            'customer_name'   => null,
            'cashier_name'    => 'Kasir',
            'store_payment_method_id' => null,
            'subtotal'        => 0,
            'tax_amount'      => 0,
            'service_amount'  => 0,
            'promotion_id'    => null,
            'discount_amount' => 0,
            'total'           => 0,
            'cash_paid'       => 0,
            'change_amount'   => 0,
            'points_earned'   => 0,
            'points_used'     => 0,
            'notes'           => null,
            'opened_at'       => now(),
            'completed_at'    => null,
            'cancelled_at'    => null,
            'cancel_reason'   => null,
            'is_active'       => true,
        ];
    }
}
