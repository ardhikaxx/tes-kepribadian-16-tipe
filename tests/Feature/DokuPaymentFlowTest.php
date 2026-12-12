<?php

use App\Models\PersonalityType;
use App\Models\ReportPayment;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Models\User;
use App\Services\DokuPaymentService;
use App\Services\PersonalityReportService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Http\Client\Request as HttpClientRequest;
use Illuminate\Support\Facades\Http;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);

    config()->set('services.doku.client_id', 'MCH-TEST-CLIENT-001');
    config()->set('services.doku.secret_key', 'SK-TEST-SECRET-KEY-12345');
    config()->set('services.doku.is_production', false);
    config()->set('services.doku.payment_due_minutes', 60);
    config()->set('services.doku.pdf_price', 189000);
});

function createCompletedSessionForPayment(User $user, string $typeCode = 'INTJ'): TestSession
{
    $session = TestSession::query()->create([
        'user_id' => $user->id,
        'preferred_name' => $user->name,
        'gender' => 'Perempuan',
        'work_situation' => 'Bekerja penuh waktu',
        'family_context' => 'Tinggal sendiri',
        'current_question_index' => 48,
        'status' => TestSession::STATUS_COMPLETED,
        'started_at' => now()->subMinutes(15),
        'completed_at' => now(),
    ]);

    $type = PersonalityType::query()->where('type_code', $typeCode)->firstOrFail();

    $scoringData = [
        'axis_percentages' => [
            'EI' => ['dominant_letter' => $typeCode[0], 'dominant_percentage' => 72, 'is_flexible' => false, 'dominant_label' => 'Introvert', 'left_letter' => 'E', 'right_letter' => 'I', 'left_label' => 'Ekstrovert', 'right_label' => 'Introvert', 'left_pct' => 28, 'right_pct' => 72],
            'SN' => ['dominant_letter' => $typeCode[1], 'dominant_percentage' => 68, 'is_flexible' => false, 'dominant_label' => 'Intuition', 'left_letter' => 'S', 'right_letter' => 'N', 'left_label' => 'Sensing', 'right_label' => 'Intuition', 'left_pct' => 32, 'right_pct' => 68],
            'TF' => ['dominant_letter' => $typeCode[2], 'dominant_percentage' => 75, 'is_flexible' => false, 'dominant_label' => 'Thinking', 'left_letter' => 'T', 'right_letter' => 'F', 'left_label' => 'Thinking', 'right_label' => 'Feeling', 'left_pct' => 75, 'right_pct' => 25],
            'JP' => ['dominant_letter' => $typeCode[3], 'dominant_percentage' => 70, 'is_flexible' => false, 'dominant_label' => 'Judging', 'left_letter' => 'J', 'right_letter' => 'P', 'left_label' => 'Judging', 'right_label' => 'Perceiving', 'left_pct' => 70, 'right_pct' => 30],
        ],
        'flexible_axes' => [],
    ];

    $snapshot = app(PersonalityReportService::class)->buildReportSnapshot($session, $type, $scoringData);

    TestResult::query()->create([
        'test_session_id' => $session->id,
        'user_id' => $user->id,
        'result_type_code' => $typeCode,
        'raw_scores_json' => ['EI' => -10, 'SN' => 8, 'TF' => -12, 'JP' => 9],
        'axis_values_json' => ['EI' => 'I', 'SN' => 'N', 'TF' => 'T', 'JP' => 'J'],
        'axis_percentages_json' => $scoringData['axis_percentages'],
        'flexible_axes_json' => [],
        'generated_report_snapshot_json' => $snapshot,
    ]);

    return $session;
}

test('unpaid user is redirected to Rp 189.000 DOKU payment page when trying to download PDF', function () {
    $user = User::factory()->create(['name' => 'Rina Kartika']);
    $session = createCompletedSessionForPayment($user);

    $this->actingAs($user);

    $this->get(route('hasil.show', $session))
        ->assertOk()
        ->assertSee('Rp 189.000')
        ->assertSee(route('laporan.pembayaran.show', $session));

    $this->get(route('laporan.show', $session))
        ->assertOk()
        ->assertSee('Rp 189.000')
        ->assertSee(route('laporan.pembayaran.show', $session));

    $this->get(route('laporan.pdf', $session))
        ->assertRedirect(route('laporan.pembayaran.show', $session));

    $this->get(route('laporan.pembayaran.show', $session))
        ->assertOk()
        ->assertSee('Rp 189.000')
        ->assertSee('Bayar Rp 189.000 via DOKU');
});

