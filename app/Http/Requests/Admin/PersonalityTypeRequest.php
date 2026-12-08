<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PersonalityTypeRequest extends FormRequest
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
        return [
            'nickname' => ['required', 'string', 'min:2', 'max:100'],
            'family_name' => ['required', 'string', 'in:Analis,Diplomat,Penjaga,Penjelajah'],
            'family_order' => ['required', 'integer', 'between:1,4'],
            'short_summary' => ['required', 'string', 'min:20', 'max:1000'],
            'weekly_experiment' => ['required', 'string', 'min:20', 'max:2000'],
            'editorial_content' => ['required', 'string', 'min:50'],
            'strength_titles' => ['required', 'array', 'min:1'],
            'strength_titles.*' => ['required', 'string', 'max:150'],
            'strength_descs' => ['required', 'array', 'min:1'],
            'strength_descs.*' => ['required', 'string', 'max:600'],
            'blindspot_titles' => ['required', 'array', 'min:1'],
            'blindspot_titles.*' => ['required', 'string', 'max:150'],
            'blindspot_descs' => ['required', 'array', 'min:1'],
            'blindspot_descs.*' => ['required', 'string', 'max:600'],
            'illustration' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'],
        ];
    }
}
