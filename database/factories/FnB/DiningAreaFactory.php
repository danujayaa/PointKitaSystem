<?php

namespace Database\Factories\FnB;

use App\Models\Core\Store;
use App\Models\FnB\DiningArea;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DiningAreaFactory extends Factory
{
    protected $model = DiningArea::class;

    public function definition(): array
    {
        return [
            'id'         => (string) Str::uuid(),
            'store_id'   => Store::factory(),
            'name'       => $this->faker->randomElement(['Indoor', 'Outdoor', 'VIP']),
            'is_active'  => true,
            'sort_order' => 0,
        ];
    }
}
