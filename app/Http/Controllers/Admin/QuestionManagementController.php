<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\QuizQuestionRequest;
use App\Models\AuditLog;
use App\Models\PersonalityDimension;
use App\Models\QuizQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuestionManagementController extends Controller
{
    public function index(Request $request): View
    {
        $dimension = trim((string) $request->query('dimension', ''));
        $search = trim((string) $request->query('q', ''));

        $dimensions = PersonalityDimension::query()->orderBy('sort_order')->get();

        $query = QuizQuestion::query()->with('dimension');

        if ($dimension !== '') {
            $query->where('dimension_code', $dimension);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('question_code', 'like', "%{$search}%")
                    ->orWhere('statement_text', 'like', "%{$search}%");
            });
        }

        $questions = $query->ordered()->paginate(15)->withQueryString();

        $dimensionCounts = QuizQuestion::query()
            ->active()
            ->selectRaw('dimension_code, COUNT(*) as total')
            ->groupBy('dimension_code')
            ->pluck('total', 'dimension_code');

        return view('admin.questions.index', [
            'questions' => $questions,
            'dimensions' => $dimensions,
            'dimensionCounts' => $dimensionCounts,
            'activeDimension' => $dimension,
            'search' => $search,
        ]);
    }

    public function store(QuizQuestionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $letters = $this->resolveOptionLetters($validated['dimension_code']);
        $statementA = trim((string) $validated['statement_a']);
        $statementB = trim((string) $validated['statement_b']);

        $question = QuizQuestion::query()->create([
            'question_code' => strtoupper($validated['question_code']),
            'dimension_code' => $validated['dimension_code'],
            'statement_text' => "{$statementA} / {$statementB}",
            'statement_a' => $statementA,
            'statement_b' => $statementB,
            'option_a_letter' => $letters[0],
            'option_b_letter' => $letters[1],
            'is_reversed' => $request->boolean('is_reversed'),
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active', true),
        ]);

        AuditLog::record('question.created', 'QuizQuestion', (string) $question->id, "Menambahkan soal {$question->question_code}");

        return redirect()->route('admin.questions.index')
            ->with('swal_success', "Pertanyaan {$question->question_code} berhasil ditambahkan.");
    }

    public function update(QuizQuestionRequest $request, QuizQuestion $question): RedirectResponse
    {
        $validated = $request->validated();
        $letters = $this->resolveOptionLetters($validated['dimension_code']);
        $statementA = trim((string) $validated['statement_a']);
        $statementB = trim((string) $validated['statement_b']);

        $question->update([
            'question_code' => strtoupper($validated['question_code']),
            'dimension_code' => $validated['dimension_code'],
            'statement_text' => "{$statementA} / {$statementB}",
            'statement_a' => $statementA,
            'statement_b' => $statementB,
            'option_a_letter' => $letters[0],
            'option_b_letter' => $letters[1],
            'is_reversed' => $request->boolean('is_reversed'),
            'sort_order' => (int) $validated['sort_order'],
            'is_active' => $request->boolean('is_active'),
        ]);

        AuditLog::record('question.updated', 'QuizQuestion', (string) $question->id, "Memperbarui soal {$question->question_code}");

        return redirect()->route('admin.questions.index')
            ->with('swal_success', "Pertanyaan {$question->question_code} berhasil diperbarui.");
    }

    public function toggleActive(QuizQuestion $question): RedirectResponse
    {
        $question->update(['is_active' => ! $question->is_active]);
        $state = $question->is_active ? 'diaktifkan' : 'dinonaktifkan';

        AuditLog::record('question.toggled', 'QuizQuestion', (string) $question->id, "Soal {$question->question_code} {$state}");

        return back()->with('swal_success', "Pertanyaan {$question->question_code} berhasil {$state}.");
    }

    public function destroy(QuizQuestion $question): RedirectResponse
    {
        if ($question->answers()->exists()) {
            return back()->with('swal_warning', 'Pertanyaan ini sudah memiliki data jawaban pengguna dan tidak dapat dihapus permanen. Nonaktifkan saja agar tidak muncul di tes baru.');
        }

        $code = $question->question_code;
        $question->delete();

        AuditLog::record('question.deleted', 'QuizQuestion', null, "Menghapus soal {$code}");

        return back()->with('swal_success', "Pertanyaan {$code} berhasil dihapus.");
    }

    /**
     * @return array{0: string, 1: string}
     */
    private function resolveOptionLetters(string $dimensionCode): array
    {
        return match ($dimensionCode) {
            'EI' => ['E', 'I'],
            'SN' => ['S', 'N'],
            'TF' => ['T', 'F'],
            'JP' => ['J', 'P'],
            default => ['A', 'B'],
        };
    }
}