test('user can initiate DOKU checkout and active pending invoice is reused without duplicate API calls', function () {
    Http::preventStrayRequests();

    $user = User::factory()->create([
        'name' => 'Dimas Pratama',
        'email' => 'dimas@example.com',
        'phone' => '081299998888',
    ]);
    $session = createCompletedSessionForPayment($user);

    Http::fake([
        'https://api-sandbox.doku.com/checkout/v1/payment' => Http::response([
            'message' => ['SUCCESS'],
            'response' => [
                'order' => ['invoice_number' => 'TKPDF-261212-ABCDE', 'amount' => '189000'],
                'payment' => [
                    'token_id' => 'tok-doku-12345',
                    'url' => 'https://jokul.doku.com/checkout/link/tok-doku-12345',
                ],
            ],
        ], 200),
    ]);

    $this->actingAs($user);

    $response = $this->post(route('laporan.pembayaran.checkout', $session));
    $response->assertRedirect('https://jokul.doku.com/checkout/link/tok-doku-12345');

    Http::assertSent(function (HttpClientRequest $request) use ($session): bool {
        $payload = json_decode($request->body(), true);

        return $request->url() === 'https://api-sandbox.doku.com/checkout/v1/payment'
            && $request->hasHeader('Client-Id', 'MCH-TEST-CLIENT-001')
            && $request->hasHeader('Request-Id')
            && $request->hasHeader('Request-Timestamp')
            && str_starts_with((string) $request->header('Signature')[0], 'HMACSHA256=')
            && data_get($payload, 'order.amount') === 189000
            && data_get($payload, 'order.currency') === 'IDR'
            && data_get($payload, 'order.callback_url') === route('laporan.pembayaran.selesai', $session);
    });

    $payment = ReportPayment::query()->where('test_session_id', $session->id)->firstOrFail();
    expect($payment->status)->toBe(ReportPayment::STATUS_PENDING)
        ->and($payment->amount)->toBe(189000)
        ->and($payment->doku_token_id)->toBe('tok-doku-12345');

    // Second click reuses existing pending invoice without calling DOKU API again
    $this->post(route('laporan.pembayaran.checkout', $session))
        ->assertRedirect('https://jokul.doku.com/checkout/link/tok-doku-12345');

    Http::assertSentCount(1);
    expect(ReportPayment::query()->where('test_session_id', $session->id)->count())->toBe(1);
});

test('valid DOKU webhook unlocks PDF download while invalid signature or mismatched amount is rejected', function () {
    $user = User::factory()->create(['name' => 'Siti Aminah']);
    $session = createCompletedSessionForPayment($user);

    $payment = ReportPayment::query()->create([
        'user_id' => $user->id,
        'test_session_id' => $session->id,
        'invoice_number' => 'TKPDF-261212-W1234',
        'amount' => 189000,
        'currency' => 'IDR',
        'status' => ReportPayment::STATUS_PENDING,
        'doku_payment_url' => 'https://jokul.doku.com/checkout/link/test',
        'expires_at' => now()->addHour(),
    ]);

    $dokuService = app(DokuPaymentService::class);
    $payload = [
        'order' => [
            'invoice_number' => $payment->invoice_number,
            'amount' => 189000,
        ],
        'transaction' => [
            'status' => 'SUCCESS',
            'date' => '2026-12-12T11:45:00Z',
        ],
        'channel' => [
            'id' => 'QRIS',
        ],
    ];
    $rawBody = json_encode($payload, JSON_THROW_ON_ERROR);

    // 1. Invalid signature is rejected with 401
    $this->postJson(route('webhooks.doku'), $payload, [
        'Client-Id' => 'MCH-TEST-CLIENT-001',
        'Request-Id' => 'req-invalid-001',
        'Request-Timestamp' => '2026-12-12T04:45:00Z',
        'Signature' => 'HMACSHA256=invalidsignature==',
    ])->assertUnauthorized();

    expect($payment->fresh()->status)->toBe(ReportPayment::STATUS_PENDING);

    // 2. Mismatched amount with valid signature does NOT mark paid
    $tamperedPayload = $payload;
    $tamperedPayload['order']['amount'] = 1000;
    $tamperedRaw = json_encode($tamperedPayload, JSON_THROW_ON_ERROR);
    $tamperedSig = $dokuService->generateSignature(
        'MCH-TEST-CLIENT-001',
        'req-tamper-001',
        '2026-12-12T04:45:00Z',
        '/webhooks/doku',
        'SK-TEST-SECRET-KEY-12345',
        $dokuService->generateDigest($tamperedRaw),
    );

    $this->call('POST', route('webhooks.doku'), [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_CLIENT_ID' => 'MCH-TEST-CLIENT-001',
        'HTTP_REQUEST_ID' => 'req-tamper-001',
        'HTTP_REQUEST_TIMESTAMP' => '2026-12-12T04:45:00Z',
        'HTTP_SIGNATURE' => $tamperedSig,
    ], $tamperedRaw)->assertOk();

    expect($payment->fresh()->status)->toBe(ReportPayment::STATUS_PENDING);

    // 3. Valid signature & matching amount unlocks PDF
    $validSig = $dokuService->generateSignature(
        'MCH-TEST-CLIENT-001',
        'req-valid-001',
        '2026-12-12T04:46:00Z',
        '/webhooks/doku',
        'SK-TEST-SECRET-KEY-12345',
        $dokuService->generateDigest($rawBody),
    );

    $this->call('POST', route('webhooks.doku'), [], [], [], [
        'CONTENT_TYPE' => 'application/json',
        'HTTP_CLIENT_ID' => 'MCH-TEST-CLIENT-001',
        'HTTP_REQUEST_ID' => 'req-valid-001',
        'HTTP_REQUEST_TIMESTAMP' => '2026-12-12T04:46:00Z',
        'HTTP_SIGNATURE' => $validSig,
    ], $rawBody)->assertOk()->assertJson(['ok' => true, 'processed' => true]);

    $payment->refresh();
    expect($payment->status)->toBe(ReportPayment::STATUS_PAID)
        ->and($payment->payment_channel)->toBe('QRIS')
        ->and($payment->paid_at)->not->toBeNull();

    // User can now download the PDF report
    $this->actingAs($user);
    $pdfResponse = $this->get(route('laporan.pdf', $session));
    $pdfResponse->assertOk();
    expect(str_starts_with($pdfResponse->getContent(), '%PDF'))->toBeTrue();
});

