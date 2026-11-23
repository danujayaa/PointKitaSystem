<?php

namespace Database\Factories\Auth;

use App\Models\Auth\Term;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Term>
 */
class TermFactory extends Factory
{
    protected $model = Term::class;

    public function definition(): array
    {
        return [
            'type'         => fake()->randomElement([
                'terms',
                'privacy_policy',
            ]),
            'title'        => fake()->sentence(4),
            'version'      => '1.0.0',
            'content'      => fake()->paragraphs(5, true),
            'is_active'    => true,
            'published_at' => now(),
        ];
    }

    /**
     * Term untuk syarat dan ketentuan.
     */
    public function terms(): static
    {
        return $this->state(fn () => [
            'type' => 'terms',
            'title' => 'Syarat dan Ketentuan',
        ]);
    }

    /**
     * Term untuk kebijakan privasi.
     */
    public function privacyPolicy(): static
    {
        return $this->state(fn () => [
            'type' => 'privacy_policy',
            'title' => 'Kebijakan Privasi',
        ]);
    }

    /**
     * Term tidak aktif.
     */
    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }

    /**
     * Term belum dipublikasikan.
     */
    public function unpublished(): static
    {
        return $this->state(fn () => [
            'published_at' => null,
        ]);
    }
}
