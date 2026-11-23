<?php

namespace Database\Factories\Retail;

use App\Models\Inventory\InventoryItem;
use App\Models\Retail\StockOpname;
use App\Models\Retail\StockOpnameItem;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StockOpnameItemFactory extends Factory
{
    protected $model = StockOpnameItem::class;

    public function definition(): array
    {
        return [
            'id'                => (string) Str::uuid(),
            'stock_opname_id'   => StockOpname::factory(),
            'inventory_item_id' => InventoryItem::factory(),
            'system_stock'      => 100,
            'physical_stock'    => 100,
            'difference'        => 0,
            'notes'             => null,
        ];
    }
}
