<?php

namespace App\Http\Requests\Admin;

use App\Models\QuizQuestion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class QuizQuestionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var QuizQuestion|null $question */
        $question = $this->route('question');

        return [
            'question_code' => [
                'required',
                'string',
                'max:20',
                'alpha_dash',
                Rule::unique('quiz_questions', 'question_code')->ignore($question?->id),
            ],
            'dimension_code' => ['required', 'string', Rule::exists('personality_dimensions', 'code')],
            'statement_a' => ['required', 'string', 'min:4', 'max:1000'],
            'statement_b' => ['required', 'string', 'min:4', 'max:1000'],
            'statement_text' => ['nullable', 'string', 'max:2000'],
            'is_reversed' => ['nullable', 'boolean'],
            'sort_order' => ['required', 'integer', 'min:1', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
