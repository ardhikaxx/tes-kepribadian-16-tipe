<?php

use App\Models\PersonalityType;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

function createCompletedSessionWithResult(User $user, string $typeCode = 'ISFJ'): TestSession
{
    $type = PersonalityType::query()->where('type_code', $typeCode)->firstOrFail();

    $session = TestSession::query()->create([
        'user_id' => $user->id,
        'status' => 'completed',
        'preferred_name' => $user->name,
        'started_at' => now()->subMinutes(10),
        'completed_at' => now(),
    ]);

    TestResult::query()->create([
        'test_session_id' => $session->id,
        'user_id' => $user->id,
        'result_type_code' => $type->type_code,
        'raw_scores_json' => ['EI' => -5, 'SN' => 4, 'TF' => -3, 'JP' => 6],
        'axis_values_json' => ['EI' => -18, 'SN' => 16, 'TF' => -14, 'JP' => 28],
        'axis_percentages_json' => [
            'EI' => [
                'left_letter' => 'E',
                'left_label' => 'Ekstrovert',
                'left_percentage' => 41,
                'right_letter' => 'I',
                'right_label' => 'Introvert',
                'right_percentage' => 59,
                'dominant_letter' => 'I',
                'dominant_percentage' => 59,
            ],
            'SN' => [
                'left_letter' => 'S',
                'left_label' => 'Sensing',
                'left_percentage' => 58,
                'right_letter' => 'N',
                'right_label' => 'Intuition',
                'right_percentage' => 42,
                'dominant_letter' => 'S',
                'dominant_percentage' => 58,
            ],
            'TF' => [
                'left_letter' => 'T',
                'left_label' => 'Thinking',
                'left_percentage' => 43,
                'right_letter' => 'F',
                'right_label' => 'Feeling',
                'right_percentage' => 57,
                'dominant_letter' => 'F',
                'dominant_percentage' => 57,
            ],
            'JP' => [
                'left_letter' => 'J',
                'left_label' => 'Judging',
                'left_percentage' => 64,
                'right_letter' => 'P',
                'right_label' => 'Perceiving',
                'right_percentage' => 36,
                'dominant_letter' => 'J',
                'dominant_percentage' => 64,
            ],
        ],
        'flexible_axes_json' => [],
        'generated_report_snapshot_json' => [
            'preferred_name' => $user->name,
            'type' => [
                'type_code' => $type->type_code,
                'nickname' => $type->nickname,
                'family_name' => $type->family_name,
                'short_summary' => $type->short_summary,
                'strengths' => $type->strengths_json ?? [],
            ],
            'sections' => [],
            'compatibility_matrix' => [
                ['partner_type_code' => 'ESFP', 'compatibility_level' => 'Sangat Harmonis'],
                ['partner_type_code' => 'ESTP', 'compatibility_level' => 'Sangat Harmonis'],
                ['partner_type_code' => 'ESFJ', 'compatibility_level' => 'Harmonis'],
            ],
        ],
    ]);

    return $session;
}

test('clean webp story 9x16 and feed 4x5 templates exist with expected dimensions', function () {
    $storyPath = public_path('images/story-template.webp');
    expect(is_file($storyPath))->toBeTrue();

    $storyInfo = getimagesize($storyPath);
    expect($storyInfo)->not->toBeFalse()
        ->and($storyInfo[0])->toBe(1080)
        ->and($storyInfo[1])->toBe(1920)
        ->and($storyInfo['mime'])->toBe('image/webp');

    $feedPath = public_path('images/feed-template-4x5.webp');
    expect(is_file($feedPath))->toBeTrue();

    $feedInfo = getimagesize($feedPath);
    expect($feedInfo)->not->toBeFalse()
        ->and($feedInfo[0])->toBe(1080)
        ->and($feedInfo[1])->toBe(1350)
        ->and($feedInfo['mime'])->toBe('image/webp');
});

