<?php

namespace App\Services;

use App\Models\PersonalityDimension;
use App\Models\QuizQuestion;
use App\Models\TestSession;
use Illuminate\Support\Collection;

class PersonalityScoringService
{
    /**
     * Calculate full scoring payload from a completed or in-progress TestSession.
     *
     * @return array{
     *     type_code: string,
     *     raw_scores: array<string, int>,
     *     axis_values: array<string, int>,
     *     axis_percentages: array<string, array{
     *         dimension_code: string,
     *         dimension_name: string,
     *         low_letter: string,
     *         low_label: string,
     *         high_letter: string,
     *         high_label: string,
     *         dominant_letter: string,
     *         dominant_label: string,
     *         other_letter: string,
     *         other_label: string,
     *         dominant_percentage: int,
     *         other_percentage: int,
     *         left_letter: string,
     *         left_label: string,
     *         left_percentage: int,
     *         right_letter: string,
     *         right_label: string,
     *         right_percentage: int,
     *         raw_score: int,
     *         axis_value: int,
     *         midpoint_threshold: int,
     *         is_flexible: bool,
     *         question_count: int
     *     }>,
     *     flexible_axes: array<int, string>
     * }
     */
    public function scoreSession(TestSession $session): array
    {
        $dimensions = PersonalityDimension::query()
            ->orderBy('sort_order')
            ->get()
            ->keyBy('code');

        $answers = $session->answers()
            ->with('question')
            ->get();

        $answersByDimension = $answers->groupBy(fn ($answer) => $answer->question?->dimension_code ?? '');

        return $this->computeFromGroupedAnswers($dimensions, $answersByDimension);
    }

    /**
     * Score from raw dimension-grouped items (pure calculation entry point for unit tests & checkpoints).
     *
     * @param  Collection<string, PersonalityDimension>  $dimensions
     * @param  Collection<string, Collection<int, mixed>>  $answersByDimension
     * @return array<string, mixed>
     */
    public function computeFromGroupedAnswers(Collection $dimensions, Collection $answersByDimension): array
    {
        $rawScores = [];
        $axisValues = [];
        $axisPercentages = [];
        $flexibleAxes = [];
        $letters = [];

        foreach ($dimensions as $code => $dimension) {
            $group = $answersByDimension->get($code, collect());
            $scored = $this->scoreDimension($dimension, $group);

            $rawScores[$code] = $scored['raw_score'];
            $axisValues[$code] = $scored['axis_value'];
            $axisPercentages[$code] = $scored;
            $letters[] = $scored['dominant_letter'];

            if ($scored['is_flexible']) {
                $flexibleAxes[] = $code;
            }
        }

        return [
            'type_code' => implode('', $letters),
            'raw_scores' => $rawScores,
            'axis_values' => $axisValues,
            'axis_percentages' => $axisPercentages,
            'flexible_axes' => $flexibleAxes,
        ];
    }

    /**
     * Compute partial dimension scores for Checkpoints 1, 2, and 3 using the exact same scoring algorithm.
     *
     * @return array{
     *     answered_count: int,
     *     dimensions: array<string, array<string, mixed>>,
     *     partial_code: string,
     *     completed_dimension_codes: array<int, string>
     * }
     */
    public function scorePartialSession(TestSession $session): array
    {
        $dimensions = PersonalityDimension::query()
            ->orderBy('sort_order')
            ->get()
            ->keyBy('code');

        $activeCounts = QuizQuestion::query()
            ->active()
            ->selectRaw('dimension_code, COUNT(*) as total')
            ->groupBy('dimension_code')
            ->pluck('total', 'dimension_code');

        $answers = $session->answers()
            ->with('question')
            ->get();

        $answersByDimension = $answers->groupBy(fn ($answer) => $answer->question?->dimension_code ?? '');

        $scoredDimensions = [];
        $completedCodes = [];
        $partialLetters = [];

        foreach ($dimensions as $code => $dimension) {
            $group = $answersByDimension->get($code, collect());
            $expected = (int) ($activeCounts[$code] ?? 12);

            if ($group->count() >= $expected && $expected > 0) {
                $scored = $this->scoreDimension($dimension, $group);
                $scoredDimensions[$code] = $scored;
                $completedCodes[] = $code;
                $partialLetters[] = $scored['dominant_letter'];
            } else {
                $partialLetters[] = '?';
            }
        }

        return [
            'answered_count' => $answers->count(),
            'dimensions' => $scoredDimensions,
            'partial_code' => implode('', $partialLetters),
            'completed_dimension_codes' => $completedCodes,
        ];
    }

