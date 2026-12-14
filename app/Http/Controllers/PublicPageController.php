<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\PageContent;
use App\Models\PersonalityType;
use App\Models\QuizQuestion;
use App\Models\ReportSectionTemplate;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function home(): View
    {
        $types = PersonalityType::query()
            ->orderBy('id')
            ->get();

        $sampleType = $types->firstWhere('type_code', 'ENFP') ?? $types->first();

        $families = $types->groupBy('family_name');

        $reportSections = ReportSectionTemplate::query()
            ->where('personality_type_code', 'ALL')
            ->orderBy('section_number')
            ->get(['section_number', 'section_title', 'content_body']);

        $latestArticles = Article::query()
            ->published()
            ->with('author:id,name')
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        return view('public.home', [
            'sampleType' => $sampleType,
            'families' => $families,
            'reportSections' => $reportSections,
            'latestArticles' => $latestArticles,
        ]);
    }

    public function atlas(): View
    {
        $familyOrder = ['Analis' => 1, 'Diplomat' => 2, 'Penjaga' => 3, 'Penjelajah' => 4];
        $groupedFamilies = PersonalityType::query()
            ->orderBy('family_order')
            ->get()
            ->sortBy(fn (PersonalityType $t): int => ($familyOrder[$t->family_name] ?? 99) * 10 + $t->family_order)
            ->groupBy('family_name');

        $firstQuestion = QuizQuestion::query()
            ->active()
            ->ordered()
            ->first();

        return view('public.atlas', [
            'groupedFamilies' => $groupedFamilies,
            'firstQuestion' => $firstQuestion,
            'selectedPreviewChoice' => session('first_question_preview.answer_choice'),
        ]);
    }

    public function saveFirstQuestionPreview(Request $request): RedirectResponse
    {
        if (Auth::user()?->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('swal_warning', 'Akun administrator tidak dapat mengakses tes kepribadian.');
        }

        $validated = $request->validate([
            'question_id' => ['required', 'integer', 'exists:quiz_questions,id'],
            'answer_choice' => ['required_without:answer_value', 'nullable', 'string', 'in:A,B,a,b'],
            'answer_value' => ['nullable', 'integer', 'between:1,2'],
        ]);

        $choice = strtoupper(trim((string) ($validated['answer_choice'] ?? '')));
        if ($choice !== 'A' && $choice !== 'B') {
            $choice = (int) ($validated['answer_value'] ?? 1) === 2 ? 'B' : 'A';
        }

        $request->session()->put('first_question_preview', [
            'question_id' => (int) $validated['question_id'],
            'answer_choice' => $choice,
            'answer_value' => $choice === 'A' ? 1 : 2,
            'saved_at' => now()->toIso8601String(),
        ]);

        if (Auth::check()) {
            return redirect()->route('tes.start')
                ->with('swal_success', 'Jawaban pertamamu tersimpan. Mari lanjutkan tes!');
        }

        return redirect()->route('register')
            ->with('swal_info', 'Jawaban pertamamu telah kami simpan! Daftar akun gratis dalam 30 detik untuk melanjutkan ke pertanyaan berikutnya.');
    }

    public function typeDetail(string $code): View
    {
        $type = PersonalityType::query()
            ->where('type_code', strtoupper($code))
            ->firstOrFail();

        $allTypes = PersonalityType::query()
            ->orderBy('id')
            ->get();

        $compatibilities = $type->compatibilities()
            ->orderBy('id')
            ->get()
            ->sortBy(function ($item) use ($type): int {
                $rank = match ($item->compatibility_level) {
                    'Sangat Selaras' => $item->partner_type_code === $type->type_code ? 1 : 0,
                    'Saling Melengkapi' => 2,
                    'Dinamis & Bertumbuh' => 3,
                    default => 4,
                };

                return ($rank * 1000) + $item->id;
            })
            ->values();

        $relatedTypes = $allTypes
            ->where('family_name', $type->family_name)
            ->where('type_code', '!=', $type->type_code)
            ->values();

        return view('public.type-detail', [
            'type' => $type,
            'relatedTypes' => $relatedTypes,
            'allTypes' => $allTypes,
            'compatibilities' => $compatibilities,
        ]);
    }

    public function page(string $key): View
    {
        $page = PageContent::query()
            ->where('page_key', $key)
            ->firstOrFail();

        return view('public.page', [
            'page' => $page,
            'isHelpPage' => $key === 'bantuan',
            'isAboutPage' => $key === 'tentang',
        ]);
    }

    public function storeContact(ContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        ContactMessage::query()->create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => ContactMessage::STATUS_UNREAD,
        ]);

        return back()->with('swal_success', 'Terima kasih! Pesan Anda telah kami terima dan akan ditindaklanjuti oleh tim TipeKamu.');
    }
}
