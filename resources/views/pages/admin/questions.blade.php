<x-layouts::admin :title="__('Questions')">
    <div class="flex justify-end">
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
                    <tr>
                        <td class="px-4 py-3 text-zinc-500">{{ $question->id }}</td>
                        <th scope="row" class="min-w-64 px-4 py-3 text-start font-semibold">{{ data_get($question->contents, 'question.'.app()->getLocale()) }}</th>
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

    <x-admin.question-dialog />
</x-layouts::admin>
