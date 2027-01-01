@php
    $questions = [
        ['id' => 1, 'type' => 'QCM', 'difficulty' => 'easy', 'category' => 'css', 'text' => ['ar' => 'أي خاصية تضيف مسافة داخل العنصر بين المحتوى والحدود؟', 'fr' => 'Quelle propriété ajoute de l\'espace à l\'intérieur, entre le contenu et la bordure ?', 'en' => 'Which property adds space inside an element, between content and border?']],
        ['id' => 2, 'type' => 'CODE_OUTPUT', 'difficulty' => 'hard', 'category' => 'js', 'text' => ['ar' => 'ماذا يطبع هذا الكود؟', 'fr' => 'Qu\'affiche ce code ?', 'en' => 'What does this code print?']],
        ['id' => 5, 'type' => 'TRUE_FALSE', 'difficulty' => 'easy', 'category' => 'ai', 'text' => ['ar' => 'قد يعطي مساعد الذكاء الاصطناعي إجابة خاطئة بكل ثقة.', 'fr' => 'Un assistant IA peut donner une réponse fausse avec assurance.', 'en' => 'An AI assistant can give a wrong answer with confidence.']],
        ['id' => 6, 'type' => 'FILL_BLANK', 'difficulty' => 'medium', 'category' => 'git', 'text' => ['ar' => 'ما اسم الملف الذي يحدد الملفات التي يجب أن يتجاهلها Git؟', 'fr' => 'Quel fichier liste les fichiers que Git ne doit pas suivre ?', 'en' => 'Which file lists the files Git must not track?']],
        ['id' => 7, 'type' => 'ORDERING', 'difficulty' => 'medium', 'category' => 'html', 'text' => ['ar' => 'رتّب أجزاء مستند HTML من الأعلى إلى الأسفل.', 'fr' => 'Remettez ces parties d\'un document HTML dans l\'ordre, de haut en bas.', 'en' => 'Put these parts of an HTML document in order, from top to bottom.']],
    ];
@endphp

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
                @foreach ($questions as $question)
                    <tr>
                        <td class="px-4 py-3 text-zinc-500">{{ $question['id'] }}</td>
                        <th scope="row" class="min-w-64 px-4 py-3 text-start font-semibold">{{ $question['text'][app()->getLocale()] }}</th>
                        <td class="px-4 py-3 text-sm" dir="ltr">{{ $question['type'] }}</td>
                        <td class="px-4 py-3">
                            <span @class([
                                'px-2 py-1 text-sm font-semibold',
                                'bg-[#d9f2d9]' => $question['difficulty'] === 'easy',
                                'bg-[#ffd03f]' => $question['difficulty'] === 'medium',
                                'bg-[#f8d0d0]' => $question['difficulty'] === 'hard',
                            ])>{{ __(ucfirst($question['difficulty'])) }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $question['category'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <x-admin.question-dialog />
</x-layouts::admin>
