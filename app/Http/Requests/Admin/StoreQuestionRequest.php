<?php

namespace App\Http\Requests\Admin;

use App\Enums\QuestionDifficulty;
use App\Models\Question;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

class StoreQuestionRequest extends FormRequest
{
    public const TYPES = ['QCM', 'QCM_MULTIPLE', 'TRUE_FALSE', 'CODE_OUTPUT', 'FIND_ERROR', 'FILL_BLANK', 'ORDERING', 'MATCHING'];

    public const CODE_LANGUAGES = ['js', 'php', 'html', 'css', 'sql'];

    public const ORDERING_ROWS = 6;

    public const MATCHING_ROWS = 4;

    private const LANGUAGES = ['ar', 'fr', 'en'];

    /**
     * Kept apart from the errors of the list filters, so that only a failed creation reopens the popup.
     *
     * @var string
     */
    protected $errorBag = 'question';

    /**
     * Turn a stored question back into the values of the form, to edit it.
     *
     * @return array<string, mixed>
     */
    public static function formValues(Question $question): array
    {
        $contents = $question->contents;
        $answer = $contents['answer'] ?? null;

        $values = [
            'type' => $question->type,
            'difficulty' => $question->difficulty->value,
            'category' => $contents['category'] ?? '',
            'question' => $contents['question'] ?? [],
            'code' => data_get($contents, 'code.snippet', ''),
            'code_language' => data_get($contents, 'code.language', ''),
        ];

        $options = self::textsById($contents['options'] ?? []);
        $items = self::textsById($contents['items'] ?? []);
        $left = self::textsById($contents['left'] ?? []);
        $right = self::textsById($contents['right'] ?? []);

        $rows = [];

        if ($question->type === 'ORDERING') {
            foreach (array_values((array) $answer) as $index => $id) {
                $rows[$index + 1] = $items[$id] ?? [];
            }
        }

        if ($question->type === 'MATCHING') {
            $row = 1;

            foreach ($left as $id => $text) {
                $rows[$row++] = ['left' => $text, 'right' => $right[data_get($answer, (string) $id)] ?? []];
            }
        }

        return $values + match ($question->type) {
            'QCM', 'CODE_OUTPUT', 'FIND_ERROR' => ['options' => $options, 'answer' => $answer],
            'QCM_MULTIPLE' => ['options' => $options, 'answers' => $answer],
            'TRUE_FALSE' => ['boolean_answer' => $answer ? 'true' : 'false'],
            'FILL_BLANK' => ['accepted_answers' => implode("\n", (array) $answer)],
            'ORDERING' => ['items' => $rows],
            'MATCHING' => ['pairs' => $rows],
            default => [],
        };
    }

    /**
     * @param  array<int, array{id: string, text: array<string, string>}>  $entries
     * @return array<int|string, array<string, string>>
     */
    private static function textsById(array $entries): array
    {
        return array_column($entries, 'text', 'id');
    }

    /**
     * Get the validation rules, which depend on the type of the question.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'type' => ['required', Rule::in(self::TYPES)],
            'difficulty' => ['required', Rule::enum(QuestionDifficulty::class)],
            'category' => ['required', 'string', 'max:50'],
            'code' => ['nullable', 'string', 'max:5000'],
            'code_language' => ['nullable', 'required_with:code', Rule::in(self::CODE_LANGUAGES)],
        ];

        foreach (self::LANGUAGES as $language) {
            $rules["question.{$language}"] = ['required', 'string', 'max:1000'];
        }

        return $rules + match ($this->input('type')) {
            'QCM', 'CODE_OUTPUT', 'FIND_ERROR' => $this->optionRules(['A', 'B', 'C', 'D'], []) + [
                'answer' => ['required', Rule::in(['A', 'B', 'C', 'D'])],
            ],
            'QCM_MULTIPLE' => $this->optionRules(['A', 'B', 'C', 'D'], ['E']) + [
                'answers' => ['required', 'array'],
                'answers.*' => [Rule::in($this->filled('options.E.fr') ? ['A', 'B', 'C', 'D', 'E'] : ['A', 'B', 'C', 'D'])],
            ],
            'TRUE_FALSE' => ['boolean_answer' => ['required', Rule::in(['true', 'false'])]],
            'FILL_BLANK' => ['accepted_answers' => ['required', 'string', 'max:1000']],
            'ORDERING' => $this->rowRules('items', self::ORDERING_ROWS, ['']),
            'MATCHING' => $this->rowRules('pairs', self::MATCHING_ROWS, ['left.', 'right.']),
            default => [],
        };
    }

    /**
     * Get the readable names of the fields.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        $attributes = [
            'type' => __('Type'),
            'difficulty' => __('Difficulty'),
            'category' => __('Category'),
            'code' => __('Code (optional)'),
            'code_language' => __('Code language'),
            'answer' => __('Correct answer'),
            'answers' => __('Correct answer'),
            'boolean_answer' => __('Correct answer'),
            'accepted_answers' => __('Accepted answers (one per line)'),
        ];

        foreach (self::LANGUAGES as $language) {
            $suffix = strtoupper($language);
            $attributes["question.{$language}"] = __('Question')." {$suffix}";

            foreach (['A', 'B', 'C', 'D', 'E'] as $option) {
                $attributes["options.{$option}.{$language}"] = __('Options')." {$option} {$suffix}";
            }

            for ($row = 1; $row <= self::ORDERING_ROWS; $row++) {
                $attributes["items.{$row}.{$language}"] = __('Items in the correct order')." {$row} {$suffix}";
            }

            for ($row = 1; $row <= self::MATCHING_ROWS; $row++) {
                $attributes["pairs.{$row}.left.{$language}"] = __('Left')." {$row} {$suffix}";
                $attributes["pairs.{$row}.right.{$language}"] = __('Right')." {$row} {$suffix}";
            }
        }

        return $attributes;
    }

    /**
     * Get the translated error messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => __('The :attribute field is required.'),
            'required_with' => __('The :attribute field is required.'),
            'in' => __('The selected :attribute is invalid.'),
        ];
    }

    /**
     * Build the attributes of the question, with contents shaped like the seeded ones.
     *
     * @return array{type: string, difficulty: string, contents: array<string, mixed>}
     */
    public function toAttributes(): array
    {
        $type = $this->string('type')->value();

        $contents = [
            'category' => $this->string('category')->value(),
            'question' => $this->translations('question'),
        ];

        if ($this->filled('code')) {
            $contents['code'] = [
                'language' => $this->string('code_language')->value(),
                'snippet' => str_replace("\r\n", "\n", $this->string('code')->value()),
            ];
        }

        $contents += match ($type) {
            'QCM', 'CODE_OUTPUT', 'FIND_ERROR' => [
                'options' => $this->optionContents(['A', 'B', 'C', 'D']),
                'answer' => $this->string('answer')->value(),
            ],
            'QCM_MULTIPLE' => [
                'options' => $this->optionContents($this->filled('options.E.fr') ? ['A', 'B', 'C', 'D', 'E'] : ['A', 'B', 'C', 'D']),
                'answer' => collect($this->array('answers'))->sort()->values()->all(),
            ],
            'TRUE_FALSE' => ['answer' => $this->boolean('boolean_answer')],
            'FILL_BLANK' => [
                'answer' => $this->string('accepted_answers')->explode("\n")->map(fn (string $line): string => trim($line))->filter()->values()->all(),
            ],
            'ORDERING' => $this->orderingContents(),
            'MATCHING' => $this->matchingContents(),
            default => [],
        };

        return [
            'type' => $type,
            'difficulty' => $this->string('difficulty')->value(),
            'contents' => $contents,
        ];
    }

