<?php

namespace App\Http\Controllers;

use App\Models\TestSession;
use App\Services\ReportPdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function show(Request $request, TestSession $testSession): View|RedirectResponse
    {
        $this->authorizeReport($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        $testSession->loadMissing(['result.personalityType', 'user']);
        $result = $testSession->result;

        if (! $result) {
            return redirect()->route('tes.analisis', $testSession);
        }

        $snapshot = $result->generated_report_snapshot_json;

        return view('reports.show', [
            'session' => $testSession,
            'result' => $result,
            'type' => $result->personalityType,
            'snapshot' => $snapshot,
            'sections' => $snapshot['sections'] ?? [],
            'compatibilityMatrix' => $snapshot['compatibility_matrix'] ?? [],
            'axes' => $result->axis_percentages_json ?? [],
            'flexibleAxes' => $result->flexible_axes_json ?? [],
            'preferredName' => $snapshot['preferred_name'] ?? $testSession->preferred_name ?? $testSession->user?->name ?? 'Sahabat',
        ]);
    }

    public function downloadPdf(Request $request, TestSession $testSession, ReportPdfService $pdfService): Response|RedirectResponse
    {
        $this->authorizeReport($request, $testSession);

        if (! $testSession->isCompleted()) {
            return redirect()->route('tes.quiz', $testSession);
        }

        $testSession->loadMissing(['result.personalityType', 'user']);
        $result = $testSession->result;

        if (! $result) {
            return redirect()->route('tes.analisis', $testSession);
        }

        return $pdfService->download($result)
            ->header('X-Robots-Tag', 'noindex, nofollow');
    }

    private function authorizeReport(Request $request, TestSession $testSession): void
    {
        $user = $request->user();
        if (! $user || ($testSession->user_id !== $user->id && ! $user->isAdmin())) {
            abort(403, 'Anda tidak berwenang mengakses laporan ini.');
        }
    }
}
