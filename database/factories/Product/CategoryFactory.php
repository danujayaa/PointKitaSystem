<?php

namespace Database\Factories\Product;

use App\Models\Core\Store;
use App\Models\Product\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            'id'         => (string) Str::uuid(),
            'store_id'   => Store::factory(),
            'name'       => $this->faker->word(),
            'is_active'  => true,
            'sort_order' => 0,
        ];
    }
}
