<?php

namespace App\Services;

use App\Models\PersonalityDimension;
use App\Models\QuizQuestion;
use App\Models\TestSession;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use RangeException;

class PersonalityScoringService
{
    public const QUESTIONS_PER_GROUP = 15;

    /**
     * 4 groups of 15 pairs matching TipekamuMBTI:
     * A = first letter (E, S, T, J), B = second letter (I, N, F, P).
     *
     * @var array<string, array{0: string, 1: string}>
     */
    public const PAIRS = [
        'EI' => ['E', 'I'], // Kelompok 1, nomor 1-15
        'SN' => ['S', 'N'], // Kelompok 2, nomor 16-30
        'TF' => ['T', 'F'], // Kelompok 3, nomor 31-45
        'JP' => ['J', 'P'], // Kelompok 4, nomor 46-60
    ];

    /**
     * Calculate full scoring payload from a completed or in-progress TestSession
     * using the 60-item A/B TipekamuMBTI formula.
     *
     * @return array{
     *     type_code: string,
     *     tipe: string,
     *     skor: array<string, int>,
     *     persentase: array<string, int>,
     *     raw_scores: array<string, int>,
     *     axis_values: array<string, int>,
     *     axis_percentages: array<string, array<string, mixed>>,
     *     flexible_axes: array<int, string>
     * }
     */
    public function scoreSession(TestSession $session): array
    {
        $questions = QuizQuestion::query()
            ->active()
            ->ordered()
            ->get(['id', 'dimension_code', 'option_a_letter', 'option_b_letter', 'sort_order']);

        $answersByQuestion = $session->answers()
            ->get(['question_id', 'answer_value', 'answer_choice'])
            ->keyBy('question_id');

        $orderedChoices = [];
        foreach ($questions as $question) {
            $ans = $answersByQuestion->get($question->id);
            $orderedChoices[] = $ans ? $ans->resolvedChoice() : null;
        }

        if (count($orderedChoices) === self::QUESTIONS_PER_GROUP * count(self::PAIRS)) {
            return $this->scoreFromAnswersArray($orderedChoices);
        }

        // Dynamic fallback if an admin changed active question counts outside 60
        $dimensions = PersonalityDimension::query()
            ->orderBy('sort_order')
            ->get()
            ->keyBy('code');

        $counts = [];
        foreach (self::PAIRS as $code => [$a, $b]) {
            $counts[$a] = 0;
            $counts[$b] = 0;
        }

        foreach ($questions as $question) {
            $ans = $answersByQuestion->get($question->id);
            if (! $ans) {
                continue;
            }
            $pair = self::PAIRS[$question->dimension_code] ?? null;
            if ($pair === null) {
                continue;
            }
            $choice = $ans->resolvedChoice();
            $letterA = $question->option_a_letter ?: $pair[0];
            $letterB = $question->option_b_letter ?: $pair[1];
            $chosenLetter = $choice === 'A' ? $letterA : $letterB;
            $counts[$chosenLetter] = ($counts[$chosenLetter] ?? 0) + 1;
        }

        return $this->buildPayloadFromCounts($counts, $dimensions, enforceExactTotal: false);
    }

    /**
     * Exact PHP equivalent of TipekamuMBTI.dariJawaban(jawaban).
     *
     * @param  array<int, string|null>  $answers
     * @return array<string, mixed>
     */
    public function scoreFromAnswersArray(array $answers): array
    {
        $expectedTotal = self::QUESTIONS_PER_GROUP * count(self::PAIRS);
        if (count($answers) !== $expectedTotal) {
            throw new RangeException("Lengkapi seluruh {$expectedTotal} soal sebelum melihat hasil.");
        }

        $values = array_values($answers);
        $skor = [];
        $groupIndex = 0;

        foreach (self::PAIRS as [$a, $b]) {
            $skor[$a] = 0;
            $skor[$b] = 0;

            for ($i = 0; $i < self::QUESTIONS_PER_GROUP; $i++) {
                $choice = $values[$groupIndex * self::QUESTIONS_PER_GROUP + $i] ?? null;
                if ($choice !== 'A' && $choice !== 'B') {
                    $groupNum = $groupIndex + 1;
                    $itemNum = $i + 1;
                    throw new InvalidArgumentException("Pilih A atau B pada kelompok {$groupNum}, soal {$itemNum}.");
                }

                $skor[$choice === 'A' ? $a : $b]++;
            }

            $groupIndex++;
        }

        return $this->scoreFromLetterCounts($skor);
    }

