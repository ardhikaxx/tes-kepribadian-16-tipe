<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TestResult extends Model
{
    protected $fillable = [
        'test_session_id',
        'user_id',
        'result_type_code',
        'raw_scores_json',
        'axis_values_json',
        'axis_percentages_json',
        'flexible_axes_json',
        'generated_report_snapshot_json',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'raw_scores_json' => 'array',
            'axis_values_json' => 'array',
            'axis_percentages_json' => 'array',
            'flexible_axes_json' => 'array',
            'generated_report_snapshot_json' => 'array',
        ];
    }

    public function testSession(): BelongsTo
    {
        return $this->belongsTo(TestSession::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function personalityType(): BelongsTo
    {
        return $this->belongsTo(PersonalityType::class, 'result_type_code', 'type_code');
    }
}
