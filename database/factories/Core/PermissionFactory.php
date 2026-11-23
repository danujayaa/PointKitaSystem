<?php

namespace Database\Factories\Core;

use App\Models\Core\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PermissionFactory extends Factory
{
    protected $model = Permission::class;

    public function definition(): array
    {
        return [
            'id'          => (string) Str::uuid(),
            'action_name' => $this->faker->unique()->slug(2) . '.manage',
            'label'       => $this->faker->words(2, true),
            'is_active'   => true,
        ];
    }
}
