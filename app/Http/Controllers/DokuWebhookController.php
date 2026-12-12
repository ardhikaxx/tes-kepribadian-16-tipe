<?php

namespace App\Http\Controllers;

use App\Services\DokuPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class DokuWebhookController extends Controller
{
    public function __invoke(Request $request, DokuPaymentService $doku): JsonResponse
    {
        if (! $doku->verifyWebhookSignature($request)) {
            Log::warning('Rejected DOKU webhook due to invalid signature.', [
                'client_id' => $request->header('Client-Id'),
                'request_id' => $request->header('Request-Id'),
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'ok' => false,
                'message' => 'Invalid signature.',
            ], 401);
        }

        $payload = json_decode((string) $request->getContent(), true);
        if (! is_array($payload) || empty(data_get($payload, 'order.invoice_number'))) {
            return response()->json([
                'ok' => false,
                'message' => 'Invalid notification payload.',
            ], 400);
        }

        $payment = $doku->handleNotificationPayload($payload);

        return response()->json([
            'ok' => true,
            'processed' => $payment !== null,
        ]);
    }
}
