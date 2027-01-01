<?php

namespace App\Http\Controllers\Admin;

use App\Enums\QuestionDifficulty;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreQuestionRequest;
use App\Models\Question;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class QuestionController extends Controller
{
    private const PER_PAGE = 20;

    /**
     * List the questions, optionally filtered by type, difficulty and category.
     * The "edit" parameter opens one of them in the form.
     */
    public function index(Request $request): View|RedirectResponse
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

        $questions = Question::query()
            ->when($filters['type'] !== '', fn (Builder $query) => $query->where('type', $filters['type']))
            ->when($filters['difficulty'] !== '', fn (Builder $query) => $query->where('difficulty', $filters['difficulty']))
            ->when($filters['category'] !== '', fn (Builder $query) => $query->where('contents->category', $filters['category']))
            ->orderBy('id')
            ->paginate(self::PER_PAGE)
            ->withQueryString()
            ->appends('edit', null);

        if ($questions->currentPage() > $questions->lastPage()) {
            $request->session()->reflash();

            return redirect($questions->url($questions->lastPage()));
        }

        return view('pages::admin.questions', [
            'editing' => $request->filled('edit') ? Question::query()->findOrFail($request->integer('edit')) : null,
            'filters' => $filters,
            'types' => Question::query()->distinct()->orderBy('type')->pluck('type'),
            'categories' => Question::query()->select('contents->category as category')->distinct()->orderBy('category')->pluck('category')->filter(),
            'questions' => $questions,
        ]);
    }

    /**
     * Store a new question, then show the last page of the list, where it appears.
     */
    public function store(StoreQuestionRequest $request): RedirectResponse
    {
        Question::create($request->toAttributes());

        return redirect()
            ->route('admin.questions', ['page' => (int) ceil(Question::count() / self::PER_PAGE)])
            ->with('status', __('Question saved.'));
    }

    /**
     * Update a question, then show the same place in the list.
     */
    public function update(StoreQuestionRequest $request, Question $question): RedirectResponse
    {
        $question->update($request->toAttributes());

        return $this->backToList($request)->with('status', __('Question updated.'));
    }

    /**
     * Delete a question for good.
     */
    public function destroy(Request $request, Question $question): RedirectResponse
    {
        $question->delete();

        return $this->backToList($request)->with('status', __('Question deleted.'));
    }

    /**
     * Keep the filters and the page, which the forms pass in the query string.
     */
    private function backToList(Request $request): RedirectResponse
    {
        return redirect()->route('admin.questions', Arr::only($request->query(), ['type', 'difficulty', 'category', 'page']));
    }
}
