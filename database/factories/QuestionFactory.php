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
                'category' => $this->category(),
                'question' => $this->translated(Str::replaceEnd('.', ' ?', fake()->sentence())),
                'options' => array_map(
                    fn (string $id): array => ['id' => $id, 'text' => $this->translated(fake()->word())],
                    ['A', 'B', 'C', 'D'],
                ),
                'answer' => fake()->randomElement(['A', 'B', 'C', 'D']),
            ],
        ];
    }

    /**
     * Indicate that the question is answered by true or false.
     */
    public function trueFalse(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => 'TRUE_FALSE',
            'contents' => [
                'category' => $this->category(),
                'question' => $this->translated(fake()->sentence()),
                'answer' => fake()->boolean(),
            ],
        ]);
    }

    /**
     * Pick one of the question categories.
     */
    private function category(): string
    {
        return fake()->randomElement(['html', 'css', 'js', 'php', 'sql', 'git']);
    }

    /**
     * Repeat a text for every supported language.
     *
     * @return array{ar: string, fr: string, en: string}
     */
    private function translated(string $text): array
    {
        return ['ar' => $text, 'fr' => $text, 'en' => $text];
    }
}
