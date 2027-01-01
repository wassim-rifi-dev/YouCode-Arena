<?php

namespace Database\Factories;

use App\Models\Character;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Character>
 */
class CharacterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => fake()->unique()->randomLetter(),
            'name' => fake()->firstName(),
            'power' => fake()->numberBetween(10, 50),
            'health' => fake()->numberBetween(80, 150),
            'defense' => fake()->numberBetween(5, 30),
        ];
    }
}
