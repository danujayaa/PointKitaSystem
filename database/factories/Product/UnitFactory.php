<?php

namespace Database\Factories\Product;

use App\Models\Core\Store;
use App\Models\Product\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UnitFactory extends Factory
{
    protected $model = Unit::class;

    public function definition(): array
    {
        return [
            'id'       => (string) Str::uuid(),
            'store_id' => Store::factory(),
            'name'     => $this->faker->randomElement(['Gram', 'Mililiter', 'Porsi', 'Pcs']),
            'code'     => strtoupper(Str::random(3)),
            'symbol'   => null,
            'decimal_precision' => 0,
            'conversion_factor' => 1,
            'base_unit_id'      => null,
            'is_active'         => true,
            'sort_order'        => 0,
        ];
    }
}
