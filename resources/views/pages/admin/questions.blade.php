<x-layouts::admin :title="__('Questions')">
    @if (session('status'))
        <p role="status" class="border-2 border-green-700 bg-green-50 px-4 py-3 font-semibold text-green-800">{{ session('status') }}</p>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" action="{{ route('admin.questions') }}" role="search" class="flex flex-wrap items-center gap-2">
            @php($select = 'min-h-11 border-2 border-[#0d2343] bg-white px-3 scheme-light focus-visible:outline-4 focus-visible:outline-[#ffd03f]')

            <select name="type" onchange="this.form.requestSubmit()" aria-label="{{ __('Type') }}" class="{{ $select }}">
                <option value="">{{ __('All types') }}</option>
                @foreach ($types as $type)
                    <option value="{{ $type }}" @selected($filters['type'] === $type)>{{ $type }}</option>
                @endforeach
            </select>

            <select name="difficulty" onchange="this.form.requestSubmit()" aria-label="{{ __('Difficulty') }}" class="{{ $select }}">
                <option value="">{{ __('All difficulties') }}</option>
                @foreach (\App\Enums\QuestionDifficulty::cases() as $difficulty)
                    <option value="{{ $difficulty->value }}" @selected($filters['difficulty'] === $difficulty->value)>{{ __($difficulty->name) }}</option>
                @endforeach
            </select>

            <select name="category" onchange="this.form.requestSubmit()" aria-label="{{ __('Category') }}" class="{{ $select }}">
                <option value="">{{ __('All categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                @endforeach
            </select>

            @if (array_filter($filters))
                <a href="{{ route('admin.questions') }}" class="px-2 font-semibold underline underline-offset-4">{{ __('Clear') }}</a>
            @endif

            <span class="px-2 text-sm text-zinc-500">{{ __(':count questions', ['count' => $questions->total()]) }}</span>
        </form>
        <button
            type="button"
            class="min-h-11 cursor-pointer bg-[#0d2343] px-5 font-bold text-white hover:bg-[#1e68a8] focus-visible:outline-4 focus-visible:outline-[#ffd03f]"
            aria-haspopup="dialog"
            onclick="document.getElementById('new-question').showModal()"
        >+ {{ __('New question') }}</button>
    </div>

    <div class="overflow-x-auto border-2 border-[#0d2343] bg-white">
        <table class="w-full text-start">
            <thead class="bg-[#0d2343] text-sm text-white">
                <tr>
                    @foreach (['#', __('Question'), __('Type'), __('Difficulty'), __('Category')] as $heading)
                        <th scope="col" class="px-4 py-3 text-start font-semibold">{{ $heading }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-[#dbe3ec]">
                @forelse ($questions as $question)
                    <tr class="cursor-pointer hover:bg-[#f5f8fc]" onclick="document.getElementById('question-{{ $question->id }}').showModal()">
                        <td class="px-4 py-3 text-zinc-500">{{ $questions->firstItem() + $loop->index }}</td>
                        <th scope="row" class="min-w-64 px-4 py-3 text-start font-semibold">
                            <button type="button" class="cursor-pointer text-start font-semibold focus-visible:outline-4 focus-visible:outline-[#ffd03f]" aria-haspopup="dialog">{{ data_get($question->contents, 'question.'.app()->getLocale()) }}</button>
                        </th>
                        <td class="px-4 py-3 text-sm" dir="ltr">{{ $question->type }}</td>
                        <td class="px-4 py-3">
                            <span @class([
                                'px-2 py-1 text-sm font-semibold',
                                'bg-[#d9f2d9]' => $question->difficulty === \App\Enums\QuestionDifficulty::Easy,
                                'bg-[#ffd03f]' => $question->difficulty === \App\Enums\QuestionDifficulty::Medium,
                                'bg-[#f8d0d0]' => $question->difficulty === \App\Enums\QuestionDifficulty::Hard,
                            ])>{{ __($question->difficulty->name) }}</span>
                        </td>
                        <td class="px-4 py-3">{{ data_get($question->contents, 'category') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-center">{{ __('No question found.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $questions->links() }}

    @foreach ($questions as $question)
        <x-admin.question-details-dialog :question="$question" :number="$questions->firstItem() + $loop->index" />
    @endforeach

    <x-admin.question-dialog />

    @if ($editing)
        <x-admin.question-dialog :question="$editing" />
    @endif
</x-layouts::admin>
