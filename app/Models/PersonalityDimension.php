<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalityDimension extends Model
{
    protected $fillable = [
        'code',
        'name',
        'low_letter',
        'low_label',
        'high_letter',
        'high_label',
        'tie_break_letter',
        'midpoint_threshold',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'midpoint_threshold' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(QuizQuestion::class, 'dimension_code', 'code');
    }
}