test('callback return and manual check status query DOKU order status API to unlock PDF', function () {
    Http::preventStrayRequests();

    $user = User::factory()->create(['name' => 'Budi Hartono']);
    $session = createCompletedSessionForPayment($user);

    $payment = ReportPayment::query()->create([
        'user_id' => $user->id,
        'test_session_id' => $session->id,
        'invoice_number' => 'TKPDF-261212-SYNC1',
        'amount' => 189000,
        'currency' => 'IDR',
        'status' => ReportPayment::STATUS_PENDING,
        'doku_payment_url' => 'https://jokul.doku.com/checkout/link/sync1',
        'expires_at' => now()->addHour(),
    ]);

    Http::fake([
        "https://api-sandbox.doku.com/orders/v1/status/{$payment->invoice_number}" => Http::response([
            'order' => [
                'invoice_number' => $payment->invoice_number,
                'amount' => 189000,
            ],
            'transaction' => [
                'status' => 'SUCCESS',
            ],
            'service' => [
                'id' => 'VIRTUAL_ACCOUNT_BCA',
            ],
        ], 200),
    ]);

    $this->actingAs($user);

    $this->get(route('laporan.pembayaran.selesai', $session))
        ->assertRedirect(route('laporan.pembayaran.show', $session));

    Http::assertSent(function (HttpClientRequest $request) use ($payment): bool {
        return $request->method() === 'GET'
            && $request->url() === "https://api-sandbox.doku.com/orders/v1/status/{$payment->invoice_number}"
            && $request->hasHeader('Client-Id', 'MCH-TEST-CLIENT-001')
            && str_starts_with((string) $request->header('Signature')[0], 'HMACSHA256=');
    });

    $payment->refresh();
    expect($payment->status)->toBe(ReportPayment::STATUS_PAID)
        ->and($payment->payment_channel)->toBe('VIRTUAL_ACCOUNT_BCA')
        ->and($payment->formattedPaymentChannel())->toBe('Virtual Account BCA');

    $this->get(route('laporan.pembayaran.show', $session))
        ->assertOk()
        ->assertSee('Virtual Account BCA')
        ->assertDontSee('VIRTUAL_ACCOUNT_BCA');
});

test('user cannot access or trigger payment for another users test session and admin can view payments index', function () {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $session = createCompletedSessionForPayment($owner);

    $this->actingAs($intruder);
    $this->get(route('laporan.pembayaran.show', $session))->assertForbidden();
    $this->post(route('laporan.pembayaran.checkout', $session))->assertForbidden();
    $this->get(route('laporan.pembayaran.selesai', $session))->assertForbidden();
    $this->post(route('laporan.pembayaran.cek', $session))->assertForbidden();

    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $this->actingAs($admin);
    $adminPaymentsPage = $this->get(route('admin.payments.index'))->assertOk();
    expect($adminPaymentsPage->viewData('payments')->perPage())->toBe(15);
});
