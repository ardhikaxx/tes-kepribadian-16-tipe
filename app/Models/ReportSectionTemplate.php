<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReportSectionTemplate extends Model
{
    protected $fillable = [
        'section_number',
        'section_title',
        'bab_number',
        'bab_title',
        'bab_subtitle',
        'personality_type_code',
        'content_body',
        'work_context_note',
        'family_context_note',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'section_number' => 'integer',
            'bab_number' => 'integer',
        ];
    }
}
