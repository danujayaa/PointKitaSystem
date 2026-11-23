<?php

namespace Database\Factories\Core;

use App\Models\Core\BusinessType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BusinessTypeFactory extends Factory
{
    protected $model = BusinessType::class;

    public function definition(): array
    {
        return [
            'id'        => (string) Str::uuid(),
            'name'      => $this->faker->randomElement(['Restoran', 'Cafe', 'Retail']),
            'slug'      => $this->faker->unique()->slug(2),
            'is_active' => true,
        ];
    }

    public function restoran(): static
    {
        return $this->state(fn () => [
            'name' => 'Restoran',
            'slug' => 'restoran',
        ]);
    }

    public function cafe(): static
    {
        return $this->state(fn () => [
            'name' => 'Cafe',
            'slug' => 'cafe',
        ]);
    }

    public function retail(): static
    {
        return $this->state(fn () => [
            'name' => 'Retail',
            'slug' => 'retail',
        ]);
    }
}