    /**
     * Score a single personality dimension using exact deterministic math:
     * effective_score = is_reversed ? (6 - answer_value) : answer_value
     * raw_score = sum(effective_score) -> [12..60], midpoint 36
     * h = round(((raw_score - 36) / 24) * 100) -> [-100..+100]
     * dominant_percentage = round((100 + abs(h)) / 2)
     *
     * @param  Collection<int, mixed>  $answers
     * @return array<string, mixed>
     */
    public function scoreDimension(PersonalityDimension $dimension, Collection $answers): array
    {
        $rawScore = 0;
        $count = 0;

        foreach ($answers as $answer) {
            $value = (int) ($answer->answer_value ?? $answer['answer_value'] ?? 3);
            $value = max(1, min(5, $value));
            $isReversed = (bool) ($answer->question?->is_reversed ?? $answer->is_reversed ?? $answer['is_reversed'] ?? false);

            $rawScore += $this->calculateEffectiveScore($value, $isReversed);
            $count++;
        }

        if ($count === 0) {
            $count = 12;
            $rawScore = 36;
        }

        // Standard 12-item formula: ((raw - 36) / 24) * 100, generalized for dynamic question counts
        $midpoint = $count * 3;
        $halfRange = $count * 2;
        $h = (int) round((($rawScore - $midpoint) / $halfRange) * 100);
        $h = max(-100, min(100, $h));

        $dominantLetter = $this->resolveDominantLetter($dimension, $h);
        $dominantIsHigh = $dominantLetter === $dimension->high_letter;

        $dominantLabel = $dominantIsHigh ? $dimension->high_label : $dimension->low_label;
        $otherLetter = $dominantIsHigh ? $dimension->low_letter : $dimension->high_letter;
        $otherLabel = $dominantIsHigh ? $dimension->low_label : $dimension->high_label;

        $dominantPercentage = (int) round((100 + abs($h)) / 2);
        $otherPercentage = 100 - $dominantPercentage;

        // Spectrum display ordering: E-I, S-N, T-F, J-P
        [$leftLetter, $leftLabel, $rightLetter, $rightLabel] = $this->canonicalPoleOrder($dimension);
        $leftPercentage = ($dominantLetter === $leftLetter) ? $dominantPercentage : $otherPercentage;
        $rightPercentage = 100 - $leftPercentage;

        $threshold = (int) $dimension->midpoint_threshold;
        $isFlexible = abs($h) <= $threshold;

        return [
            'dimension_code' => $dimension->code,
            'dimension_name' => $dimension->name,
            'low_letter' => $dimension->low_letter,
            'low_label' => $dimension->low_label,
            'high_letter' => $dimension->high_letter,
            'high_label' => $dimension->high_label,
            'dominant_letter' => $dominantLetter,
            'dominant_label' => $dominantLabel,
            'other_letter' => $otherLetter,
            'other_label' => $otherLabel,
            'dominant_percentage' => $dominantPercentage,
            'other_percentage' => $otherPercentage,
            'left_letter' => $leftLetter,
            'left_label' => $leftLabel,
            'left_percentage' => $leftPercentage,
            'right_letter' => $rightLetter,
            'right_label' => $rightLabel,
            'right_percentage' => $rightPercentage,
            'raw_score' => $rawScore,
            'axis_value' => $h,
            'midpoint_threshold' => $threshold,
            'is_flexible' => $isFlexible,
            'question_count' => $count,
        ];
    }

    public function calculateEffectiveScore(int $answerValue, bool $isReversed): int
    {
        $clamped = max(1, min(5, $answerValue));

        return $isReversed ? (6 - $clamped) : $clamped;
    }

    public function resolveDominantLetter(PersonalityDimension $dimension, int $axisValue): string
    {
        if ($axisValue > 0) {
            return $dimension->high_letter;
        }

        if ($axisValue < 0) {
            return $dimension->low_letter;
        }

        return $dimension->tie_break_letter ?: $dimension->high_letter;
    }

    /**
     * Canonical left/right pole labels matching standard 16-type notation (E-I, S-N, T-F, J-P).
     *
     * @return array{0: string, 1: string, 2: string, 3: string}
     */
    private function canonicalPoleOrder(PersonalityDimension $dimension): array
    {
        return match ($dimension->code) {
            'EI' => ['E', 'Ekstrovert', 'I', 'Introvert'],
            'SN' => ['S', 'Sensing', 'N', 'Intuition'],
            'TF' => ['T', 'Thinking', 'F', 'Feeling'],
            'JP' => ['J', 'Judging', 'P', 'Perceiving'],
            default => [$dimension->high_letter, $dimension->high_label, $dimension->low_letter, $dimension->low_label],
        };
    }
}
