<?php

namespace Database\Factories\Core;

use App\Models\Core\BusinessType;
use App\Models\Core\Store;
use App\Models\Core\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class StoreFactory extends Factory
{
    protected $model = Store::class;

    public function definition(): array
    {
        $name = $this->faker->company();

        return [
            'id'                  => (string) Str::uuid(),
            'owner_id'             => User::factory(),
            'name'                => $name,
            'store_code'          => strtoupper(Str::random(6)),
            'business_type_id'    => BusinessType::factory(),
            'logo_url'            => null,
            'address'             => $this->faker->address(),
            'phone'               => $this->faker->phoneNumber(),
            'email'               => $this->faker->unique()->safeEmail(),
            'order_prefix'        => 'ORD',
            'business_date_cutoff' => '04:00:00',
            'tax_enabled'         => false,
            'tax_rate'            => 0,
            'service_enabled'     => false,
            'service_rate'        => 0,
            'is_active'           => true,
        ];
    }
}
