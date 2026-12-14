<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizQuestion;
use App\Models\TestSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestSessionManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $type = strtoupper(trim((string) $request->query('type', '')));
        $search = trim((string) $request->query('q', ''));

        $query = TestSession::query()
            ->with(['user:id,name,email,phone', 'result:id,test_session_id,result_type_code'])
            ->withCount('answers');

        if (in_array($status, [TestSession::STATUS_IN_PROGRESS, TestSession::STATUS_COMPLETED], true)) {
            $query->where('status', $status);
        }

        if ($type !== '') {
            $query->whereHas('result', fn ($q) => $q->where('result_type_code', $type));
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('session_uuid', 'like', "%{$search}%")
                    ->orWhere('preferred_name', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search): void {
                        $uq->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        $sessions = $query->orderByDesc('created_at')->orderByDesc('id')->paginate(15)->withQueryString();
        $totalQuestions = QuizQuestion::query()->active()->count();

        return view('admin.test-sessions.index', [
            'sessions' => $sessions,
            'totalQuestions' => $totalQuestions > 0 ? $totalQuestions : 60,
            'status' => $status,
            'type' => $type,
            'search' => $search,
        ]);
    }

    public function show(TestSession $testSession): View
    {
        $testSession->load([
            'user',
            'result.personalityType',
            'paidReportPayment',
        ]);

        $totalTimeMs = (int) $testSession->answers()->sum('time_spent_ms');
        $totalAnswers = $testSession->answers()->count();

        $answers = $testSession->answers()
            ->with('question')
            ->leftJoin('quiz_questions', 'test_answers.question_id', '=', 'quiz_questions.id')
            ->orderByRaw('COALESCE(quiz_questions.sort_order, 999) ASC')
            ->select('test_answers.*')
            ->paginate(15)
            ->withQueryString();

        return view('admin.test-sessions.show', [
            'session' => $testSession,
            'answers' => $answers,
            'totalAnswers' => $totalAnswers,
            'totalTimeMs' => $totalTimeMs,
        ]);
    }

    public function report(TestSession $testSession): View|RedirectResponse
    {
        $testSession->load([
            'user',
            'result.personalityType',
            'paidReportPayment',
        ]);

        $result = $testSession->result;
        if (! $testSession->isCompleted() || ! $result) {
            return redirect()->route('admin.test-sessions.show', $testSession)
                ->with('swal_warning', 'Sesi tes ini belum selesai atau belum memiliki hasil laporan.');
        }

        $snapshot = $result->generated_report_snapshot_json;

        return view('admin.test-sessions.report', [
            'session' => $testSession,
            'result' => $result,
            'type' => $result->personalityType,
            'snapshot' => $snapshot,
            'sections' => $snapshot['sections'] ?? [],
            'compatibilityMatrix' => $snapshot['compatibility_matrix'] ?? [],
            'axes' => $result->axis_percentages_json ?? [],
            'flexibleAxes' => $result->flexible_axes_json ?? [],
            'preferredName' => $snapshot['preferred_name'] ?? $testSession->preferred_name ?? $testSession->user?->name ?? 'Peserta',
        ]);
    }
}
