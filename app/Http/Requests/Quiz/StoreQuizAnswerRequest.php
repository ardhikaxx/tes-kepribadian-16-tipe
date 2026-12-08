<?php

namespace App\Http\Requests\Quiz;

use App\Models\TestSession;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreQuizAnswerRequest extends FormRequest
{
    public function authorize(): bool
    {
        /** @var TestSession|null $session */
        $session = $this->route('testSession');

        return $session !== null
            && $this->user() !== null
            && $session->user_id === $this->user()->id
            && $session->isInProgress();
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'question_id' => [
                'required',
                'integer',
                Rule::exists('quiz_questions', 'id')->where('is_active', true),
            ],
            'answer_value' => ['required', 'integer', 'between:1,5'],
            'time_spent_ms' => ['nullable', 'integer', 'min:0', 'max:3600000'],
            'question_index' => ['nullable', 'integer', 'min:0', 'max:200'],
        ];
    }
}
