<?php

namespace App\Http\Controllers;

use App\Models\QuizQuestion;
use App\Models\TestAnswer;
use App\Models\TestSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TestSessionController extends Controller
{
    public function start(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        $activeSession = TestSession::query()
            ->where('user_id', $user->id)
            ->where('status', TestSession::STATUS_IN_PROGRESS)
            ->withCount('answers')
            ->latest('updated_at')
            ->first();

        if ($activeSession) {
            $totalQuestions = QuizQuestion::query()->active()->count();

            return view('quiz.gate', [
                'activeSession' => $activeSession,
                'totalQuestions' => $totalQuestions,
            ]);
        }

        $session = $this->createFreshSessionWithPreview($request);

        return redirect()->route('tes.quiz', $session);
    }

    public function restart(Request $request): RedirectResponse
    {
        $user = $request->user();

        $session = DB::transaction(function () use ($request, $user): TestSession {
            // Only remove incomplete in_progress sessions; NEVER delete completed history
            TestSession::query()
                ->where('user_id', $user->id)
                ->where('status', TestSession::STATUS_IN_PROGRESS)
                ->delete();

            return $this->createFreshSessionWithPreview($request);
        });

        return redirect()->route('tes.quiz', $session)
            ->with('swal_info', 'Sesi tes baru telah dimulai. Riwayat tes sebelumnya tetap tersimpan aman.');
    }

    private function createFreshSessionWithPreview(Request $request): TestSession
    {
        $user = $request->user();

        $session = TestSession::query()->create([
            'user_id' => $user->id,
            'preferred_name' => $user->name,
            'current_question_index' => 0,
            'status' => TestSession::STATUS_IN_PROGRESS,
            'started_at' => now(),
        ]);

        $preview = $request->session()->pull('first_question_preview');
        if (is_array($preview) && isset($preview['question_id'], $preview['answer_value'])) {
            $question = QuizQuestion::query()
                ->active()
                ->where('id', (int) $preview['question_id'])
                ->first();

            $val = (int) $preview['answer_value'];
            if ($question && $val >= 1 && $val <= 5) {
                TestAnswer::query()->updateOrCreate(
                    [
                        'test_session_id' => $session->id,
                        'question_id' => $question->id,
                    ],
                    [
                        'answer_value' => $val,
                        'time_spent_ms' => 0,
                    ]
                );
                $session->update(['current_question_index' => 1]);
            }
        }

        return $session;
    }
}
