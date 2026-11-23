<?php

namespace Database\Factories\Core;

use App\Models\Core\PageSection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PageSectionFactory extends Factory
{
    protected $model = PageSection::class;

    public function definition(): array
    {
        return [
            'id'         => (string) Str::uuid(),
            'name'       => $this->faker->word(),
            'sort_order' => 0,
            'is_active'  => true,
        ];
    }
}
