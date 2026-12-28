<?php

namespace Database\Factories;

use App\Models\Webinar;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Webinar>
 */
class WebinarFactory extends Factory
{
    public function definition(): array
    {
        $daysUntilStart = fake()->numberBetween(7, 30);

        return [
            'title' => fake()->unique()->sentence(6),
            'slug' => fake()->unique()->slug(6),
            'speaker' => fake()->name(),
            'description' => fake()->paragraphs(2, true),
            'starts_at' => now()->addDays($daysUntilStart),
            'registration_deadline' => now()->addDays($daysUntilStart - 2),
            'quota' => fake()->randomElement([30, 50, 100]),
            'poster' => 'webinars/contoh-poster.jpg',
        ];
    }

    public function past(): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_at' => now()->subDays(3),
            'registration_deadline' => now()->subDays(5),
        ]);
    }
}
