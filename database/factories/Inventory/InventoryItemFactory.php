<?php

namespace Database\Factories\Inventory;

use App\Models\Core\Store;
use App\Models\Inventory\InventoryCategory;
use App\Models\Inventory\InventoryItem;
use App\Models\Product\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InventoryItemFactory extends Factory
{
    protected $model = InventoryItem::class;

    public function definition(): array
    {
        return [
            'id'          => (string) Str::uuid(),
            'store_id'    => Store::factory(),
            'category_id' => InventoryCategory::factory(),
            'unit_id'     => Unit::factory(),
            'supplier_id' => null,
            'name'        => $this->faker->word(),
            'sku'         => null,
            'barcode'     => null,
            'stock'       => 0,
            'min_stock'   => 0,
            'reorder_point'    => 0,
            'reorder_quantity' => 0,
            'cost_price'       => 0,
            'cost_method'      => 'fifo',
            'expiry_tracking'  => false,
            'batch_tracking'   => false,
            'is_active'        => true,
        ];
    }
}
