<?php

namespace Database\Seeders;

use App\Models\ReportSectionTemplate;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReportSectionTemplateSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/personality_reports_16.json');
        $dataset = is_file($jsonPath)
            ? (json_decode((string) file_get_contents($jsonPath), true) ?: [])
            : [];

        if ($dataset === []) {
            return;
        }

        $babRanges = [
            1 => [1, 6],
            2 => [7, 9],
            3 => [10, 13],
            4 => [14, 22],
            5 => [23, 30],
        ];

        $resolveBab = static function (int $sectionNumber, array $babs) use ($babRanges): array {
            foreach ($babRanges as $babNum => [$min, $max]) {
                if ($sectionNumber >= $min && $sectionNumber <= $max) {
                    $found = collect($babs)->firstWhere('bab_number', $babNum);

                    return [
                        'bab_number' => $babNum,
                        'bab_title' => $found['title'] ?? '',
                        'bab_subtitle' => $found['subtitle'] ?? '',
                    ];
                }
            }

            return ['bab_number' => 1, 'bab_title' => '', 'bab_subtitle' => ''];
        };

        DB::transaction(function () use ($dataset, $resolveBab): void {
            // Seed default 'ALL' fallback templates using INTJ structure for previews/admin overview
            $fallbackCode = array_key_exists('INTJ', $dataset) ? 'INTJ' : array_key_first($dataset);
            $fallbackData = $dataset[$fallbackCode];

            foreach ($fallbackData['sections'] as $section) {
                $num = (int) $section['section_number'];
                $bab = $resolveBab($num, $fallbackData['babs'] ?? []);

                ReportSectionTemplate::query()->updateOrCreate(
                    [
                        'section_number' => $num,
                        'personality_type_code' => 'ALL',
                    ],
                    [
                        'section_title' => $section['section_title'],
                        'bab_number' => $bab['bab_number'],
                        'bab_title' => $bab['bab_title'],
                        'bab_subtitle' => $bab['bab_subtitle'],
                        'content_body' => $section['content_html'],
                        'work_context_note' => null,
                        'family_context_note' => null,
                    ]
                );
            }

            // Seed all 30 sections for each of the 16 personality types
            foreach ($dataset as $typeCode => $typeData) {
                $babs = $typeData['babs'] ?? [];

                foreach ($typeData['sections'] as $section) {
                    $num = (int) $section['section_number'];
                    $bab = $resolveBab($num, $babs);

                    ReportSectionTemplate::query()->updateOrCreate(
                        [
                            'section_number' => $num,
                            'personality_type_code' => strtoupper((string) $typeCode),
                        ],
                        [
                            'section_title' => $section['section_title'],
                            'bab_number' => $bab['bab_number'],
                            'bab_title' => $bab['bab_title'],
                            'bab_subtitle' => $bab['bab_subtitle'],
                            'content_body' => $section['content_html'],
                            'work_context_note' => null,
                            'family_context_note' => null,
                        ]
                    );
                }
            }
        });
    }
}
