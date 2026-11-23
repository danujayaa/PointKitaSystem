<?php

namespace Database\Factories\Retail;

use App\Models\Core\Store;
use App\Models\Retail\Supplier;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class SupplierFactory extends Factory
{
    protected $model = Supplier::class;

    public function definition(): array
    {
        return [
            'id'       => (string) Str::uuid(),
            'store_id' => Store::factory(),
            'name'     => $this->faker->company(),
            'contact_person' => null,
            'phone'    => null,
            'email'    => null,
            'address'  => null,
            'is_active' => true,
        ];
    }
}
