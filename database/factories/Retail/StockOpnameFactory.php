<?php

namespace Database\Factories\Retail;

use App\Models\Core\Store;
use App\Models\Retail\StockOpname;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StockOpnameFactory extends Factory
{
    protected $model = StockOpname::class;

    public function definition(): array
    {
        return [
            'id'            => (string) Str::uuid(),
            'store_id'      => Store::factory(),
            'opname_number' => 'OPN-' . now()->format('Ymd') . '-' . str_pad((string) $this->faker->numberBetween(1, 9999), 4, '0', STR_PAD_LEFT),
            'opname_date'   => now()->toDateString(),
            'status'        => 'draft',
            'notes'         => null,
            'created_by'    => null,
            'approved_by'   => null,
        ];
    }
}
