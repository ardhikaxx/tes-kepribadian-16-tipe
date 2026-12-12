<?php

namespace App\Services;

use App\Models\ReportPayment;
use App\Models\TestSession;
use App\Models\User;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class DokuPaymentService
{
    public function pdfPrice(): int
    {
        return max(1000, (int) config('services.doku.pdf_price', 189000));
    }

    public function isConfigured(): bool
    {
        return $this->clientId() !== '' && $this->secretKey() !== '';
    }

    public function isProduction(): bool
    {
        return (bool) config('services.doku.is_production', false);
    }

    public function baseUrl(): string
    {
        return $this->isProduction()
            ? 'https://api.doku.com'
            : 'https://api-sandbox.doku.com';
    }

    public function createOrReuseCheckout(TestSession $session, User $user): ReportPayment
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kredensial DOKU Payment Gateway belum dikonfigurasi.');
        }

        $session->loadMissing('result');
        $amount = $this->pdfPrice();

        $existing = ReportPayment::query()
            ->where('test_session_id', $session->id)
            ->where('status', ReportPayment::STATUS_PENDING)
            ->where('amount', $amount)
            ->latest('id')
            ->first();

        if ($existing && $existing->isReusablePending()) {
            return $existing;
        }

        $dueMinutes = max(5, (int) config('services.doku.payment_due_minutes', 60));
        $invoiceNumber = 'TKPDF-'.now()->format('ymdHis').'-'.strtoupper(Str::random(5));
        $requestId = (string) Str::uuid();
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');
        $requestTarget = '/checkout/v1/payment';
        $typeCode = $session->result?->result_type_code ?? 'MBTI';

        $customer = [
            'id' => 'USER-'.$user->id,
            'name' => Str::limit(trim($session->preferred_name ?: $user->name), 50, ''),
            'email' => $user->email,
        ];

        $normalizedPhone = preg_replace('/[^\d]/', '', (string) $user->phone) ?? '';
        if ($normalizedPhone !== '') {
            $customer['phone'] = Str::limit($normalizedPhone, 20, '');
        }

        $payload = [
            'order' => [
                'amount' => $amount,
                'invoice_number' => $invoiceNumber,
                'currency' => 'IDR',
                'callback_url' => route('laporan.pembayaran.selesai', $session),
                'callback_url_cancel' => route('laporan.pembayaran.show', $session),
                'auto_redirect' => true,
                'line_items' => [
                    [
                        'id' => 'PDF-'.$typeCode,
                        'name' => "Laporan Kepribadian PDF 22 Bagian ({$typeCode})",
                        'quantity' => 1,
                        'price' => $amount,
                    ],
                ],
            ],
            'payment' => [
                'payment_due_date' => $dueMinutes,
            ],
            'customer' => $customer,
        ];

        $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
        $digest = $this->generateDigest($rawBody);
        $signature = $this->generateSignature(
            $this->clientId(),
            $requestId,
            $timestamp,
            $requestTarget,
            $this->secretKey(),
            $digest,
        );

        $response = Http::connectTimeout(5)
            ->timeout(15)
            ->withOptions($this->caBundleOption())
            ->withHeaders([
                'Client-Id' => $this->clientId(),
                'Request-Id' => $requestId,
                'Request-Timestamp' => $timestamp,
                'Signature' => $signature,
                'Content-Type' => 'application/json',
            ])
            ->withBody($rawBody, 'application/json')
            ->post($this->baseUrl().$requestTarget);

        if (! $response->successful()) {
            Log::warning('DOKU Checkout API request failed.', [
                'status' => $response->status(),
                'invoice_number' => $invoiceNumber,
                'body' => $response->json() ?? $response->body(),
            ]);

            throw new RuntimeException('Gagal membuat sesi pembayaran DOKU. Silakan coba beberapa saat lagi.');
        }

        $responseData = $response->json();
        $paymentUrl = (string) data_get($responseData, 'response.payment.url', '');
        if ($paymentUrl === '') {
            Log::warning('DOKU Checkout response missing payment URL.', [
                'invoice_number' => $invoiceNumber,
                'response' => $responseData,
            ]);

            throw new RuntimeException('DOKU tidak mengembalikan URL pembayaran yang valid.');
        }

        return ReportPayment::query()->create([
            'user_id' => $user->id,
            'test_session_id' => $session->id,
            'invoice_number' => $invoiceNumber,
            'amount' => $amount,
            'currency' => 'IDR',
            'status' => ReportPayment::STATUS_PENDING,
            'doku_payment_url' => $paymentUrl,
            'doku_token_id' => data_get($responseData, 'response.payment.token_id'),
            'doku_request_id' => $requestId,
            'expires_at' => now()->addMinutes($dueMinutes),
            'last_payload_json' => is_array($responseData) ? $responseData : null,
        ]);
    }

    public function syncPaymentStatus(ReportPayment $payment): ReportPayment
    {
        if (! $this->isConfigured() || $payment->isPaid()) {
            return $payment;
        }

        $requestTarget = '/orders/v1/status/'.$payment->invoice_number;
        $requestId = (string) Str::uuid();
        $timestamp = gmdate('Y-m-d\TH:i:s\Z');
        $signature = $this->generateSignature(
            $this->clientId(),
            $requestId,
            $timestamp,
            $requestTarget,
            $this->secretKey(),
        );

        try {
            $response = Http::connectTimeout(5)
                ->timeout(12)
                ->retry([150, 400], 0, function (Throwable $exception): bool {
                    return $exception instanceof ConnectionException
                        || ($exception instanceof RequestException
                            && ($exception->response->serverError() || $exception->response->status() === 429));
                }, throw: false)
                ->withOptions($this->caBundleOption())
                ->withHeaders([
                    'Client-Id' => $this->clientId(),
                    'Request-Id' => $requestId,
                    'Request-Timestamp' => $timestamp,
                    'Signature' => $signature,
                ])
                ->get($this->baseUrl().$requestTarget);
        } catch (Throwable $exception) {
            Log::warning('DOKU Check Status API error.', [
                'invoice_number' => $payment->invoice_number,
                'message' => $exception->getMessage(),
            ]);

            return $payment;
        }

        if (! $response->successful()) {
            return $payment;
        }

        $payload = $response->json();
        if (! is_array($payload)) {
            return $payment;
        }

        return DB::transaction(function () use ($payment, $payload): ReportPayment {
            $locked = ReportPayment::query()
                ->whereKey($payment->id)
                ->lockForUpdate()
                ->first();

            if (! $locked) {
                return $payment;
            }

            return $this->applyGatewayStatus($locked, $payload);
        });
    }

    public function verifyWebhookSignature(Request $request): bool
    {
        if (! $this->isConfigured()) {
            return false;
        }

        $incomingClientId = (string) $request->header('Client-Id', '');
        $requestId = (string) $request->header('Request-Id', '');
        $timestamp = (string) $request->header('Request-Timestamp', '');
        $incomingSignature = (string) $request->header('Signature', '');

        if ($incomingClientId === '' || $requestId === '' || $timestamp === '' || $incomingSignature === '') {
            return false;
        }

        if (! hash_equals($this->clientId(), $incomingClientId)) {
            return false;
        }

        $rawBody = (string) $request->getContent();
        $digest = $this->generateDigest($rawBody);
        $requestTarget = '/'.ltrim($request->path(), '/');

        $expectedSignature = $this->generateSignature(
            $incomingClientId,
            $requestId,
            $timestamp,
            $requestTarget,
            $this->secretKey(),
            $digest,
        );

        return hash_equals($expectedSignature, $incomingSignature);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function handleNotificationPayload(array $payload): ?ReportPayment
    {
        $invoiceNumber = trim((string) data_get($payload, 'order.invoice_number', ''));
        if ($invoiceNumber === '') {
            return null;
        }

        return DB::transaction(function () use ($invoiceNumber, $payload): ?ReportPayment {
            $payment = ReportPayment::query()
                ->where('invoice_number', $invoiceNumber)
                ->lockForUpdate()
                ->first();

            if (! $payment) {
                return null;
            }

            return $this->applyGatewayStatus($payment, $payload);
        });
    }

    public function generateDigest(string $rawBody): string
    {
        return base64_encode(hash('sha256', $rawBody, true));
    }

    public function generateSignature(
        string $clientId,
        string $requestId,
        string $timestamp,
        string $requestTarget,
        string $secretKey,
        ?string $digest = null,
    ): string {
        $lines = [
            "Client-Id:{$clientId}",
            "Request-Id:{$requestId}",
            "Request-Timestamp:{$timestamp}",
            "Request-Target:{$requestTarget}",
        ];

        if ($digest !== null) {
            $lines[] = "Digest:{$digest}";
        }

        $componentString = implode("\n", $lines);
        $hash = hash_hmac('sha256', $componentString, $secretKey, true);

        return 'HMACSHA256='.base64_encode($hash);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    private function applyGatewayStatus(ReportPayment $payment, array $payload): ReportPayment
    {
        if ($payment->isPaid()) {
            return $payment;
        }

        $txStatus = strtoupper(trim((string) data_get($payload, 'transaction.status', '')));
        $channel = data_get($payload, 'channel.id')
            ?? data_get($payload, 'service.id')
            ?? data_get($payload, 'payment.payment_method_types.0');

        $channelString = is_string($channel) && trim($channel) !== ''
            ? Str::limit(trim($channel), 60, '')
            : $payment->payment_channel;

        if (in_array($txStatus, ['SUCCESS', 'PAID'], true)) {
            $orderAmount = data_get($payload, 'order.amount');
            if ($orderAmount !== null && (int) $orderAmount !== (int) $payment->amount) {
                Log::warning('DOKU payment amount mismatch ignored.', [
                    'invoice_number' => $payment->invoice_number,
                    'expected_amount' => $payment->amount,
                    'received_amount' => $orderAmount,
                ]);

                return $payment;
            }

            $payment->update([
                'status' => ReportPayment::STATUS_PAID,
                'payment_channel' => $channelString,
                'paid_at' => now(),
                'last_payload_json' => $payload,
            ]);

            return $payment->fresh();
        }

        if ($txStatus === 'EXPIRED') {
            $payment->update([
                'status' => ReportPayment::STATUS_EXPIRED,
                'payment_channel' => $channelString,
                'last_payload_json' => $payload,
            ]);

            return $payment->fresh();
        }

        if ($txStatus === 'FAILED') {
            $payment->update([
                'status' => ReportPayment::STATUS_FAILED,
                'payment_channel' => $channelString,
                'last_payload_json' => $payload,
            ]);

            return $payment->fresh();
        }

        $payment->update([
            'payment_channel' => $channelString,
            'last_payload_json' => $payload,
        ]);

        return $payment->fresh();
    }

    private function clientId(): string
    {
        return trim((string) config('services.doku.client_id', ''));
    }

    private function secretKey(): string
    {
        return trim((string) config('services.doku.secret_key', ''));
    }

    /**
     * @return array<string, string>
     */
    private function caBundleOption(): array
    {
        $configured = trim((string) config('services.doku.ca_bundle', ''));
        if ($configured !== '' && is_file($configured)) {
            return ['verify' => $configured];
        }

        if ((string) ini_get('curl.cainfo') === '' && (string) ini_get('openssl.cafile') === '') {
            $xamppBundle = 'C:\\xampp\\apache\\bin\\curl-ca-bundle.crt';
            if (is_file($xamppBundle)) {
                return ['verify' => $xamppBundle];
            }
        }

        return [];
    }
}
