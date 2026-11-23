<?php

namespace Database\Factories\Core;

use App\Models\Core\Page;
use App\Models\Core\PageSection;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PageFactory extends Factory
{
    protected $model = Page::class;

    public function definition(): array
    {
        return [
            'id'                  => (string) Str::uuid(),
            'section_id'          => PageSection::factory(),
            'parent_id'           => null,
            'panel'               => 'user',
            'name'                => $this->faker->word(),
            'route_name'          => 'route.' . $this->faker->unique()->word(),
            'icon'                => 'dashboard',
            'requires_capability' => null,
            'badge_type'          => null,
            'is_active'           => true,
            'is_ready'            => true,
            'sort_order'          => 0,
        ];
    }
}
