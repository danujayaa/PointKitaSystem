<?php

namespace Database\Factories\Marketing;

use App\Models\Core\Store;
use App\Models\Marketing\Promotion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PromotionFactory extends Factory
{
    protected $model = Promotion::class;

    public function definition(): array
    {
        return [
            'id'           => (string) Str::uuid(),
            'store_id'     => Store::factory(),
            'name'         => 'Promo ' . $this->faker->word(),
            'code'         => null,
            'type'         => 'percentage',
            'value'        => 10,
            'min_purchase' => 0,
            'max_discount' => 0,
            'start_date'   => null,
            'end_date'     => null,
            'usage_limit'  => null,
            'usage_count'  => 0,
            'is_active'    => true,
        ];
    }
}
