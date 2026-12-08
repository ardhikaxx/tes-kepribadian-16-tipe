<?php

namespace App\Http\Requests\Quiz;

use App\Models\TestSession;
use Illuminate\Foundation\Http\FormRequest;

class SaveTestContextRequest extends FormRequest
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
            'preferred_name' => ['nullable', 'string', 'max:100'],
            'gender' => ['nullable', 'string', 'in:Perempuan,Laki-laki,Lewati'],
            'work_situation' => ['nullable', 'string', 'max:100'],
            'family_context' => ['nullable', 'string', 'max:100'],
        ];
    }
}
