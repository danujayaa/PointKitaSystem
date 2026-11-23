<?php

namespace Database\Factories\Help;

use App\Models\Help\HelpArticle;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class HelpArticleFactory extends Factory
{
    protected $model = HelpArticle::class;

    public function definition(): array
    {
        $title = $this->faker->sentence(3);

        return [
            'id'               => (string) Str::uuid(),
            'title'            => $title,
            'slug'             => Str::slug($title) . '-' . Str::random(4),
            'content'          => $this->faker->paragraphs(3, true),
            'business_type_id' => null,
            'is_active'        => true,
        ];
    }
}
