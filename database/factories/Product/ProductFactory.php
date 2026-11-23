<?php

namespace Database\Factories\Product;

use App\Models\Core\Store;
use App\Models\Product\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        return [
            'id'            => (string) Str::uuid(),
            'store_id'      => Store::factory(),
            'category_id'   => null,
            'unit_id'       => null,
            'product_kind'  => 'retail',
            'name'          => $this->faker->word(),
            'description'   => null,
            'price'         => 10000,
            'cost_price'    => 5000,
            'sku'           => null,
            'barcode'       => null,
            'image_url'     => null,
            'track_stock'   => false,
            'allow_negative_stock' => false,
            'min_stock'     => 0,
            'preparation_time' => 0,
            'is_sellable'   => true,
            'has_variants'  => false,
            'is_active'     => true,
            'sort_order'    => 0,
        ];
    }
}
