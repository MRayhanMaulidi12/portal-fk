<?php

namespace Database\Factories;

use App\Models\StudyProgram;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StudyProgram>
 */
class StudyProgramFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->words(3, true),
            'slug' => fake()->unique()->slug(4),
            'degree' => fake()->randomElement(['S1', 'S2', 'S3', 'Profesi']),
            'description' => fake()->paragraphs(2, true),
        ];
    }
}
