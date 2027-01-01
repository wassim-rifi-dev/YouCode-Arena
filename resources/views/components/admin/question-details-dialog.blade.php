@props(['question', 'number'])

@php
    $contents = $question->contents;
    $languages = ['ar' => 'rtl', 'fr' => 'ltr', 'en' => 'ltr'];
    $answer = $contents['answer'] ?? null;
    $items = collect($contents['items'] ?? [])->keyBy('id');
    $right = collect($contents['right'] ?? [])->keyBy('id');
@endphp

<dialog
    id="question-{{ $question->id }}"
    aria-labelledby="question-{{ $question->id }}-title"
    class="m-auto max-h-[calc(100svh-2rem)] w-[min(40rem,calc(100%-2rem))] border-2 border-[#0d2343] bg-white text-start text-[#0d2343] scheme-light backdrop:bg-black/60"
    onclick="if (event.target === this) this.close()"
>
    <div class="flex items-center justify-between gap-4 border-b-[6px] border-[#ffd03f] bg-[#0d2343] p-4 text-white">
        <h2 id="question-{{ $question->id }}-title" class="font-arena-display text-3xl leading-none font-extrabold">{{ __('Question') }} #{{ $number }}</h2>

        <form method="dialog">
            <button type="submit" class="flex size-11 cursor-pointer items-center justify-center text-2xl hover:bg-white/10" aria-label="{{ __('Close') }}">&times;</button>
        </form>
    </div>

    <dl class="grid grid-cols-3 gap-px bg-[#dbe3ec]">
        @foreach ([__('Type') => $question->type, __('Difficulty') => __($question->difficulty->name), __('Category') => $contents['category'] ?? '—'] as $label => $value)
            <div class="bg-white px-4 py-2">
                <dt class="text-sm text-zinc-500">{{ $label }}</dt>
                <dd class="font-bold break-words">{{ $value }}</dd>
            </div>
        @endforeach
    </dl>

    <div class="flex flex-col gap-5 border-t border-[#dbe3ec] p-4">
        <section class="flex flex-col gap-1">
            <h3 class="font-bold">{{ __('Question') }}</h3>
            @foreach ($languages as $language => $direction)
                <p dir="{{ $direction }}" lang="{{ $language }}">{{ data_get($contents, "question.$language") }}</p>
            @endforeach
        </section>

        @isset($contents['code'])
            <section class="flex flex-col gap-1">
                <h3 class="font-bold">{{ __('Code') }} ({{ data_get($contents, 'code.language') }})</h3>
                <pre dir="ltr" class="overflow-x-auto bg-[#0d2343] p-3 text-start font-mono text-sm text-white">{{ data_get($contents, 'code.snippet') }}</pre>
            </section>
        @endisset

        @isset($contents['options'])
            <section class="flex flex-col gap-2">
                <h3 class="font-bold">{{ __('Options') }}</h3>
                @foreach ($contents['options'] as $option)
                    @php($isCorrect = in_array($option['id'], (array) $answer, true))

                    <div @class(['flex gap-3 border-2 p-3', 'border-green-700 bg-green-50' => $isCorrect, 'border-[#dbe3ec]' => ! $isCorrect])>
                        <span class="font-bold">{{ $option['id'] }}</span>
                        <div class="min-w-0 flex-1 break-words">
                            @foreach ($languages as $language => $direction)
                                <p dir="{{ $direction }}" lang="{{ $language }}">{{ data_get($option, "text.$language") }}</p>
                            @endforeach
                        </div>
                        @if ($isCorrect)
                            <span class="text-sm font-semibold text-green-800">{{ __('Correct answer') }}</span>
                        @endif
                    </div>
                @endforeach
            </section>
        @endisset

        @if (is_bool($answer))
            <section class="flex flex-col gap-1">
                <h3 class="font-bold">{{ __('Correct answer') }}</h3>
                <p class="font-semibold text-green-800">{{ $answer ? __('True') : __('False') }}</p>
            </section>
        @endif

        @if ($question->type === 'FILL_BLANK')
            <section class="flex flex-col gap-1">
                <h3 class="font-bold">{{ __('Accepted answers') }}</h3>
                <ul class="flex flex-wrap gap-2" dir="ltr">
                    @foreach ((array) $answer as $accepted)
                        <li class="border-2 border-green-700 bg-green-50 px-3 py-1 font-mono">{{ $accepted }}</li>
                    @endforeach
                </ul>
            </section>
        @endif

        @if ($items->isNotEmpty())
            <section class="flex flex-col gap-2">
                <h3 class="font-bold">{{ __('Items in the correct order') }}</h3>
                <ol class="flex flex-col gap-2">
                    @foreach ((array) $answer as $id)
                        <li class="flex gap-3 border-2 border-[#dbe3ec] p-3">
                            <span class="font-bold">{{ $loop->iteration }}</span>
                            <div class="min-w-0 flex-1 break-words">
                                @foreach ($languages as $language => $direction)
                                    <p dir="{{ $direction }}" lang="{{ $language }}">{{ data_get($items->get($id), "text.$language") }}</p>
                                @endforeach
                            </div>
                        </li>
                    @endforeach
                </ol>
            </section>
        @endif

        @isset($contents['left'])
            <section class="flex flex-col gap-2">
                <h3 class="font-bold">{{ __('Matching pairs') }}</h3>
                @foreach ($contents['left'] as $leftItem)
                    <div class="grid grid-cols-2 gap-3 border-2 border-[#dbe3ec] p-3">
                        @foreach ([$leftItem, $right->get(data_get($answer, $leftItem['id']))] as $side)
                            <div class="min-w-0 break-words">
                                @foreach ($languages as $language => $direction)
                                    <p dir="{{ $direction }}" lang="{{ $language }}">{{ data_get($side, "text.$language") }}</p>
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </section>
        @endisset
    </div>

    <div class="flex justify-end gap-2 border-t border-[#dbe3ec] p-4">
        <form
            method="POST"
            action="{{ route('admin.questions.destroy', ['question' => $question] + request()->except('edit')) }}"
            onsubmit="return confirm({{ Js::from(__('Delete this question? This cannot be undone.')) }})"
        >
            @csrf
            @method('DELETE')
            <button type="submit" class="min-h-11 cursor-pointer border-2 border-red-700 px-5 font-bold text-red-700 hover:bg-red-50">{{ __('Delete') }}</button>
        </form>

        <a href="{{ request()->fullUrlWithQuery(['edit' => $question->id]) }}" class="flex min-h-11 items-center bg-[#0d2343] px-5 font-bold text-white hover:bg-[#1e68a8]">{{ __('Edit') }}</a>
    </div>
</dialog>
