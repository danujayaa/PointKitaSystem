<?php

namespace Database\Factories\Core;

use App\Models\Core\Store;
use App\Models\Core\StoreMember;
use App\Models\Core\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class StoreMemberFactory extends Factory
{
    protected $model = StoreMember::class;

    public function definition(): array
    {
        return [
            'id'            => (string) Str::uuid(),
            'store_id'      => Store::factory(),
            'user_id'       => User::factory(),
            'role'          => 'cashier',
            'employee_code' => null,
            'job_title'     => null,
            'pin'           => Hash::make('123456'),
            'is_active'     => true,
            'can_login_pos' => true,
            'joined_at'     => now()->toDateString(),
        ];
    }

    public function owner(): static
    {
        return $this->state(fn () => ['role' => 'owner']);
    }

    public function manager(): static
    {
        return $this->state(fn () => ['role' => 'manager']);
    }

    public function cashier(): static
    {
        return $this->state(fn () => ['role' => 'cashier']);
    }
}
