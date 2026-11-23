<?php

namespace Database\Factories\FnB;

use App\Models\Core\Store;
use App\Models\FnB\ModifierGroup;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ModifierGroupFactory extends Factory
{
    protected $model = ModifierGroup::class;

    public function definition(): array
    {
        return [
            'id'            => (string) Str::uuid(),
            'store_id'      => Store::factory(),
            'name'          => $this->faker->word(),
            'is_required'   => false,
            'min_selection' => 0,
            'max_selection' => 1,
            'is_active'     => true,
        ];
    }
}
