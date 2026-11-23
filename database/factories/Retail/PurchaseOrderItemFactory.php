<?php

namespace Database\Factories\Retail;

use App\Models\Inventory\InventoryItem;
use App\Models\Retail\PurchaseOrder;
use App\Models\Retail\PurchaseOrderItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PurchaseOrderItemFactory extends Factory
{
    protected $model = PurchaseOrderItem::class;

    public function definition(): array
    {
        return [
            'id'                => (string) Str::uuid(),
            'purchase_order_id' => PurchaseOrder::factory(),
            'inventory_item_id' => InventoryItem::factory(),
            'ordered_quantity'  => 1,
            'received_quantity' => 0,
            'unit_cost'         => 10000,
            'subtotal'          => 10000,
        ];
    }
}
