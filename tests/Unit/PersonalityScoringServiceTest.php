<?php

use App\Services\PersonalityScoringService;

test('dariSkor matches exact TipekamuMBTI example and percentage rounding', function () {
    $service = new PersonalityScoringService;

    // Example 1 from TipekamuMBTI docblock
    $result = $service->scoreFromLetterCounts([
        'E' => 10, 'I' => 5,
        'S' => 6, 'N' => 9,
        'T' => 8, 'F' => 7,
        'J' => 11, 'P' => 4,
    ]);

    expect($result['type_code'])->toBe('ENTJ')
        ->and($result['tipe'])->toBe('ENTJ')
        ->and($result['skor'])->toBe([
            'E' => 10, 'I' => 5,
            'S' => 6, 'N' => 9,
            'T' => 8, 'F' => 7,
            'J' => 11, 'P' => 4,
        ])
        ->and($result['persentase'])->toBe([
            'E' => 67, 'I' => 33,
            'S' => 40, 'N' => 60,
            'T' => 53, 'F' => 47,
            'J' => 73, 'P' => 27,
        ])
        ->and($result['flexible_axes'])->toBe(['TF']); // 8 vs 7 is 53% vs 47% (diff <= 1)
});

test('dariJawaban matches exact TipekamuMBTI 60-answer array example', function () {
    $service = new PersonalityScoringService;

    // Example 2 from TipekamuMBTI docblock:
    // Group 1: 10 A, 5 B -> E(10) I(5)
    // Group 2: 6 A, 9 B  -> S(6) N(9)
    // Group 3: 8 A, 7 B  -> T(8) F(7)
    // Group 4: 11 A, 4 B -> J(11) P(4)
    $answers = str_split(
        'AAAAAAAAAABBBBB'.
        'AAAAAABBBBBBBBB'.
        'AAAAAAAABBBBBBB'.
        'AAAAAAAAAAABBBB'
    );

    $result = $service->scoreFromAnswersArray($answers);

    expect($result['type_code'])->toBe('ENTJ')
        ->and($result['skor']['E'])->toBe(10)
        ->and($result['persentase']['E'])->toBe(67)
        ->and($result['persentase']['I'])->toBe(33);
});

test('scoring handles 100% A (ESTJ) and 100% B (INFP) extremes', function () {
    $service = new PersonalityScoringService;

    $allA = array_fill(0, 60, 'A');
    $estj = $service->scoreFromAnswersArray($allA);
    expect($estj['type_code'])->toBe('ESTJ')
        ->and($estj['persentase'])->toBe(['E' => 100, 'I' => 0, 'S' => 100, 'N' => 0, 'T' => 100, 'F' => 0, 'J' => 100, 'P' => 0])
        ->and($estj['flexible_axes'])->toBe([]);

    $allB = array_fill(0, 60, 'B');
    $infp = $service->scoreFromAnswersArray($allB);
    expect($infp['type_code'])->toBe('INFP')
        ->and($infp['persentase'])->toBe(['E' => 0, 'I' => 100, 'S' => 0, 'N' => 100, 'T' => 0, 'F' => 100, 'J' => 0, 'P' => 100]);
});

test('scoring throws clear validation exceptions for incomplete or invalid answers and scores', function () {
    $service = new PersonalityScoringService;

    expect(fn () => $service->scoreFromAnswersArray(array_fill(0, 59, 'A')))
        ->toThrow(RangeException::class, 'Lengkapi seluruh 60 soal');

    $bad = array_fill(0, 60, 'A');
    $bad[19] = null; // Group 2, soal 5
    expect(fn () => $service->scoreFromAnswersArray($bad))
        ->toThrow(InvalidArgumentException::class, 'Pilih A atau B pada kelompok 2, soal 5.');

    expect(fn () => $service->scoreFromLetterCounts([
        'E' => 10, 'I' => 4,
        'S' => 6, 'N' => 9,
        'T' => 8, 'F' => 7,
        'J' => 11, 'P' => 4,
    ]))->toThrow(RangeException::class, 'Skor E dan I harus berupa bilangan bulat 0–15 dengan total 15.');
});
