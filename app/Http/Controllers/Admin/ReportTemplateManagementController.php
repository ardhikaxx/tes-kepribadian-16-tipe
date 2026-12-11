<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PersonalityType;
use App\Models\ReportSectionTemplate;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportTemplateManagementController extends Controller
{
    public function index(Request $request): View
    {
        $typeFilter = strtoupper(trim((string) $request->query('type', 'ALL')));
        $sectionFilter = $request->query('section');

        $types = PersonalityType::query()->orderBy('id')->pluck('type_code');

        $query = ReportSectionTemplate::query()
            ->orderBy('section_number')
            ->orderBy('personality_type_code');

        if ($typeFilter !== '' && $typeFilter !== 'SEMUA') {
            $query->where('personality_type_code', $typeFilter);
        }

        if ($sectionFilter !== null && $sectionFilter !== '') {
            $query->where('section_number', (int) $sectionFilter);
        }

        $templates = $query->paginate(15)->withQueryString();

        return view('admin.report-templates.index', [
            'templates' => $templates,
            'types' => $types,
            'typeFilter' => $typeFilter,
            'sectionFilter' => $sectionFilter,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'section_number' => ['required', 'integer', 'between:1,22'],
            'section_title' => ['required', 'string', 'min:3', 'max:200'],
            'personality_type_code' => [
                'required',
                'string',
                'max:4',
                Rule::unique('report_section_templates')->where(
                    fn ($q) => $q->where('section_number', (int) $request->input('section_number'))
                ),
            ],
            'content_body' => ['required', 'string', 'min:20'],
            'work_context_note' => ['nullable', 'string', 'max:2000'],
            'family_context_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $template = ReportSectionTemplate::query()->create([
            'section_number' => (int) $validated['section_number'],
            'section_title' => $validated['section_title'],
            'personality_type_code' => strtoupper($validated['personality_type_code']),
            'content_body' => HtmlSanitizer::clean($validated['content_body']),
            'work_context_note' => $validated['work_context_note'] ?? null,
            'family_context_note' => $validated['family_context_note'] ?? null,
        ]);

        AuditLog::record('report_template.created', 'ReportSectionTemplate', (string) $template->id, "Menambahkan template bab {$template->section_number} ({$template->personality_type_code})");

        return back()->with('swal_success', "Template Bagian {$template->section_number} ({$template->personality_type_code}) berhasil disimpan.");
    }

    public function update(Request $request, ReportSectionTemplate $reportTemplate): RedirectResponse
    {
        $validated = $request->validate([
            'section_title' => ['required', 'string', 'min:3', 'max:200'],
            'content_body' => ['required', 'string', 'min:20'],
            'work_context_note' => ['nullable', 'string', 'max:2000'],
            'family_context_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $reportTemplate->update([
            'section_title' => $validated['section_title'],
            'content_body' => HtmlSanitizer::clean($validated['content_body']),
            'work_context_note' => $validated['work_context_note'] ?? null,
            'family_context_note' => $validated['family_context_note'] ?? null,
        ]);

        AuditLog::record('report_template.updated', 'ReportSectionTemplate', (string) $reportTemplate->id, "Memperbarui template bab {$reportTemplate->section_number} ({$reportTemplate->personality_type_code})");

        return back()->with('swal_success', "Template Bagian {$reportTemplate->section_number} ({$reportTemplate->personality_type_code}) berhasil diperbarui.");
    }

    public function destroy(ReportSectionTemplate $reportTemplate): RedirectResponse
    {
        if ($reportTemplate->personality_type_code === 'ALL') {
            return back()->with('swal_error', 'Template dasar ALL tidak boleh dihapus agar 22 bab laporan selalu lengkap.');
        }

        $label = "Bagian {$reportTemplate->section_number} ({$reportTemplate->personality_type_code})";
        $reportTemplate->delete();

        AuditLog::record('report_template.deleted', 'ReportSectionTemplate', null, "Menghapus override template {$label}");

        return back()->with('swal_success', "Override template {$label} berhasil dihapus.");
    }
}
