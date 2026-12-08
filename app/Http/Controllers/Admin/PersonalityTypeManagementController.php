<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PersonalityTypeRequest;
use App\Models\AuditLog;
use App\Models\PersonalityType;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PersonalityTypeManagementController extends Controller
{
    public function index(): View
    {
        $types = PersonalityType::query()
            ->orderBy('id')
            ->get();

        return view('admin.types.index', [
            'types' => $types,
        ]);
    }

    public function edit(PersonalityType $personalityType): View
    {
        return view('admin.types.edit', [
            'type' => $personalityType,
        ]);
    }

    public function update(PersonalityTypeRequest $request, PersonalityType $personalityType): RedirectResponse
    {
        $validated = $request->validated();

        $strengths = [];
        foreach ($validated['strength_titles'] as $idx => $title) {
            $desc = $validated['strength_descs'][$idx] ?? '';
            if (trim($title) !== '') {
                $strengths[] = ['title' => trim($title), 'desc' => trim($desc)];
            }
        }

        $blindspots = [];
        foreach ($validated['blindspot_titles'] as $idx => $title) {
            $desc = $validated['blindspot_descs'][$idx] ?? '';
            if (trim($title) !== '') {
                $blindspots[] = ['title' => trim($title), 'desc' => trim($desc)];
            }
        }

        $illustrationPath = $personalityType->illustration_path;
        if ($request->hasFile('illustration')) {
            $file = $request->file('illustration');
            if ($file->getClientOriginalExtension() === 'svg') {
                // Store SVG safely only after checking no script tags
                $rawSvg = file_get_contents($file->getRealPath());
                if ($rawSvg !== false && preg_match('/<script|on[a-z]+\s*=/i', $rawSvg)) {
                    return back()->withErrors(['illustration' => 'File SVG mengandung konten tidak aman.'])->with('swal_error', 'File SVG ditolak karena alasan keamanan.');
                }
            }

            if ($illustrationPath && ! str_starts_with($illustrationPath, 'images/types/')) {
                Storage::disk('public')->delete($illustrationPath);
            }

            $illustrationPath = $file->store('types', 'public');
        }

        $personalityType->update([
            'nickname' => $validated['nickname'],
            'family_name' => $validated['family_name'],
            'family_order' => (int) $validated['family_order'],
            'short_summary' => $validated['short_summary'],
            'illustration_path' => $illustrationPath,
            'strengths_json' => $strengths,
            'blindspots_json' => $blindspots,
            'weekly_experiment' => $validated['weekly_experiment'],
            'editorial_content' => HtmlSanitizer::clean($validated['editorial_content']),
        ]);

        AuditLog::record('type.updated', 'PersonalityType', $personalityType->type_code, "Memperbarui profil tipe {$personalityType->type_code}");

        return redirect()->route('admin.types.index')
            ->with('swal_success', "Profil tipe {$personalityType->type_code} berhasil diperbarui.");
    }
}
