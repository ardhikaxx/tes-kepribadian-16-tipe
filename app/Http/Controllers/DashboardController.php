<?php

namespace App\Http\Controllers;

use App\Models\QuizQuestion;
use App\Models\TestResult;
use App\Models\TestSession;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeSession = TestSession::query()
            ->where('user_id', $user->id)
            ->where('status', TestSession::STATUS_IN_PROGRESS)
            ->withCount('answers')
            ->latest('updated_at')
            ->first();

        $totalQuestions = QuizQuestion::query()->active()->count();

        $results = TestResult::query()
            ->where('user_id', $user->id)
            ->with(['personalityType', 'testSession'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(8);

        return view('dashboard.index', [
            'user' => $user,
            'activeSession' => $activeSession,
            'totalQuestions' => $totalQuestions,
            'results' => $results,
        ]);
    }
}
