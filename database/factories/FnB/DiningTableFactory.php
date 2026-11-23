<?php

namespace Database\Factories\FnB;

use App\Models\Core\Store;
use App\Models\FnB\DiningArea;
use App\Models\FnB\DiningTable;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DiningTableFactory extends Factory
{
    protected $model = DiningTable::class;

    public function definition(): array
    {
        return [
            'id'             => (string) Str::uuid(),
            'store_id'       => Store::factory(),
            'dining_area_id' => DiningArea::factory(),
            'table_number'   => 'Meja ' . $this->faker->numberBetween(1, 20),
            'capacity'       => 4,
            'status'         => 'available',
            'sort_order'     => 0,
            'is_active'      => true,
        ];
    }
}
