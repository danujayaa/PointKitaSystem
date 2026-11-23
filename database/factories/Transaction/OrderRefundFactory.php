<?php

namespace Database\Factories\Transaction;

use App\Models\Transaction\Order;
use App\Models\Transaction\OrderRefund;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderRefundFactory extends Factory
{
    protected $model = OrderRefund::class;

    public function definition(): array
    {
        return [
            'id'            => (string) Str::uuid(),
            'order_id'      => Order::factory(),
            'order_item_id' => null,
            'amount'        => 10000,
            'method_code'   => 'cash',
            'status'        => 'pending',
            'approved_by'   => null,
            'notes'         => null,
        ];
    }
}
