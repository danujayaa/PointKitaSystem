<?php

namespace Database\Factories\Product;

use App\Models\Product\Product;
use App\Models\Product\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductVariantFactory extends Factory
{
    protected $model = ProductVariant::class;

    public function definition(): array
    {
        return [
            'id'                => (string) Str::uuid(),
            'product_id'        => Product::factory(),
            'name'              => $this->faker->randomElement(['Regular', 'Large']),
            'sku'               => null,
            'price_adjustment'  => 0,
            'sort_order'        => 0,
            'is_active'         => true,
        ];
    }
}