    /**
     * Exact PHP equivalent of TipekamuMBTI.dariSkor(data).
     *
     * @param  array<string, int>  $data
     * @param  Collection<string, PersonalityDimension>|null  $dimensions
     * @return array<string, mixed>
     */
    public function scoreFromLetterCounts(array $data, ?Collection $dimensions = null): array
    {
        if ($dimensions === null) {
            $dimensions = function_exists('app') && app()->bound('db')
                ? PersonalityDimension::query()->orderBy('sort_order')->get()->keyBy('code')
                : collect();
        }

        return $this->buildPayloadFromCounts($data, $dimensions, enforceExactTotal: true);
    }

    /**
     * Compute partial dimension scores for Checkpoints 1 (15), 2 (30), and 3 (45).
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

        $questions = QuizQuestion::query()
            ->active()
            ->ordered()
            ->get(['id', 'dimension_code', 'option_a_letter', 'option_b_letter']);

        $answersByQuestion = $session->answers()
            ->get(['question_id', 'answer_value', 'answer_choice'])
            ->keyBy('question_id');

        $questionsByDim = $questions->groupBy('dimension_code');

        $scoredDimensions = [];
        $completedCodes = [];
        $partialLetters = [];

        foreach (self::PAIRS as $code => [$a, $b]) {
            $groupQuestions = $questionsByDim->get($code, collect());
            $expected = $groupQuestions->count();
            $answeredInGroup = 0;
            $countA = 0;
            $countB = 0;

            foreach ($groupQuestions as $q) {
                $ans = $answersByQuestion->get($q->id);
                if (! $ans) {
                    continue;
                }
                $answeredInGroup++;
                $choice = $ans->resolvedChoice();
                $letterA = $q->option_a_letter ?: $a;
                $letterB = $q->option_b_letter ?: $b;
                if (($choice === 'A' ? $letterA : $letterB) === $a) {
                    $countA++;
                } else {
                    $countB++;
                }
            }

            if ($expected > 0 && $answeredInGroup >= $expected) {
                $scored = $this->scoreSingleGroup($code, $a, $b, $countA, $countB, $dimensions->get($code));
                $scoredDimensions[$code] = $scored;
                $completedCodes[] = $code;
                $partialLetters[] = $scored['dominant_letter'];
            } else {
                $partialLetters[] = '?';
            }
        }

        return [
            'answered_count' => $answersByQuestion->count(),
            'dimensions' => $scoredDimensions,
            'partial_code' => implode('', $partialLetters),
            'completed_dimension_codes' => $completedCodes,
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  Collection<string, PersonalityDimension>  $dimensions
     * @return array<string, mixed>
     */
    private function buildPayloadFromCounts(array $data, Collection $dimensions, bool $enforceExactTotal): array
    {
        $skor = [];
        $persentase = [];
        $axisValues = [];
        $axisPercentages = [];
        $flexibleAxes = [];
        $tipe = '';

        foreach (self::PAIRS as $code => [$a, $b]) {
            $x = $data[$a] ?? null;
            $y = $data[$b] ?? null;

            if ($enforceExactTotal) {
                if (! is_int($x) || ! is_int($y) || $x < 0 || $y < 0 || ($x + $y) !== self::QUESTIONS_PER_GROUP) {
                    throw new RangeException(
                        "Skor {$a} dan {$b} harus berupa bilangan bulat 0–".self::QUESTIONS_PER_GROUP.' dengan total '.self::QUESTIONS_PER_GROUP.'.'
                    );
                }
            } else {
                $x = max(0, (int) $x);
                $y = max(0, (int) $y);
            }

            $scored = $this->scoreSingleGroup($code, $a, $b, $x, $y, $dimensions->get($code));

            $skor[$a] = $x;
            $skor[$b] = $y;
            $persentase[$a] = $scored['left_percentage'];
            $persentase[$b] = $scored['right_percentage'];
            $axisValues[$code] = $scored['axis_value'];
            $axisPercentages[$code] = $scored;
            $tipe .= $scored['dominant_letter'];

            if ($scored['is_flexible']) {
                $flexibleAxes[] = $code;
            }
        }

        return [
            'type_code' => $tipe,
            'tipe' => $tipe,
            'skor' => $skor,
            'persentase' => $persentase,
            'raw_scores' => $skor,
            'axis_values' => $axisValues,
            'axis_percentages' => $axisPercentages,
            'flexible_axes' => $flexibleAxes,
        ];
    }

