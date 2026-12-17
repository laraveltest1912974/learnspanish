<?php

namespace Database\Factories;

use App\Models\Story;
use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Story>
 */
class StoryFactory extends Factory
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
            'title_es' => 'Cuento '.fake()->unique()->numberBetween(1, 100000),
            'title_sr' => 'Priča '.fake()->unique()->numberBetween(1, 100000),
            'tokens' => [
                ['t' => 'Esto', 'sr' => 'ovo je'],
                ['t' => ' '],
                ['t' => 'casa', 'sr' => 'kuća'],
                ['t' => '.'],
            ],
        ];
    }
}
