<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuestionDifficulty;
use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    /**
     * List the questions, optionally filtered by type, difficulty and category.
     */
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'type' => ['nullable', 'string', 'max:255'],
            'difficulty' => ['nullable', Rule::enum(QuestionDifficulty::class)],
            'category' => ['nullable', 'string', 'max:255'],
        ]);

        $filters = [
            'type' => (string) ($validated['type'] ?? ''),
            'difficulty' => (string) ($validated['difficulty'] ?? ''),
            'category' => (string) ($validated['category'] ?? ''),
        ];

        return view('pages::admin.questions', [
            'filters' => $filters,
            'types' => Question::query()->distinct()->orderBy('type')->pluck('type'),
            'categories' => Question::query()->select('contents->category as category')->distinct()->orderBy('category')->pluck('category')->filter(),
            'questions' => Question::query()
                ->when($filters['type'] !== '', fn (Builder $query) => $query->where('type', $filters['type']))
                ->when($filters['difficulty'] !== '', fn (Builder $query) => $query->where('difficulty', $filters['difficulty']))
                ->when($filters['category'] !== '', fn (Builder $query) => $query->where('contents->category', $filters['category']))
                ->orderBy('id')
                ->paginate(20)
                ->withQueryString(),
        ]);
    }
}
