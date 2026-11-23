<?php

namespace Database\Factories\Inventory;

use App\Models\Core\Store;
use App\Models\Inventory\InventoryCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class InventoryCategoryFactory extends Factory
{
    protected $model = InventoryCategory::class;

    public function definition(): array
    {
        return [
            'id'         => (string) Str::uuid(),
            'store_id'   => Store::factory(),
            'name'       => $this->faker->word(),
            'code'       => null,
            'type'       => 'raw_material',
            'parent_id'  => null,
            'is_active'  => true,
            'sort_order' => 0,
        ];
    }
}
