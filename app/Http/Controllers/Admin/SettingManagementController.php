<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PersonalityDimension;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingManagementController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allCached();
        $dimensions = PersonalityDimension::query()->orderBy('sort_order')->get();

        return view('admin.settings.index', [
            'settings' => $settings,
            'dimensions' => $dimensions,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:100'],
            'site_tagline' => ['required', 'string', 'max:200'],
            'hero_headline' => ['required', 'string', 'max:240'],
            'hero_subtitle' => ['required', 'string', 'max:600'],
            'estimated_duration' => ['required', 'string', 'max:60'],
            'participant_count' => ['required', 'string', 'max:60'],
            'reports_downloaded' => ['required', 'string', 'max:60'],
            'satisfaction_rate' => ['required', 'string', 'max:30'],
            'disclaimer_text' => ['required', 'string', 'max:1000'],
            'checkpoint_1_instruction' => ['required', 'string', 'max:1000'],
            'checkpoint_2_instruction' => ['required', 'string', 'max:1000'],
            'checkpoint_3_instruction' => ['required', 'string', 'max:1000'],
            'contact_email' => ['required', 'email', 'max:150'],
            'contact_phone' => ['required', 'string', 'max:60'],
            'contact_address' => ['required', 'string', 'max:300'],
            'google_site_verification' => ['nullable', 'string', 'max:120'],
            'bing_site_verification' => ['nullable', 'string', 'max:120'],
            'dimensions' => ['required', 'array'],
            'dimensions.*.midpoint_threshold' => ['required', 'integer', 'between:0,50'],
            'dimensions.*.tie_break_letter' => ['required', 'string', 'size:1'],
        ]);

        $settingKeys = [
            'site_name',
            'site_tagline',
            'hero_headline',
            'hero_subtitle',
            'estimated_duration',
            'participant_count',
            'reports_downloaded',
            'satisfaction_rate',
            'disclaimer_text',
            'checkpoint_1_instruction',
            'checkpoint_2_instruction',
            'checkpoint_3_instruction',
            'contact_email',
            'contact_phone',
            'contact_address',
            'google_site_verification',
            'bing_site_verification',
        ];

        foreach ($settingKeys as $key) {
            SiteSetting::setValue($key, trim((string) ($validated[$key] ?? '')));
        }

        foreach ($validated['dimensions'] as $code => $dimData) {
            $dimension = PersonalityDimension::query()->where('code', $code)->first();
            if ($dimension) {
                $letter = strtoupper($dimData['tie_break_letter']);
                if (in_array($letter, [$dimension->low_letter, $dimension->high_letter], true)) {
                    $dimension->update([
                        'midpoint_threshold' => (int) $dimData['midpoint_threshold'],
                        'tie_break_letter' => $letter,
                    ]);
                }
            }
        }

        AuditLog::record('settings.updated', 'SiteSetting', null, 'Memperbarui pengaturan situs & parameter skoring');

        return back()->with('swal_success', 'Pengaturan situs dan konfigurasi algoritma skoring berhasil disimpan.');
    }
}
