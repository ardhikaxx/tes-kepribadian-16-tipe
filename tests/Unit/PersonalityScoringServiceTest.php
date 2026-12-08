<?php

use App\Models\PersonalityDimension;
use App\Services\PersonalityScoringService;
use Illuminate\Support\Collection;

function makeDimension(string $code, string $low, string $lowLabel, string $high, string $highLabel, string $tieBreak, int $threshold = 15): PersonalityDimension
{
    return new PersonalityDimension([
        'code' => $code,
        'name' => $code,
        'low_letter' => $low,
        'low_label' => $lowLabel,
        'high_letter' => $high,
        'high_label' => $highLabel,
        'tie_break_letter' => $tieBreak,
        'midpoint_threshold' => $threshold,
        'sort_order' => 1,
    ]);
}

function makeAnswers(array $pairs): Collection
{
    return collect($pairs)->map(fn (array $item) => (object) [
        'answer_value' => $item[0],
        'is_reversed' => $item[1],
    ]);
}

test('effective score calculates normal and reversed items accurately', function () {
    $service = new PersonalityScoringService;

    expect($service->calculateEffectiveScore(1, false))->toBe(1)
        ->and($service->calculateEffectiveScore(5, false))->toBe(5)
        ->and($service->calculateEffectiveScore(1, true))->toBe(5)
        ->and($service->calculateEffectiveScore(2, true))->toBe(4)
        ->and($service->calculateEffectiveScore(3, true))->toBe(3)
        ->and($service->calculateEffectiveScore(4, true))->toBe(2)
        ->and($service->calculateEffectiveScore(5, true))->toBe(1);
});

test('scoring handles minimum, maximum, and exact midpoint with tie-breaker across all 4 dimensions', function () {
    $service = new PersonalityScoringService;

    $ei = makeDimension('EI', 'I', 'Introvert', 'E', 'Ekstrovert', 'E');
    $sn = makeDimension('SN', 'S', 'Sensing', 'N', 'Intuition', 'S');
    $tf = makeDimension('TF', 'T', 'Thinking', 'F', 'Feeling', 'T');
    $jp = makeDimension('JP', 'P', 'Perceiving', 'J', 'Judging', 'J');

    // Minimum raw = 12 -> h = -100, dominant 100% low letter
    $minAnswers = makeAnswers(array_merge(
        array_fill(0, 6, [1, false]),
        array_fill(0, 6, [5, true])
    ));
    $minEi = $service->scoreDimension($ei, $minAnswers);
    $minJp = $service->scoreDimension($jp, $minAnswers);

    expect($minEi['raw_score'])->toBe(12)
        ->and($minEi['axis_value'])->toBe(-100)
        ->and($minEi['dominant_letter'])->toBe('I')
        ->and($minEi['dominant_percentage'])->toBe(100)
        ->and($minEi['other_percentage'])->toBe(0)
        ->and($minEi['is_flexible'])->toBeFalse()
        ->and($minJp['dominant_letter'])->toBe('P');

    // Maximum raw = 60 -> h = +100, dominant 100% high letter
    $maxAnswers = makeAnswers(array_merge(
        array_fill(0, 6, [5, false]),
        array_fill(0, 6, [1, true])
    ));
    $maxSn = $service->scoreDimension($sn, $maxAnswers);
    $maxJp = $service->scoreDimension($jp, $maxAnswers);

    expect($maxSn['raw_score'])->toBe(60)
        ->and($maxSn['axis_value'])->toBe(100)
        ->and($maxSn['dominant_letter'])->toBe('N')
        ->and($maxSn['dominant_percentage'])->toBe(100)
        ->and($maxSn['other_percentage'])->toBe(0)
        ->and($maxJp['dominant_letter'])->toBe('J');

    // Exact midpoint raw = 36 -> h = 0 -> uses tie-breaker (E, S, T, J) and 50/50%
    $midAnswers = makeAnswers(array_fill(0, 12, [3, false]));
    expect($service->scoreDimension($ei, $midAnswers)['dominant_letter'])->toBe('E')
        ->and($service->scoreDimension($sn, $midAnswers)['dominant_letter'])->toBe('S')
        ->and($service->scoreDimension($tf, $midAnswers)['dominant_letter'])->toBe('T')
        ->and($service->scoreDimension($jp, $midAnswers)['dominant_letter'])->toBe('J')
        ->and($service->scoreDimension($sn, $midAnswers)['dominant_percentage'])->toBe(50)
        ->and($service->scoreDimension($sn, $midAnswers)['other_percentage'])->toBe(50)
        ->and($service->scoreDimension($sn, $midAnswers)['is_flexible'])->toBeTrue();
});

test('flexible zone threshold boundary and percentage sum invariant hold', function () {
    $service = new PersonalityScoringService;
    $tf = makeDimension('TF', 'T', 'Thinking', 'F', 'Feeling', 'T', 15);

    // raw = 39 -> h = round(((39-36)/24)*100) = round(12.5) = 13 <= 15 (flexible)
    $answersFlex = makeAnswers(array_merge(
        array_fill(0, 9, [3, false]),
        array_fill(0, 3, [4, false])
    ));
    $resFlex = $service->scoreDimension($tf, $answersFlex);
    expect($resFlex['raw_score'])->toBe(39)
        ->and($resFlex['axis_value'])->toBe(13)
        ->and($resFlex['is_flexible'])->toBeTrue()
        ->and($resFlex['dominant_letter'])->toBe('F')
        ->and($resFlex['dominant_percentage'] + $resFlex['other_percentage'])->toBe(100);

    // raw = 40 -> h = round(((40-36)/24)*100) = round(16.67) = 17 > 15 (not flexible)
    $answersFirm = makeAnswers(array_merge(
        array_fill(0, 8, [3, false]),
        array_fill(0, 4, [4, false])
    ));
    $resFirm = $service->scoreDimension($tf, $answersFirm);
    expect($resFirm['raw_score'])->toBe(40)
        ->and($resFirm['axis_value'])->toBe(17)
        ->and($resFirm['is_flexible'])->toBeFalse()
        ->and($resFirm['dominant_percentage'] + $resFirm['other_percentage'])->toBe(100);
});
