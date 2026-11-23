<?php

namespace Database\Factories\Transaction;

use App\Models\Product\Product;
use App\Models\Transaction\Order;
use App\Models\Transaction\OrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OrderItemFactory extends Factory
{
    protected $model = OrderItem::class;

    public function definition(): array
    {
        return [
            'id'                => (string) Str::uuid(),
            'order_id'          => Order::factory(),
            'product_id'        => Product::factory(),
            'product_name'      => $this->faker->word(),
            'variant_name'      => null,
            'product_sku'       => null,
            'product_price'     => 10000,
            'variant_price_adjustment' => 0,
            'modifier_total'    => 0,
            'cost_amount'       => 5000,
            'quantity'          => 1,
            'subtotal'          => 10000,
            'status'            => 'active',
            'notes'             => null,
            'is_active'         => true,
        ];
    }
}
