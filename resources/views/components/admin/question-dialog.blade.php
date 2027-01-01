@props(['question' => null])

@php
    $id = $question ? 'edit-question' : 'new-question';
    $key = (string) ($question?->id ?? 'new');
    // Only the form that failed gets the typed values back.
    $active = $errors->question->any() && old('_question') === $key;
    $saved = $question ? \App\Http\Requests\Admin\StoreQuestionRequest::formValues($question) : [];
    $fill = fn (string $name, mixed $default = null): mixed => $active ? old($name, $default) : data_get($saved, $name, $default);

    $field = 'min-h-11 w-full border-2 border-[#0d2343] bg-white px-3 font-normal focus-visible:outline-4 focus-visible:outline-[#ffd03f]';
    $languages = ['ar' => 'rtl', 'fr' => 'ltr', 'en' => 'ltr'];
@endphp

<dialog
    id="{{ $id }}"
    aria-labelledby="{{ $id }}-title"
    class="m-auto max-h-[calc(100svh-2rem)] w-[min(48rem,calc(100%-2rem))] border-2 border-[#0d2343] bg-white text-[#0d2343] scheme-light backdrop:bg-black/60"
>
    <div class="flex items-center justify-between gap-4 border-b-[6px] border-[#ffd03f] bg-[#0d2343] p-4 text-white">
        <h2 id="{{ $id }}-title" class="font-arena-display text-3xl leading-none font-extrabold">{{ $question ? __('Edit question') : __('New question') }}</h2>

        <form method="dialog">
            <button type="submit" class="flex size-11 cursor-pointer items-center justify-center text-2xl hover:bg-white/10" aria-label="{{ __('Close') }}">&times;</button>
        </form>
    </div>

    <form method="POST" action="{{ $question ? route('admin.questions.update', ['question' => $question] + request()->except('edit')) : route('admin.questions.store') }}" class="flex flex-col gap-5 p-4">
        @csrf
        <input type="hidden" name="_question" value="{{ $key }}">

        @if ($question)
            @method('PUT')
        @endif

        @if ($active)
            <ul role="alert" class="border-2 border-red-700 bg-red-50 px-4 py-2 text-sm text-red-800">
                @foreach ($errors->question->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        @endif

        <div class="grid gap-3 sm:grid-cols-3">
            <label class="flex flex-col gap-1 font-semibold">
                {{ __('Type') }}
                <select
                    name="type"
                    class="{{ $field }}"
                    onchange="this.form.querySelectorAll('[data-types]').forEach((element) => element.hidden = ! element.dataset.types.split(' ').includes(this.value))"
                >
                    @foreach (\App\Http\Requests\Admin\StoreQuestionRequest::TYPES as $type)
                        <option value="{{ $type }}" @selected($fill('type') === $type)>{{ $type }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1 font-semibold">
                {{ __('Difficulty') }}
                <select name="difficulty" class="{{ $field }}">
                    @foreach (\App\Enums\QuestionDifficulty::cases() as $difficulty)
                        <option value="{{ $difficulty->value }}" @selected($fill('difficulty') === $difficulty->value)>{{ __($difficulty->name) }}</option>
                    @endforeach
                </select>
            </label>

            <label class="flex flex-col gap-1 font-semibold">
                {{ __('Category') }}
                <input type="text" name="category" value="{{ $fill('category') }}" required maxlength="50" placeholder="html, css, js..." class="{{ $field }}">
            </label>
        </div>

        <fieldset class="flex flex-col gap-2">
            <legend class="mb-2 font-bold">{{ __('Question') }}</legend>
            @foreach ($languages as $language => $direction)
                <input type="text" name="question[{{ $language }}]" value="{{ $fill("question.$language") }}" dir="{{ $direction }}" placeholder="{{ strtoupper($language) }}" aria-label="{{ __('Question') }} {{ strtoupper($language) }}" class="{{ $field }}">
            @endforeach
        </fieldset>

        <div class="flex flex-col gap-2">
            <label class="flex flex-col gap-1 font-semibold">
                {{ __('Code (optional)') }}
                <textarea name="code" rows="3" dir="ltr" class="{{ $field }} py-2 font-mono text-sm">{{ $fill('code') }}</textarea>
            </label>
            <select name="code_language" aria-label="{{ __('Code language') }}" class="{{ $field }} sm:max-w-60">
                <option value="">{{ __('Code language') }}</option>
                @foreach (\App\Http\Requests\Admin\StoreQuestionRequest::CODE_LANGUAGES as $codeLanguage)
                    <option value="{{ $codeLanguage }}" @selected($fill('code_language') === $codeLanguage)>{{ $codeLanguage }}</option>
                @endforeach
            </select>
        </div>

        <fieldset data-types="QCM QCM_MULTIPLE CODE_OUTPUT FIND_ERROR" class="flex flex-col gap-3">
            <legend class="mb-2 font-bold">{{ __('Options') }}</legend>
            @foreach (['A', 'B', 'C', 'D', 'E'] as $option)
                <div @if ($option === 'E') data-types="QCM_MULTIPLE" hidden @endif class="flex items-start gap-3">
                    <label class="flex min-h-11 w-12 shrink-0 cursor-pointer items-center gap-2 font-bold" title="{{ __('Correct answer') }}">
                        <input type="radio" name="answer" value="{{ $option }}" @checked($fill('answer') === $option) data-types="QCM CODE_OUTPUT FIND_ERROR" class="size-5 accent-[#1e68a8]">
                        <input type="checkbox" name="answers[]" value="{{ $option }}" @checked(in_array($option, (array) $fill('answers', []), true)) data-types="QCM_MULTIPLE" hidden class="size-5 accent-[#1e68a8]">
                        {{ $option }}
                    </label>
                    <div class="grid flex-1 gap-2 sm:grid-cols-3">
                        @foreach ($languages as $language => $direction)
                            <input type="text" name="options[{{ $option }}][{{ $language }}]" value="{{ $fill("options.$option.$language") }}" dir="{{ $direction }}" placeholder="{{ strtoupper($language) }}" aria-label="{{ $option }} {{ strtoupper($language) }}" class="{{ $field }}">
                        @endforeach
                    </div>
                </div>
            @endforeach
        </fieldset>

        <fieldset data-types="TRUE_FALSE" hidden>
            <legend class="mb-2 font-bold">{{ __('Correct answer') }}</legend>
            <div class="flex gap-6">
                @foreach (['true' => __('True'), 'false' => __('False')] as $value => $label)
                    <label class="flex min-h-11 cursor-pointer items-center gap-2 font-semibold">
                        <input type="radio" name="boolean_answer" value="{{ $value }}" @checked($fill('boolean_answer') === $value) class="size-5 accent-[#1e68a8]">
                        {{ $label }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        <label data-types="FILL_BLANK" hidden class="flex flex-col gap-1 font-semibold">
            {{ __('Accepted answers (one per line)') }}
            <textarea name="accepted_answers" rows="3" dir="ltr" class="{{ $field }} py-2">{{ $fill('accepted_answers') }}</textarea>
        </label>

        <fieldset data-types="ORDERING" hidden class="flex flex-col gap-2">
            <legend class="mb-2 font-bold">{{ __('Items in the correct order') }}</legend>
            @foreach (range(1, \App\Http\Requests\Admin\StoreQuestionRequest::ORDERING_ROWS) as $position)
                <div class="flex items-start gap-3">
                    <span class="flex min-h-11 w-12 shrink-0 items-center font-bold">{{ $position }}</span>
                    <div class="grid flex-1 gap-2 sm:grid-cols-3">
                        @foreach ($languages as $language => $direction)
                            <input type="text" name="items[{{ $position }}][{{ $language }}]" value="{{ $fill("items.$position.$language") }}" dir="{{ $direction }}" placeholder="{{ strtoupper($language) }}" aria-label="{{ $position }} {{ strtoupper($language) }}" class="{{ $field }}">
                        @endforeach
                    </div>
                </div>
            @endforeach
        </fieldset>

        <fieldset data-types="MATCHING" hidden class="flex flex-col gap-4">
            <legend class="mb-2 font-bold">{{ __('Matching pairs') }}</legend>
            @foreach (range(1, \App\Http\Requests\Admin\StoreQuestionRequest::MATCHING_ROWS) as $pair)
                <div class="flex items-start gap-3">
                    <span class="flex min-h-11 w-12 shrink-0 items-center font-bold">{{ $pair }}</span>
                    <div class="flex flex-1 flex-col gap-2">
                        @foreach (['left' => __('Left'), 'right' => __('Right')] as $side => $sideLabel)
                            <div class="grid gap-2 sm:grid-cols-3">
                                @foreach ($languages as $language => $direction)
                                    <input type="text" name="pairs[{{ $pair }}][{{ $side }}][{{ $language }}]" value="{{ $fill("pairs.$pair.$side.$language") }}" dir="{{ $direction }}" placeholder="{{ $sideLabel }} {{ strtoupper($language) }}" aria-label="{{ $pair }} {{ $sideLabel }} {{ strtoupper($language) }}" class="{{ $field }}">
                                @endforeach
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </fieldset>

        <div class="flex justify-end gap-2">
            <button type="button" class="min-h-11 cursor-pointer border-2 border-[#0d2343] px-5 font-bold hover:bg-[#eef1f6]" onclick="this.closest('dialog').close()">{{ __('Cancel') }}</button>
            <button type="submit" class="min-h-11 cursor-pointer bg-[#0d2343] px-5 font-bold text-white hover:bg-[#1e68a8]">{{ __('Save') }}</button>
        </div>
    </form>
</dialog>

@if ($active || $question)
    <script>
        document.getElementById('{{ $id }}').showModal();
        document.querySelector('#{{ $id }} [name=type]').dispatchEvent(new Event('change'));
        @if ($question)
            document.getElementById('{{ $id }}').addEventListener('close', () => {
                const url = new URL(window.location.href);
                url.searchParams.delete('edit');
                history.replaceState(null, '', url);
            });
        @endif
    </script>
@endif
