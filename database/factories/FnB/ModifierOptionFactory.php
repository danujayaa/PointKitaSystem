<?php

namespace Database\Factories\FnB;

use App\Models\FnB\ModifierGroup;
use App\Models\FnB\ModifierOption;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ModifierOptionFactory extends Factory
{
    protected $model = ModifierOption::class;

    public function definition(): array
    {
        return [
            'id'                 => (string) Str::uuid(),
            'modifier_group_id'  => ModifierGroup::factory(),
            'name'               => $this->faker->word(),
            'price'              => 0,
            'sort_order'         => 0,
            'is_active'          => true,
        ];
    }
}
