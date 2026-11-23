<?php

namespace Database\Factories\Help;

use App\Models\Help\HelpVideo;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class HelpVideoFactory extends Factory
{
    protected $model = HelpVideo::class;

    public function definition(): array
    {
        return [
            'id'               => (string) Str::uuid(),
            'title'            => $this->faker->sentence(3),
            'category'         => null,
            'thumbnail'        => null,
            'video_url'        => 'https://youtube.com/watch?v=' . Str::random(11),
            'duration'         => 0,
            'business_type_id' => null,
            'is_active'        => true,
            'sort_order'       => 0,
        ];
    }
}
