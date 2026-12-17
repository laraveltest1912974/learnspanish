<?php

namespace Database\Factories;

use App\Models\Topic;
use App\Models\Word;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Word>
 */
class WordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'topic_id' => Topic::factory(),
            'spanish' => 'palabra'.fake()->unique()->numberBetween(1, 100000),
            'serbian' => 'pojam'.fake()->unique()->numberBetween(1, 100000),
            'position' => fake()->numberBetween(1, 100),
        ];
    }
}
