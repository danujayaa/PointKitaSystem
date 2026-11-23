<?php

namespace Database\Factories\Transaction;

use App\Models\Core\Store;
use App\Models\Transaction\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class CustomerFactory extends Factory
{
    protected $model = Customer::class;

    public function definition(): array
    {
        return [
            'id'         => (string) Str::uuid(),
            'store_id'   => Store::factory(),
            'name'       => $this->faker->name(),
            'phone'      => $this->faker->unique()->numerify('08##########'),
            'points'     => 0,
            'last_visit' => null,
            'notes'      => null,
            'is_active'  => true,
        ];
    }
}
