<?php

namespace Database\Seeders;

use App\Models\Question;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class QuestionSeeder extends Seeder
{
    /**
     * Seed the duel questions from the JSON file, updating the ones already stored.
     */
    public function run(): void
    {
        /** @var list<array{id: int, type: string, difficulty: string, contents: array<string, mixed>}> $questions */
        $questions = File::json(database_path('seeders/data/questions.json'), JSON_THROW_ON_ERROR);

        $rows = collect($questions)->map(fn (array $question): array => [
            'id' => $question['id'],
            'type' => $question['type'],
            'difficulty' => $question['difficulty'],
            'contents' => json_encode($question['contents'], JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
        ]);

        foreach ($rows->chunk(100) as $chunk) {
            Question::query()->upsert($chunk->values()->all(), uniqueBy: ['id'], update: ['type', 'difficulty', 'contents']);
        }
    }
}
