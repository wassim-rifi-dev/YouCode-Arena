<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Question;
use Illuminate\Contracts\View\View;

class QuestionController extends Controller
{
    /**
     * List the questions.
     */
    public function index(): View
    {
        return view('pages::admin.questions', [
            'questions' => Question::query()->orderBy('id')->paginate(20),
        ]);
    }
}
