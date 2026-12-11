<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PersonalityCompatibility;
use App\Models\PersonalityType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompatibilityManagementController extends Controller
{
    public function index(Request $request): View
    {
        $types = PersonalityType::query()->orderBy('id')->get();
        $selectedType = strtoupper((string) $request->query('type', 'INTJ'));

        if (! $types->contains('type_code', $selectedType)) {
            $selectedType = $types->first()?->type_code ?? 'INTJ';
        }

        $compatibilities = PersonalityCompatibility::query()
            ->with('partnerType')
            ->where('type_code', $selectedType)
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.compatibility.index', [
            'types' => $types,
            'selectedType' => $selectedType,
            'compatibilities' => $compatibilities,
            'levels' => [
                'Sangat Selaras',
                'Saling Melengkapi',
                'Dinamis & Bertumbuh',
                'Butuh Penyesuaian Sadar',
            ],
        ]);
    }

    public function update(Request $request, PersonalityCompatibility $compatibility): RedirectResponse
    {
        $validated = $request->validate([
            'compatibility_level' => ['required', 'string', 'max:50'],
            'compatibility_note' => ['required', 'string', 'min:15', 'max:2000'],
        ]);

        $compatibility->update($validated);

        AuditLog::record(
            'compatibility.updated',
            'PersonalityCompatibility',
            (string) $compatibility->id,
            "Memperbarui kecocokan {$compatibility->type_code} × {$compatibility->partner_type_code}"
        );

        return back()->with('swal_success', "Kecocokan {$compatibility->type_code} × {$compatibility->partner_type_code} berhasil diperbarui.");
    }
}
