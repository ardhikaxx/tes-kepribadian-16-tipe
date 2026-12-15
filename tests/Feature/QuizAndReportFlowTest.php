<?php

use App\Models\QuizQuestion;
use App\Models\ReportPayment;
use App\Models\ReportSectionTemplate;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('first question preview on atlas is carried over into test session after registration', function () {
    $firstQ = QuizQuestion::query()->active()->ordered()->firstOrFail();

    $this->post('/coba-pertanyaan-pertama', [
        'question_id' => $firstQ->id,
        'answer_choice' => 'B',
    ])->assertRedirect(route('register'));

    $this->post('/daftar', [
        'name' => 'Nadia Sari',
        'email' => 'nadia@example.com',
        'phone' => '081211112222',
        'password' => 'Rahasia123!',
        'password_confirmation' => 'Rahasia123!',
    ])->assertRedirect(route('tes.start'));

    $this->get('/tes')->assertRedirect();

    $session = TestSession::query()->where('user_id', auth()->id())->firstOrFail();
    $savedAnswer = $session->answers()->first();

    expect($session->answers()->count())->toBe(1)
        ->and($savedAnswer?->resolvedChoice())->toBe('B');
});

test('full 60-pair quiz flow computes TipekamuMBTI score, builds immutable 30-section snapshot, and downloads PDF', function () {
    $user = User::factory()->create(['name' => 'Alya Rahman']);
    $this->actingAs($user);

    // Start test session
    $this->get('/tes')->assertRedirect();
    $session = TestSession::query()->where('user_id', $user->id)->firstOrFail();

    $questions = QuizQuestion::query()->active()->ordered()->get();
    expect($questions)->toHaveCount(60);

    // Answer 60 questions -> EI: 5 A / 10 B (I 67%), SN: 6 A / 9 B (N 60%), TF: 10 A / 5 B (T 67%), JP: 11 A / 4 B (J 73%) => INTJ
    $groupCounters = ['EI' => 0, 'SN' => 0, 'TF' => 0, 'JP' => 0];
    $targetA = ['EI' => 5, 'SN' => 6, 'TF' => 10, 'JP' => 11];

    foreach ($questions as $index => $q) {
        $dim = $q->dimension_code;
        $groupCounters[$dim]++;
        $choice = $groupCounters[$dim] <= $targetA[$dim] ? 'A' : 'B';

        $res = $this->postJson(route('tes.answer', $session), [
            'question_id' => $q->id,
            'answer_choice' => $choice,
            'time_spent_ms' => 1200,
            'question_index' => $index,
        ]);

        $res->assertOk()->assertJson(['ok' => true]);

        if ($index === 14) {
            $res->assertJson(['checkpoint_step' => 15]);
        } elseif ($index === 29) {
            $res->assertJson(['checkpoint_step' => 30]);
        } elseif ($index === 44) {
            $res->assertJson(['checkpoint_step' => 45]);
        }
    }

    // Checkpoints are reachable
    $this->get(route('tes.checkpoint', [$session, 15]))->assertOk()->assertSee('Checkpoint 1');
    $this->get(route('tes.checkpoint', [$session, 30]))->assertOk()->assertSee('Checkpoint 2');
    $this->get(route('tes.checkpoint', [$session, 45]))->assertOk()->assertSee('Checkpoint 3');

    // Test upsert: update question 1 answer and verify count remains 60
    $this->postJson(route('tes.answer', $session), [
        'question_id' => $questions->first()->id,
        'answer_choice' => 'A',
        'time_spent_ms' => 900,
        'question_index' => 0,
    ])->assertOk();
    expect($session->answers()->count())->toBe(60);

    // Context personalization does NOT change result type
    $this->post(route('tes.konteks.store', $session), [
        'preferred_name' => 'Alya',
        'gender' => 'Perempuan',
        'work_situation' => 'Bekerja penuh waktu',
        'family_context' => 'Tinggal sendiri',
    ])->assertRedirect(route('tes.analisis', $session));

    // Process analysis on server
    $analysisResponse = $this->postJson(route('tes.analisis.proses', $session));
    $analysisResponse->assertOk()->assertJson([
        'ok' => true,
        'type_code' => 'INTJ',
    ]);

    $session->refresh();
    $result = TestResult::query()->where('test_session_id', $session->id)->firstOrFail();

    expect($session->status)->toBe(TestSession::STATUS_COMPLETED)
        ->and($result->result_type_code)->toBe('INTJ')
        ->and($result->raw_scores_json)->toBe([
            'E' => 5, 'I' => 10,
            'S' => 6, 'N' => 9,
            'T' => 10, 'F' => 5,
            'J' => 11, 'P' => 4,
        ])
        ->and($result->axis_percentages_json['EI']['dominant_percentage'])->toBe(67)
        ->and($result->axis_percentages_json['SN']['dominant_percentage'])->toBe(60)
        ->and($result->axis_percentages_json['TF']['dominant_percentage'])->toBe(67)
        ->and($result->axis_percentages_json['JP']['dominant_percentage'])->toBe(73)
        ->and(count($result->generated_report_snapshot_json['sections']))->toBe(30)
        ->and($result->generated_report_snapshot_json['type']['cognitive_stack'])->toBe('Ni – Te – Fi – Se');

    // Completed session cannot be mutated via answer endpoint
    $this->postJson(route('tes.answer', $session), [
        'question_id' => $questions->first()->id,
        'answer_choice' => 'B',
    ])->assertForbidden();

    // Results & 30-section Report pages
    $this->get(route('hasil.show', $session))
        ->assertOk()
        ->assertSee('INTJ')
        ->assertSee('Pemilik Laporan:')
        ->assertSee('Baca Pratinjau Laporan (Bagian 1–5)')
        ->assertSee('Unduh Laporan PDF')
        ->assertDontSee('PDF Gratis');

    $this->get(route('laporan.show', $session))
        ->assertOk()
        ->assertDontSee('Rencana 30 hari')
        ->assertSee('Bagian 6–30 Terkunci')
        ->assertSee('Cara kerja pikiranmu')
        ->assertSee('67%')
        ->assertSee('data-report-protection="active"', false)
        ->assertSee('tk-report-protected-zone', false)
        ->assertSee('id="reportPrivacyShield"', false)
        ->assertSee('id="reportPrintBlockedNotice"', false)
        ->assertDontSee('reportShieldTitle', false)
        ->assertDontSee('reportShieldTimerBox', false)
        ->assertSee('report-protection.js', false);

    // Snapshot remains immutable even if admin modifies a template later
    ReportSectionTemplate::query()
        ->where('section_number', 2)
        ->where('personality_type_code', 'INTJ')
        ->update(['section_title' => 'Judul Baru Setelah Selesai']);

    $this->get(route('laporan.show', $session))
        ->assertOk()
        ->assertSee('Cara membaca laporan ini')
        ->assertDontSee('Judul Baru Setelah Selesai');

    // PDF Download requires payment before unlocking
    $this->get(route('laporan.pdf', $session))
        ->assertRedirect(route('laporan.pembayaran.show', $session));

    ReportPayment::query()->create([
        'user_id' => $user->id,
        'test_session_id' => $session->id,
        'invoice_number' => 'TKPDF-TEST-0001',
        'amount' => 189000,
        'currency' => 'IDR',
        'status' => ReportPayment::STATUS_PAID,
        'payment_channel' => 'QRIS',
        'paid_at' => now(),
    ]);

    // Verify rendered PDF view contains "PEMILIK LAPORAN" (not "DATA PESERTA") & filled owner details + percentages
    $pdfHtml = view('pdf.report', [
        'result' => $result,
        'session' => $session,
        'type' => $result->personalityType,
        'snapshot' => $result->generated_report_snapshot_json,
        'axes' => $result->axis_percentages_json,
        'dimensionCards' => $result->generated_report_snapshot_json['dimension_cards'],
        'flexibleAxes' => $result->flexible_axes_json,
        'illustrationDataUri' => null,
        'headerLogoLockupDataUri' => null,
        'topMatches' => ['ENFP', 'ENTP'],
        'topStrengths' => ['Berpikir jangka panjang', 'Mandiri secara pemikiran', 'Merancang sistem yang efisien'],
        'threeWords' => 'visioner, mandiri, tajam',
        'cognitiveStack' => 'Ni – Te – Fi – Se',
        'siteName' => 'TipeKamu',
        'disclaimer' => 'Asesmen TipeKamu bersifat edukatif.',
    ])->render();

    expect($pdfHtml)->toContain('PEMILIK LAPORAN')
        ->not->toContain('DATA PESERTA')
        ->and($pdfHtml)->toContain('Alya')
        ->and($pdfHtml)->toContain('Ni – Te – Fi – Se')
        ->and($pdfHtml)->toContain('Introvert (I) 67%');

    $pdfResponse = $this->get(route('laporan.pdf', $session));
    $pdfResponse->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow');
    expect($pdfResponse->headers->get('content-type'))->toContain('application/pdf')
        ->and(str_starts_with($pdfResponse->getContent(), '%PDF'))->toBeTrue();
});