test('owner can download and preview personalized story card png', function () {
    $user = User::factory()->create(['name' => 'Alya Kusuma']);
    $session = createCompletedSessionWithResult($user, 'ISFJ');

    $downloadResponse = $this->actingAs($user)->get(route('hasil.story', $session));

    $downloadResponse->assertOk()
        ->assertHeader('Content-Type', 'image/png');

    $disposition = (string) $downloadResponse->headers->get('Content-Disposition');
    expect($disposition)->toContain('attachment')
        ->and($disposition)->toContain('TipeKamu-Story-ISFJ-alya-kusuma.png');

    $dimensions = getimagesizefromstring($downloadResponse->getContent());
    expect($dimensions)->not->toBeFalse()
        ->and($dimensions[0])->toBe(1080)
        ->and($dimensions[1])->toBe(1920)
        ->and($dimensions['mime'])->toBe('image/png');

    $previewResponse = $this->actingAs($user)->get(route('hasil.story', ['testSession' => $session, 'preview' => 1]));

    $previewResponse->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    expect((string) $previewResponse->headers->get('Content-Disposition'))->toContain('inline');
});

test('owner can download and preview personalized 4x5 feed card png', function () {
    $user = User::factory()->create(['name' => 'Alya Kusuma']);
    $session = createCompletedSessionWithResult($user, 'ISFJ');

    $downloadResponse = $this->actingAs($user)->get(route('hasil.story', ['testSession' => $session, 'format' => '4x5']));

    $downloadResponse->assertOk()
        ->assertHeader('Content-Type', 'image/png');

    $disposition = (string) $downloadResponse->headers->get('Content-Disposition');
    expect($disposition)->toContain('attachment')
        ->and($disposition)->toContain('TipeKamu-Feed-4x5-ISFJ-alya-kusuma.png');

    $dimensions = getimagesizefromstring($downloadResponse->getContent());
    expect($dimensions)->not->toBeFalse()
        ->and($dimensions[0])->toBe(1080)
        ->and($dimensions[1])->toBe(1350)
        ->and($dimensions['mime'])->toBe('image/png');

    $previewResponse = $this->actingAs($user)->get(route('hasil.story', [
        'testSession' => $session,
        'format' => '4x5',
        'preview' => 1,
    ]));

    $previewResponse->assertOk()
        ->assertHeader('Content-Type', 'image/png')
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');

    expect((string) $previewResponse->headers->get('Content-Disposition'))->toContain('inline');
});

test('result, report, and dashboard pages include 9x16 and 4x5 download links', function () {
    $user = User::factory()->create(['name' => 'Bima Pratama']);
    $session = createCompletedSessionWithResult($user, 'ENFP');

    $storyUrl = route('hasil.story', $session);

    $this->actingAs($user)
        ->get(route('hasil.show', $session))
        ->assertOk()
        ->assertSee($storyUrl, false)
        ->assertSee('format=9x16', false)
        ->assertSee('format=4x5', false)
        ->assertSee('Card 9:16')
        ->assertSee('Card 4:5');

    $this->actingAs($user)
        ->get(route('laporan.show', $session))
        ->assertOk()
        ->assertSee('format=9x16', false)
        ->assertSee('format=4x5', false);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('format=9x16', false)
        ->assertSee('format=4x5', false)
        ->assertSee('Card 9:16')
        ->assertSee('Card 4:5');
});

test('story card route enforces authentication, ownership, admin access, and completion', function () {
    $owner = User::factory()->create(['name' => 'Pemilik Sesi']);
    $otherUser = User::factory()->create(['name' => 'Pengguna Lain']);
    $admin = User::factory()->create(['name' => 'Admin TipeKamu', 'role' => 'admin']);

    $completedSession = createCompletedSessionWithResult($owner, 'INTJ');

    // Guest redirected to login
    $this->get(route('hasil.story', $completedSession))
        ->assertRedirect(route('login'));

    // Another regular user gets 403
    $this->actingAs($otherUser)
        ->get(route('hasil.story', $completedSession))
        ->assertForbidden();

    // Admin can access
    $this->actingAs($admin)
        ->get(route('hasil.story', $completedSession))
        ->assertOk()
        ->assertHeader('Content-Type', 'image/png');

    // Incomplete session redirects to quiz
    $incompleteSession = TestSession::query()->create([
        'user_id' => $owner->id,
        'status' => 'in_progress',
        'started_at' => now(),
    ]);

    $this->actingAs($owner)
        ->get(route('hasil.story', $incompleteSession))
        ->assertRedirect(route('tes.quiz', $incompleteSession));
});
