<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestAnswer extends Model
{
    protected $fillable = [
        'test_session_id',
        'question_id',
        'answer_value',
        'answer_choice',
        'time_spent_ms',
    ];

    public function resolvedChoice(): string
    {
        if (in_array($this->answer_choice, ['A', 'B'], true)) {
            return $this->answer_choice;
        }

        return (int) $this->answer_value === 2 ? 'B' : 'A';
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'answer_value' => 'integer',
            'time_spent_ms' => 'integer',
        ];
    }

    public function testSession(): BelongsTo
    {
        return $this->belongsTo(TestSession::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(QuizQuestion::class, 'question_id');
    }
}
