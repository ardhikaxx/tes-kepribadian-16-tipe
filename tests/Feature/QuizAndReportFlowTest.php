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
        'answer_value' => 5,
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
    expect($session->answers()->count())->toBe(1)
        ->and($session->answers()->first()->answer_value)->toBe(5);
});

test('full 48-question quiz flow computes score, builds immutable 22-section snapshot, and downloads PDF', function () {
    $user = User::factory()->create(['name' => 'Alya Rahman']);
    $this->actingAs($user);

    // Start test session
    $this->get('/tes')->assertRedirect();
    $session = TestSession::query()->where('user_id', $user->id)->firstOrFail();

    $questions = QuizQuestion::query()->active()->ordered()->get();
    expect($questions)->toHaveCount(48);

    // Answer all 48 questions such that EI -> I, SN -> N, TF -> T, JP -> J (INTJ)
    foreach ($questions as $index => $q) {
        $desiredVal = match ($q->dimension_code) {
            'EI' => $q->is_reversed ? 5 : 1, // -> I
            'SN' => $q->is_reversed ? 1 : 5, // -> N
            'TF' => $q->is_reversed ? 5 : 1, // -> T
            'JP' => $q->is_reversed ? 1 : 5, // -> J
        };

        $res = $this->postJson(route('tes.answer', $session), [
            'question_id' => $q->id,
            'answer_value' => $desiredVal,
            'time_spent_ms' => 1200,
            'question_index' => $index,
        ]);

        $res->assertOk()->assertJson(['ok' => true]);

        if ($index === 11) {
            $res->assertJson(['checkpoint_step' => 12]);
        } elseif ($index === 23) {
            $res->assertJson(['checkpoint_step' => 24]);
        } elseif ($index === 35) {
            $res->assertJson(['checkpoint_step' => 36]);
        }
    }

    // Checkpoints are reachable
    $this->get(route('tes.checkpoint', [$session, 12]))->assertOk()->assertSee('Checkpoint 1');
    $this->get(route('tes.checkpoint', [$session, 24]))->assertOk()->assertSee('Checkpoint 2');
    $this->get(route('tes.checkpoint', [$session, 36]))->assertOk()->assertSee('Checkpoint 3');

    // Test upsert: update question 1 answer and verify count remains 48
    $this->postJson(route('tes.answer', $session), [
        'question_id' => $questions->first()->id,
        'answer_value' => $questions->first()->is_reversed ? 5 : 1,
        'time_spent_ms' => 900,
        'question_index' => 0,
    ])->assertOk();
    expect($session->answers()->count())->toBe(48);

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
        ->and(count($result->generated_report_snapshot_json['sections']))->toBe(22)
        ->and(count($result->generated_report_snapshot_json['compatibility_matrix']))->toBe(16);

    // Completed session cannot be mutated via answer endpoint
    $this->postJson(route('tes.answer', $session), [
        'question_id' => $questions->first()->id,
        'answer_value' => 3,
    ])->assertForbidden();

    // Results & 22-section Report pages
    $this->get(route('hasil.show', $session))
        ->assertOk()
        ->assertSee('INTJ')
        ->assertSee('Baca Laporan Lengkap 22 Bagian')
        ->assertSee('Unduh Laporan PDF')
        ->assertDontSee('PDF Gratis');

    $this->get(route('laporan.show', $session))
        ->assertOk()
        ->assertSee('Rencana Aksi 30 Hari')
        ->assertSee('Bekerja penuh waktu')
        ->assertSee('data-report-protection="active"', false)
        ->assertSee('tk-report-protected-zone', false)
        ->assertSee('id="reportPrivacyShield"', false)
        ->assertSee('id="reportPrintBlockedNotice"', false)
        ->assertSee('report-protection.js', false);

    // Snapshot remains immutable even if admin modifies a template later
    ReportSectionTemplate::query()
        ->where('section_number', 2)
        ->where('personality_type_code', 'ALL')
        ->update(['section_title' => 'Judul Baru Setelah Selesai']);

    $this->get(route('laporan.show', $session))
        ->assertOk()
        ->assertSee('Cara Kerja Sistem 16 Tipe')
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
        'answer_value' => 4,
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
            'answer_value' => 4,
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
