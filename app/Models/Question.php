<?php

namespace App\Models;

use App\Enums\QuestionDifficulty;
use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $type
 * @property QuestionDifficulty $difficulty
 * @property array<string, mixed> $contents
 */
#[Fillable(['type', 'difficulty', 'contents'])]
class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory;

    public $timestamps = false;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'difficulty' => QuestionDifficulty::class,
            'contents' => 'array',
        ];
    }
}
