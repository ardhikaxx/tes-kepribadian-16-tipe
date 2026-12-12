<?php

namespace App\Http\Controllers;

use App\Models\TestSession;
use App\Services\DokuPaymentService;
use App\Services\StoryCardService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class TestResultController extends Controller
{
    public function show(Request $request, TestSession $testSession, DokuPaymentService $doku): View|RedirectResponse
    {
        $this->authorizeResult($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        $testSession->loadMissing(['result.personalityType', 'user', 'paidReportPayment']);
        $result = $testSession->result;

        if (! $result) {
            return redirect()->route('tes.analisis', $testSession);
        }

        $type = $result->personalityType;
        $snapshot = $result->generated_report_snapshot_json;

        return view('results.show', [
            'session' => $testSession,
            'result' => $result,
            'type' => $type,
            'snapshot' => $snapshot,
            'axes' => $result->axis_percentages_json ?? [],
            'flexibleAxes' => $result->flexible_axes_json ?? [],
            'preferredName' => $snapshot['preferred_name'] ?? $testSession->preferred_name ?? $testSession->user?->name ?? 'Sahabat',
            'hasPaidPdfAccess' => $testSession->hasPaidPdfAccess(),
            'pdfPrice' => $doku->pdfPrice(),
        ]);
    }

    public function storyCard(Request $request, TestSession $testSession, StoryCardService $storyCardService): Response|RedirectResponse
    {
        $this->authorizeResult($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        $testSession->loadMissing(['result.personalityType', 'user']);
        $result = $testSession->result;

        if (! $result) {
            return redirect()->route('tes.analisis', $testSession);
        }

        $format = $storyCardService->normalizeFormat($request->query('format'));

        return $storyCardService->response($result, $request->boolean('preview'), $format)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    private function authorizeResult(Request $request, TestSession $testSession): void
    {
        $user = $request->user();
        if (! $user || ($testSession->user_id !== $user->id && ! $user->isAdmin())) {
            abort(403, 'Anda tidak berwenang melihat hasil tes ini.');
        }
    }
}
