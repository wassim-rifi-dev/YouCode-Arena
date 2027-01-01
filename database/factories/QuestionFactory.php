<?php

namespace Database\Factories;

use App\Enums\QuestionDifficulty;
use App\Models\Question;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => 'QCM',
            'difficulty' => fake()->randomElement(QuestionDifficulty::cases()),
            'contents' => [
                'question' => Str::replaceEnd('.', ' ?', fake()->sentence()),
                'choices' => fake()->words(4),
                'answer' => 0,
            ],
        ];
    }

    /**
     * Indicate that the question is answered by true or false.
     */
    public function trueFalse(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'True/False',
            'contents' => [
                'question' => Str::replaceEnd('.', ' ?', fake()->sentence()),
                'answer' => fake()->boolean(),
            ],
        ]);
    }
}
