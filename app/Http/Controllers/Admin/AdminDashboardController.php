<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\PersonalityType;
use App\Models\QuizQuestion;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::query()->where('role', User::ROLE_USER)->count();
        $totalSessions = TestSession::query()->count();
        $completedSessions = TestSession::query()->where('status', TestSession::STATUS_COMPLETED)->count();
        $inProgressSessions = TestSession::query()->where('status', TestSession::STATUS_IN_PROGRESS)->count();
        $activeQuestions = QuizQuestion::query()->active()->count();
        $publishedArticles = Article::query()->published()->count();
        $unreadMessages = ContactMessage::query()->where('status', ContactMessage::STATUS_UNREAD)->count();

        // Distribution across all 16 personality types
        $allTypeCodes = PersonalityType::query()->orderBy('id')->pluck('type_code');
        $rawDistribution = TestResult::query()
            ->selectRaw('result_type_code, COUNT(*) as total')
            ->groupBy('result_type_code')
            ->pluck('total', 'result_type_code');

        $typeDistribution = $allTypeCodes->mapWithKeys(fn (string $code): array => [
            $code => (int) ($rawDistribution[$code] ?? 0),
        ]);

        // Last 7 days test activity (compatible with both MySQL and SQLite)
        $startDate = now()->subDays(6)->startOfDay();
        $recentSessions = TestSession::query()
            ->where('created_at', '>=', $startDate)
            ->get(['created_at', 'status']);

        $activityLabels = [];
        $activityStarted = [];
        $activityCompleted = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $activityLabels[] = $date->translatedFormat('d M');

            $dayItems = $recentSessions->filter(
                fn (TestSession $s): bool => $s->created_at instanceof Carbon && $s->created_at->format('Y-m-d') === $dateKey
            );

            $activityStarted[] = $dayItems->count();
            $activityCompleted[] = $dayItems->where('status', TestSession::STATUS_COMPLETED)->count();
        }

        $latestResults = TestResult::query()
            ->with(['user:id,name,email', 'personalityType:type_code,nickname', 'testSession:id,session_uuid,completed_at'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.dashboard', [
            'stats' => [
                'total_users' => $totalUsers,
                'total_sessions' => $totalSessions,
                'completed_sessions' => $completedSessions,
                'in_progress_sessions' => $inProgressSessions,
                'active_questions' => $activeQuestions,
                'published_articles' => $publishedArticles,
                'unread_messages' => $unreadMessages,
            ],
            'typeDistribution' => $typeDistribution,
            'activityLabels' => $activityLabels,
            'activityStarted' => $activityStarted,
            'activityCompleted' => $activityCompleted,
            'latestResults' => $latestResults,
        ]);
    }
}
