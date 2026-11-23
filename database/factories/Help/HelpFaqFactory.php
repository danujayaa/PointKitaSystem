<?php

namespace Database\Factories\Help;

use App\Models\Help\HelpFaq;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class HelpFaqFactory extends Factory
{
    protected $model = HelpFaq::class;

    public function definition(): array
    {
        return [
            'id'               => (string) Str::uuid(),
            'question'         => $this->faker->sentence() . '?',
            'answer'           => $this->faker->paragraph(),
            'business_type_id' => null,
            'is_active'        => true,
            'sort_order'       => 0,
        ];
    }
}