    /**
     * Rules of the options: an optional one must be translated in every language once started.
     *
     * @param  list<string>  $required
     * @param  list<string>  $optional
     * @return array<string, array<mixed>>
     */
    private function optionRules(array $required, array $optional): array
    {
        $rules = [];

        foreach ([...$required, ...$optional] as $option) {
            $fields = array_map(fn (string $language): string => "options.{$option}.{$language}", self::LANGUAGES);

            foreach ($fields as $field) {
                $presence = in_array($option, $required, true) ? ['required'] : ['nullable', 'required_with:'.implode(',', $fields)];
                $rules[$field] = [...$presence, 'string', 'max:500'];
            }
        }

        return $rules;
    }

    /**
     * Rules of the ordering items and matching pairs: two rows at least, and no half filled row.
     *
     * @param  list<string>  $sides
     * @return array<string, array<mixed>>
     */
    private function rowRules(string $name, int $rows, array $sides): array
    {
        $rules = [];

        for ($row = 1; $row <= $rows; $row++) {
            $fields = [];

            foreach ($sides as $side) {
                foreach (self::LANGUAGES as $language) {
                    $fields[] = "{$name}.{$row}.{$side}{$language}";
                }
            }

            foreach ($fields as $field) {
                $presence = $row <= 2 ? ['required'] : ['nullable', 'required_with:'.implode(',', $fields)];
                $rules[$field] = [...$presence, 'string', 'max:500'];
            }
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    private function translations(string $key): array
    {
        return Arr::mapWithKeys(self::LANGUAGES, fn (string $language): array => [$language => $this->string("{$key}.{$language}")->value()]);
    }

    /**
     * @param  list<string>  $ids
     * @return list<array{id: string, text: array<string, string>}>
     */
    private function optionContents(array $ids): array
    {
        return array_map(fn (string $id): array => ['id' => $id, 'text' => $this->translations("options.{$id}")], $ids);
    }

    /**
     * Shuffle the items, so that their ids do not give the correct order away.
     *
     * @return array{items: list<array{id: string, text: array<string, string>}>, answer: list<string>}
     */
    private function orderingContents(): array
    {
        $positions = array_values(array_filter(range(1, self::ORDERING_ROWS), fn (int $row): bool => $this->filled("items.{$row}.fr")));

        $items = [];
        $answer = [];

        foreach (Arr::shuffle($positions) as $index => $row) {
            $id = chr(ord('A') + $index);
            $items[] = ['id' => $id, 'text' => $this->translations("items.{$row}")];
            $answer[$row] = $id;
        }

        ksort($answer);

        return ['items' => $items, 'answer' => array_values($answer)];
    }

    /**
     * Shuffle the right side, so that the pairs do not face each other.
     *
     * @return array{left: list<array{id: string, text: array<string, string>}>, right: list<array{id: string, text: array<string, string>}>, answer: array<int, string>}
     */
    private function matchingContents(): array
    {
        $rows = array_values(array_filter(range(1, self::MATCHING_ROWS), fn (int $row): bool => $this->filled("pairs.{$row}.left.fr")));

        $left = [];

        foreach ($rows as $index => $row) {
            $left[] = ['id' => (string) ($index + 1), 'text' => $this->translations("pairs.{$row}.left")];
        }

        $right = [];
        $answer = [];

        foreach (Arr::shuffle($rows) as $position => $row) {
            $id = chr(ord('A') + $position);
            $right[] = ['id' => $id, 'text' => $this->translations("pairs.{$row}.right")];
            $answer[(int) array_search($row, $rows, true) + 1] = $id;
        }

        ksort($answer);

        return ['left' => $left, 'right' => $right, 'answer' => $answer];
    }
}