    /**
     * Score one E/I, S/N, T/F, or J/P group with exact TipekamuMBTI math:
     * persentase[a] = Math.round((x / 15) * 100)
     * persentase[b] = 100 - persentase[a]
     * dominant = x > y ? a : b
     *
     * @return array<string, mixed>
     */
    private function scoreSingleGroup(
        string $code,
        string $letterA,
        string $letterB,
        int $countA,
        int $countB,
        ?PersonalityDimension $dimension,
    ): array {
        $total = $countA + $countB;
        if ($total <= 0) {
            $pctA = 50;
            $pctB = 50;
            $dominantLetter = $letterA;
        } else {
            $pctA = (int) round(($countA / $total) * 100);
            $pctB = 100 - $pctA;
            $dominantLetter = $countA > $countB ? $letterA : $letterB;
        }

        [$leftLabel, $rightLabel, $defaultName] = $this->canonicalLabels($code);
        $dominantIsA = $dominantLetter === $letterA;

        $dominantLabel = $dominantIsA ? $leftLabel : $rightLabel;
        $otherLetter = $dominantIsA ? $letterB : $letterA;
        $otherLabel = $dominantIsA ? $rightLabel : $leftLabel;
        $dominantPercentage = $dominantIsA ? $pctA : $pctB;
        $otherPercentage = 100 - $dominantPercentage;

        // Signed axis value in [-100..+100], positive toward B or A (distance from center)
        $axisValue = $total > 0
            ? (int) round((($countA - $countB) / $total) * 100)
            : 0;

        // With 15 items, an 8-7 split (53% vs 47%) is closest to the midpoint
        $isFlexible = $total > 0 && abs($countA - $countB) <= 1;

        return [
            'dimension_code' => $code,
            'dimension_name' => $dimension?->name ?? $defaultName,
            'low_letter' => $letterB,
            'low_label' => $rightLabel,
            'high_letter' => $letterA,
            'high_label' => $leftLabel,
            'dominant_letter' => $dominantLetter,
            'dominant_label' => $dominantLabel,
            'other_letter' => $otherLetter,
            'other_label' => $otherLabel,
            'dominant_percentage' => $dominantPercentage,
            'other_percentage' => $otherPercentage,
            'left_letter' => $letterA,
            'left_label' => $leftLabel,
            'left_score' => $countA,
            'left_percentage' => $pctA,
            'right_letter' => $letterB,
            'right_label' => $rightLabel,
            'right_score' => $countB,
            'right_percentage' => $pctB,
            'raw_score' => $countA,
            'axis_value' => $axisValue,
            'midpoint_threshold' => 1,
            'is_flexible' => $isFlexible,
            'question_count' => $total,
        ];
    }

    /**
     * @return array{0: string, 1: string, 2: string}
     */
    private function canonicalLabels(string $code): array
    {
        return match ($code) {
            'EI' => ['Ekstrovert', 'Introvert', 'Arah Energi & Interaksi Sosial'],
            'SN' => ['Sensing', 'Intuition', 'Cara Menyerap Informasi'],
            'TF' => ['Thinking', 'Feeling', 'Cara Mengambil Keputusan'],
            'JP' => ['Judging', 'Perceiving', 'Cara Mengatur Hidup'],
            default => ['A', 'B', $code],
        };
    }
}
