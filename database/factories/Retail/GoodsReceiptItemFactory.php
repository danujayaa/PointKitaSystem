<?php

namespace Database\Factories\Retail;

use App\Models\Inventory\InventoryItem;
use App\Models\Retail\GoodsReceipt;
use App\Models\Retail\GoodsReceiptItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class GoodsReceiptItemFactory extends Factory
{
    protected $model = GoodsReceiptItem::class;

    public function definition(): array
    {
        return [
            'id'                => (string) Str::uuid(),
            'goods_receipt_id'  => GoodsReceipt::factory(),
            'inventory_item_id' => InventoryItem::factory(),
            'quantity'          => 1,
            'unit_cost'         => 10000,
        ];
    }
}
