<?php

namespace App\Http\Controllers;

use App\Http\Requests\Quiz\SaveTestContextRequest;
use App\Http\Requests\Quiz\StoreQuizAnswerRequest;
use App\Models\PersonalityType;
use App\Models\QuizQuestion;
use App\Models\SiteSetting;
use App\Models\TestAnswer;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Services\PersonalityReportService;
use App\Services\PersonalityScoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Request $request, TestSession $testSession): View|RedirectResponse
    {
        $this->authorizeSession($request, $testSession);

        if ($testSession->isCompleted()) {
            return redirect()->route('hasil.show', $testSession);
        }

        $questions = QuizQuestion::query()
            ->active()
            ->ordered()
            ->get([
                'id',
                'question_code',
                'dimension_code',
                'statement_text',
                'statement_a',
                'statement_b',
                'option_a_letter',
                'option_b_letter',
                'sort_order',
            ]);

        $answers = $testSession->answers()
            ->get(['question_id', 'answer_value', 'answer_choice'])
            ->mapWithKeys(fn (TestAnswer $answer): array => [
                $answer->question_id => $answer->resolvedChoice(),
            ])
            ->toArray();

        $totalQuestions = $questions->count();
        $answeredCount = count($answers);

        if ($answeredCount >= $totalQuestions && $totalQuestions > 0 && ! $request->boolean('review')) {
            return redirect()->route('tes.konteks', $testSession);
        }

        // Determine current 0-based index: either requested ?q= (1-based) or first unanswered
        $requestedIndex = $request->query('q') !== null ? max(0, (int) $request->query('q') - 1) : null;
        if ($requestedIndex !== null && $requestedIndex < $totalQuestions) {
            $startIndex = $requestedIndex;
        } else {
            $firstUnanswered = $questions->search(fn ($q): bool => ! array_key_exists($q->id, $answers));
            $startIndex = $firstUnanswered !== false ? (int) $firstUnanswered : max(0, $totalQuestions - 1);
        }

        return view('quiz.show', [
            'session' => $testSession,
            'questions' => $questions,
            'existingAnswers' => $answers,
            'startIndex' => $startIndex,
            'totalQuestions' => $totalQuestions,
        ]);
    }

    public function storeAnswer(
        StoreQuizAnswerRequest $request,
        TestSession $testSession,
        PersonalityScoringService $scoringService,
    ): JsonResponse {
        $validated = $request->validated();
        $choice = $request->resolvedChoice();

        TestAnswer::query()->updateOrCreate(
            [
                'test_session_id' => $testSession->id,
                'question_id' => (int) $validated['question_id'],
            ],
            [
                'answer_value' => $choice === 'A' ? 1 : 2,
                'answer_choice' => $choice,
                'time_spent_ms' => (int) ($validated['time_spent_ms'] ?? 0),
            ]
        );

        $totalQuestions = QuizQuestion::query()->active()->count();
        $answeredCount = $testSession->answers()->count();

        $nextIndex = isset($validated['question_index'])
            ? min($totalQuestions, (int) $validated['question_index'] + 1)
            : min($totalQuestions, $answeredCount);

        $testSession->update([
            'current_question_index' => $nextIndex,
        ]);

        $checkpointStep = null;
        if (in_array($nextIndex, [15, 30, 45], true) && $answeredCount >= $nextIndex && $nextIndex < $totalQuestions) {
            $checkpointStep = $nextIndex;
        }

        $partialScores = null;
        if ($checkpointStep !== null) {
            $partialScores = $scoringService->scorePartialSession($testSession);
        }

        $redirectUrl = null;
        if ($answeredCount >= $totalQuestions && $totalQuestions > 0) {
            $redirectUrl = route('tes.konteks', $testSession);
        }

        return response()->json([
            'ok' => true,
            'answered_count' => $answeredCount,
            'total_questions' => $totalQuestions,
            'next_index' => $nextIndex,
            'checkpoint_step' => $checkpointStep,
            'checkpoint_url' => $checkpointStep ? route('tes.checkpoint', [$testSession, $checkpointStep]) : null,
            'partial_scores' => $partialScores,
            'completed_questions' => $answeredCount >= $totalQuestions,
            'redirect_url' => $redirectUrl,
        ]);
    }

    public function checkpoint(
        Request $request,
        TestSession $testSession,
        int $step,
        PersonalityScoringService $scoringService,
    ): View|RedirectResponse {
        $this->authorizeSession($request, $testSession);

        if ($testSession->isCompleted()) {
            return redirect()->route('hasil.show', $testSession);
        }

        if (! in_array($step, [15, 30, 45], true)) {
            return redirect()->route('tes.quiz', $testSession);
        }

        $answeredCount = $testSession->answers()->count();
        if ($answeredCount < $step) {
            return redirect()->route('tes.quiz', $testSession)
                ->with('swal_info', 'Selesaikan pertanyaan hingga titik checkpoint terlebih dahulu.');
        }

        $partial = $scoringService->scorePartialSession($testSession);
        $settings = SiteSetting::allCached();

        $instructionKey = match ($step) {
            15 => 'checkpoint_1_instruction',
            30 => 'checkpoint_2_instruction',
            default => 'checkpoint_3_instruction',
        };

        return view('quiz.checkpoint', [
            'session' => $testSession,
            'step' => $step,
            'partial' => $partial,
            'instruction' => $settings[$instructionKey] ?? '',
            'continueUrl' => route('tes.quiz', ['testSession' => $testSession, 'q' => $step + 1]),
        ]);
    }

    public function contextForm(Request $request, TestSession $testSession): View|RedirectResponse
    {
        $this->authorizeSession($request, $testSession);

        if ($testSession->isCompleted()) {
            return redirect()->route('hasil.show', $testSession);
        }

        $totalQuestions = QuizQuestion::query()->active()->count();
        $answeredCount = $testSession->answers()->count();

        if ($answeredCount < $totalQuestions) {
            return redirect()->route('tes.quiz', $testSession)
                ->with('swal_warning', "Masih ada pertanyaan yang belum dijawab ({$answeredCount}/{$totalQuestions}). Lengkapi seluruh pernyataan terlebih dahulu.");
        }

        return view('quiz.context', [
            'session' => $testSession,
            'user' => $request->user(),
        ]);
    }

    public function saveContext(SaveTestContextRequest $request, TestSession $testSession): RedirectResponse
    {
        $totalQuestions = QuizQuestion::query()->active()->count();
        $answeredCount = $testSession->answers()->count();

        if ($answeredCount < $totalQuestions) {
            return redirect()->route('tes.quiz', $testSession)
                ->with('swal_warning', "Lengkapi seluruh {$totalQuestions} pasang pernyataan sebelum melanjutkan.");
        }

        $validated = $request->validated();

        $preferredName = trim((string) ($validated['preferred_name'] ?? '')) ?: $request->user()->name;
        $gender = $validated['gender'] ?? 'Lewati';
        $workSituation = trim((string) ($validated['work_situation'] ?? '')) ?: 'Dilewati';
        $familyContext = trim((string) ($validated['family_context'] ?? '')) ?: 'Dilewati';

        $testSession->update([
            'preferred_name' => $preferredName,
            'gender' => $gender,
            'work_situation' => $workSituation,
            'family_context' => $familyContext,
        ]);

        return redirect()->route('tes.analisis', $testSession);
    }

    public function analyze(Request $request, TestSession $testSession): View|RedirectResponse
    {
        $this->authorizeSession($request, $testSession);

        if ($testSession->isCompleted()) {
            return redirect()->route('hasil.show', $testSession);
        }

        $totalQuestions = QuizQuestion::query()->active()->count();
        $answeredCount = $testSession->answers()->count();

        if ($answeredCount < $totalQuestions) {
            return redirect()->route('tes.quiz', $testSession)
                ->with('swal_warning', 'Lengkapi seluruh pernyataan terlebih dahulu.');
        }

        return view('quiz.analyze', [
            'session' => $testSession,
            'processUrl' => route('tes.analisis.proses', $testSession),
            'resultUrl' => route('hasil.show', $testSession),
        ]);
    }

    public function processAnalysis(
        Request $request,
        TestSession $testSession,
        PersonalityScoringService $scoringService,
        PersonalityReportService $reportService,
    ): JsonResponse|RedirectResponse {
        $this->authorizeSession($request, $testSession);

        $totalQuestions = QuizQuestion::query()->active()->count();
        $answeredCount = $testSession->answers()->count();

        if ($answeredCount < $totalQuestions) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Seluruh pernyataan wajib dijawab sebelum analisis dilakukan.',
                    'redirect_url' => route('tes.quiz', $testSession),
                ], 422);
            }

            return redirect()->route('tes.quiz', $testSession)
                ->with('swal_warning', 'Seluruh pernyataan wajib dijawab.');
        }

        try {
            $result = DB::transaction(function () use ($testSession, $scoringService, $reportService): TestResult {
                /** @var TestSession $lockedSession */
                $lockedSession = TestSession::query()
                    ->where('id', $testSession->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $existing = TestResult::query()
                    ->where('test_session_id', $lockedSession->id)
                    ->first();

                if ($existing) {
                    return $existing;
                }

                $scoringData = $scoringService->scoreSession($lockedSession);
                $type = PersonalityType::query()
                    ->where('type_code', $scoringData['type_code'])
                    ->firstOrFail();

                $snapshot = $reportService->buildReportSnapshot($lockedSession, $type, $scoringData);

                $created = TestResult::query()->create([
                    'test_session_id' => $lockedSession->id,
                    'user_id' => $lockedSession->user_id,
                    'result_type_code' => $type->type_code,
                    'raw_scores_json' => $scoringData['raw_scores'],
                    'axis_values_json' => $scoringData['axis_values'],
                    'axis_percentages_json' => $scoringData['axis_percentages'],
                    'flexible_axes_json' => $scoringData['flexible_axes'],
                    'generated_report_snapshot_json' => $snapshot,
                ]);

                $lockedSession->update([
                    'status' => TestSession::STATUS_COMPLETED,
                    'completed_at' => now(),
                ]);

                return $created;
            });
        } catch (\Throwable $exception) {
            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => $exception->getMessage(),
                    'redirect_url' => route('tes.quiz', $testSession),
                ], 422);
            }

            return redirect()->route('tes.quiz', $testSession)
                ->with('swal_warning', $exception->getMessage());
        }

        $redirectUrl = route('hasil.show', $testSession);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'result_id' => $result->id,
                'type_code' => $result->result_type_code,
                'redirect_url' => $redirectUrl,
            ]);
        }

        return redirect($redirectUrl);
    }

    private function authorizeSession(Request $request, TestSession $testSession): void
    {
        $user = $request->user();
        if (! $user || $testSession->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke sesi tes ini.');
        }
    }
}
