<?php

namespace Database\Factories;

use App\Models\Topic;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Topic>
 */
class TopicFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $slug = fake()->unique()->slug(2);

        return [
            'slug' => $slug,
            'name_es' => 'Tema '.fake()->unique()->numberBetween(1, 100000),
            'name_sr' => ucfirst(fake()->unique()->word()),
            'description' => fake()->sentence(),
            'thumbnail' => "images/topics/{$slug}.svg",
            'position' => fake()->numberBetween(1, 100),
        ];
    }
}