test('user cannot access another users quiz, result, report, or pdf via uuid (IDOR protection)', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();

    $session = TestSession::query()->create([
        'user_id' => $owner->id,
        'preferred_name' => 'Pemilik',
        'status' => TestSession::STATUS_IN_PROGRESS,
    ]);

    $firstQ = QuizQuestion::query()->active()->firstOrFail();

    $this->actingAs($intruder);
    $this->get(route('tes.quiz', $session))->assertForbidden();
    $this->postJson(route('tes.answer', $session), [
        'question_id' => $firstQ->id,
        'answer_choice' => 'A',
    ])->assertForbidden();
    $this->get(route('hasil.show', $session))->assertForbidden();
    $this->get(route('laporan.show', $session))->assertForbidden();
    $this->get(route('laporan.pdf', $session))->assertForbidden();
});

test('restarting test does not delete previously completed test history', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $completedSession = TestSession::query()->create([
        'user_id' => $user->id,
        'status' => TestSession::STATUS_COMPLETED,
        'completed_at' => now()->subDay(),
    ]);

    $inProgressSession = TestSession::query()->create([
        'user_id' => $user->id,
        'status' => TestSession::STATUS_IN_PROGRESS,
    ]);

    $this->post(route('tes.restart'))->assertRedirect();

    expect(TestSession::query()->where('id', $completedSession->id)->exists())->toBeTrue()
        ->and(TestSession::query()->where('id', $inProgressSession->id)->exists())->toBeFalse();
});

test('admin report inspection page does not load user anti-capture lock', function () {
    $user = User::factory()->create(['name' => 'Rafi Pratama']);
    $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

    $this->actingAs($user);
    $this->get('/tes')->assertRedirect();
    $session = TestSession::query()->where('user_id', $user->id)->firstOrFail();

    $questions = QuizQuestion::query()->active()->ordered()->get();
    foreach ($questions as $index => $q) {
        $this->postJson(route('tes.answer', $session), [
            'question_id' => $q->id,
            'answer_choice' => 'A',
            'time_spent_ms' => 500,
            'question_index' => $index,
        ])->assertOk();
    }

    $this->postJson(route('tes.analisis.proses', $session))->assertOk();

    $this->actingAs($admin)
        ->get(route('admin.test-sessions.report', $session))
        ->assertOk()
        ->assertDontSee('data-report-protection="active"', false)
        ->assertDontSee('report-protection.js', false);
});
