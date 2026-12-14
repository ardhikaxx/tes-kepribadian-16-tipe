<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PersonalityType extends Model
{
    protected $fillable = [
        'type_code',
        'nickname',
        'family_name',
        'family_order',
        'short_summary',
        'three_words',
        'cognitive_stack',
        'illustration_path',
        'strengths_json',
        'blindspots_json',
        'top_matches_json',
        'weekly_experiment',
        'editorial_content',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'family_order' => 'integer',
            'strengths_json' => 'array',
            'blindspots_json' => 'array',
            'top_matches_json' => 'array',
        ];
    }

    public function compatibilities(): HasMany
    {
        return $this->hasMany(PersonalityCompatibility::class, 'type_code', 'type_code');
    }

    public function testResults(): HasMany
    {
        return $this->hasMany(TestResult::class, 'result_type_code', 'type_code');
    }

    public function getIllustrationUrlAttribute(): string
    {
        if (! empty($this->illustration_path)) {
            if (str_starts_with($this->illustration_path, 'http')) {
                return $this->illustration_path;
            }

            $relative = ltrim($this->illustration_path, '/');
            $fullPath = public_path($relative);

            if (file_exists($fullPath)) {
                return asset($relative).'?v='.filemtime($fullPath);
            }

            if (str_starts_with($this->illustration_path, '/')) {
                return asset($relative);
            }

            return asset('storage/'.$relative);
        }

        $fallback = 'images/types/'.strtolower($this->type_code).'.webp';
        $fallbackFull = public_path($fallback);

        return file_exists($fallbackFull)
            ? asset($fallback).'?v='.filemtime($fallbackFull)
            : asset($fallback);
    }

    public function getFamilySlugAttribute(): string
    {
        return match ($this->family_name) {
            'Analis' => 'analis',
            'Diplomat' => 'diplomat',
            'Penjaga' => 'penjaga',
            'Penjelajah' => 'penjelajah',
            default => 'analis',
        };
    }
}
