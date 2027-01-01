<?php

namespace Database\Factories;

use App\Models\Character;
use App\Models\User;
use App\Models\UserCharacter;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<UserCharacter>
 */
class UserCharacterFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'character_id' => Character::factory(),
            'power' => fake()->numberBetween(10, 50),
            'health' => fake()->numberBetween(80, 150),
            'defense' => fake()->numberBetween(5, 30),
        ];
    }
}
