<?php

namespace App\Services;

use App\Models\PersonalityCompatibility;
use App\Models\PersonalityType;
use App\Models\ReportSectionTemplate;
use App\Models\TestSession;

class PersonalityReportService
{
    /**
     * Official pole descriptions from the 16-Laporan-Baru specification.
     *
     * @var array<string, string>
     */
    private const POLE_DESCRIPTIONS = [
        'E' => 'Energimu terisi saat berinteraksi dan beraktivitas di luar. Kamu sering berpikir sambil berbicara.',
        'I' => 'Energimu terisi saat punya waktu tenang sendiri. Kamu merapikan pikiran di kepala sebelum mengucapkannya.',
        'S' => 'Kamu memperhatikan fakta, detail, dan pengalaman nyata. Kamu percaya pada apa yang sudah terbukti.',
        'N' => 'Kamu memperhatikan pola, makna, dan kemungkinan. Kamu tertarik pada "bagaimana kalau…".',
        'T' => 'Kamu mengambil keputusan lewat logika, konsistensi, dan keadilan yang objektif.',
        'F' => 'Kamu mengambil keputusan dengan menimbang nilai-nilai pribadi dan dampaknya bagi orang lain.',
        'J' => 'Kamu nyaman dengan rencana, kepastian, dan urusan yang tuntas.',
        'P' => 'Kamu nyaman dengan pilihan yang terbuka, spontanitas, dan ruang untuk menyesuaikan diri.',
    ];

    /**
     * @var array<string, string>
     */
    private const DIMENSION_KICKERS = [
        'EI' => 'ARAH ENERGI',
        'SN' => 'CARA MENYERAP INFORMASI',
        'TF' => 'CARA MENGAMBIL KEPUTUSAN',
        'JP' => 'CARA MENGATUR HIDUP',
    ];

    /**
     * Build the immutable 30-section snapshot payload stored in test_results.
     *
     * @param  array<string, mixed>  $scoringData
     * @return array<string, mixed>
     */
    public function buildReportSnapshot(TestSession $session, PersonalityType $type, array $scoringData): array
    {
        $allTemplates = ReportSectionTemplate::query()
            ->whereIn('personality_type_code', ['ALL', $type->type_code])
            ->orderBy('section_number')
            ->get();

        $templatesBySection = [];
        foreach ($allTemplates as $template) {
            $num = $template->section_number;
            if (! isset($templatesBySection[$num]) || $template->personality_type_code === $type->type_code) {
                $templatesBySection[$num] = $template;
            }
        }
        ksort($templatesBySection);

        $dimensionCards = $this->buildDimensionCards($type->type_code, $scoringData['axis_percentages'] ?? []);
        $placeholders = $this->buildPlaceholderMap($session, $type, $scoringData, $dimensionCards);

        $sections = [];
        foreach ($templatesBySection as $sectionNumber => $template) {
            $sections[] = [
                'section_number' => (int) $sectionNumber,
                'section_title' => $this->renderTemplateString($template->section_title, $placeholders),
                'bab_number' => $template->bab_number ? (int) $template->bab_number : $this->resolveBabNumber((int) $sectionNumber),
                'bab_title' => $template->bab_title ?: $this->resolveBabTitle((int) $sectionNumber),
                'bab_subtitle' => $template->bab_subtitle ?: $this->resolveBabSubtitle((int) $sectionNumber),
                'content_html' => $this->renderTemplateString($template->content_body, $placeholders),
                'work_context_note' => $template->work_context_note
                    ? $this->renderTemplateString($template->work_context_note, $placeholders)
                    : null,
                'family_context_note' => $template->family_context_note
                    ? $this->renderTemplateString($template->family_context_note, $placeholders)
                    : null,
            ];
        }

        $compatibilities = PersonalityCompatibility::query()
            ->with('partnerType')
            ->where('type_code', $type->type_code)
            ->orderBy('id')
            ->get()
            ->map(fn (PersonalityCompatibility $item): array => [
                'partner_type_code' => $item->partner_type_code,
                'partner_nickname' => $item->partnerType?->nickname ?? $item->partner_type_code,
                'partner_family' => $item->partnerType?->family_name ?? '',
                'compatibility_level' => $item->compatibility_level,
                'compatibility_note' => $item->compatibility_note,
            ])
            ->values()
            ->all();

        $topMatches = $type->top_matches_json;
        if (! is_array($topMatches) || $topMatches === []) {
            $topMatches = collect($compatibilities)
                ->where('compatibility_level', 'Sangat Selaras')
                ->where('partner_type_code', '!=', $type->type_code)
                ->pluck('partner_type_code')
                ->take(2)
                ->values()
                ->all();
        }

        return [
            'generated_at' => now()->toIso8601String(),
            'preferred_name' => $this->resolvePreferredName($session),
            'gender' => $session->gender ?: 'Tidak disebutkan',
            'work_situation' => $session->work_situation ?: 'Konteks Umum',
            'family_context' => $session->family_context ?: 'Konteks Umum',
            'type' => [
                'type_code' => $type->type_code,
                'nickname' => $type->nickname,
                'family_name' => $type->family_name,
                'short_summary' => $type->short_summary,
                'three_words' => $type->three_words,
                'cognitive_stack' => $type->cognitive_stack,
                'illustration_path' => $type->illustration_path,
                'strengths' => $type->strengths_json ?? [],
                'blindspots' => $type->blindspots_json ?? [],
                'top_matches' => $topMatches,
                'weekly_experiment' => $type->weekly_experiment,
            ],
            'dimension_cards' => $dimensionCards,
            'sections' => $sections,
            'compatibility_matrix' => $compatibilities,
        ];
    }

    /**
     * Controlled string-only placeholder replacement. Never executes PHP or Blade.
     *
     * @param  array<string, string>  $placeholders
     */
    public function renderTemplateString(string $template, array $placeholders): string
    {
        return strtr($template, $placeholders);
    }

    /**
     * Build the 4 preference cards for Cover Page and Bagian 03.
     *
     * @param  array<string, array<string, mixed>>  $axes
     * @return array<int, array<string, mixed>>
     */
    public function buildDimensionCards(string $typeCode, array $axes): array
    {
        $defaults = [
            'EI' => ['E', 'Ekstrovert', 'I', 'Introvert'],
            'SN' => ['S', 'Sensing', 'N', 'Intuition'],
            'TF' => ['T', 'Thinking', 'F', 'Feeling'],
            'JP' => ['J', 'Judging', 'P', 'Perceiving'],
        ];

        $cards = [];
        $idx = 0;

        foreach ($defaults as $code => [$defLeft, $defLeftLabel, $defRight, $defRightLabel]) {
            $axis = $axes[$code] ?? [];
            $leftLetter = (string) ($axis['left_letter'] ?? $defLeft);
            $rightLetter = (string) ($axis['right_letter'] ?? $defRight);
            $leftLabel = (string) ($axis['left_label'] ?? $defLeftLabel);
            $rightLabel = (string) ($axis['right_label'] ?? $defRightLabel);
            $leftPct = (int) ($axis['left_percentage'] ?? ($typeCode[$idx] === $leftLetter ? 60 : 40));
            $rightPct = (int) ($axis['right_percentage'] ?? (100 - $leftPct));
            $domLetter = (string) ($axis['dominant_letter'] ?? ($typeCode[$idx] ?? $leftLetter));
            $domPct = (int) ($axis['dominant_percentage'] ?? ($domLetter === $leftLetter ? $leftPct : $rightPct));

            $cards[] = [
                'code' => $code,
                'kicker' => self::DIMENSION_KICKERS[$code] ?? $code,
                'left_letter' => $leftLetter,
                'left_label' => $leftLabel,
                'left_percentage' => $leftPct,
                'left_score' => (int) ($axis['left_score'] ?? 0),
                'right_letter' => $rightLetter,
                'right_label' => $rightLabel,
                'right_percentage' => $rightPct,
                'right_score' => (int) ($axis['right_score'] ?? 0),
                'dominant_letter' => $domLetter,
                'dominant_percentage' => $domPct,
                'is_left_dominant' => $domLetter === $leftLetter,
                'is_flexible' => (bool) ($axis['is_flexible'] ?? false),
                'description' => self::POLE_DESCRIPTIONS[$domLetter] ?? '',
            ];
            $idx++;
        }

        return $cards;
    }

    /**
     * @param  array<int, array<string, mixed>>  $dimensionCards
     */
    private function buildDimensionGridHtml(array $dimensionCards): string
    {
        $html = '<div class="tk-dim-grid">';
        foreach ($dimensionCards as $card) {
            $leftActive = ! empty($card['is_left_dominant']) ? ' is-active' : '';
            $rightActive = empty($card['is_left_dominant']) ? ' is-active' : '';
            $leftPill = e("{$card['left_label']} ({$card['left_letter']}) {$card['left_percentage']}%");
            $rightPill = e("{$card['right_label']} ({$card['right_letter']}) {$card['right_percentage']}%");
            $domLetter = e((string) $card['dominant_letter']);
            $desc = e((string) $card['description']);
            $kicker = e((string) $card['kicker']);

            $html .= '<div class="tk-dim-card">'
                ."<div class=\"tk-dim-kicker\">{$kicker}</div>"
                .'<div class="tk-dim-pills">'
                ."<span class=\"tk-dim-pill{$leftActive}\">{$leftPill}</span>"
                ."<span class=\"tk-dim-pill{$rightActive}\">{$rightPill}</span>"
                .'</div>'
                ."<p class=\"tk-dim-desc\"><strong>{$domLetter}:</strong> {$desc}</p>"
                .'</div>';
        }
        $html .= '</div>';

        return $html;
    }

    /**
     * @param  array<string, mixed>  $scoringData
     * @param  array<int, array<string, mixed>>  $dimensionCards
     * @return array<string, string>
     */
    private function buildPlaceholderMap(
        TestSession $session,
        PersonalityType $type,
        array $scoringData,
        array $dimensionCards,
    ): array {
        $preferredName = $this->resolvePreferredName($session);
        $workSituation = $session->work_situation ?: 'aktivitas kerja maupun studi sehari-hari';
        $familyContext = $session->family_context ?: 'lingkungan keluarga dan keseharian';

        $axes = $scoringData['axis_percentages'] ?? [];
        $ei = $axes['EI'] ?? ['dominant_letter' => $type->type_code[0], 'dominant_percentage' => 53];
        $sn = $axes['SN'] ?? ['dominant_letter' => $type->type_code[1], 'dominant_percentage' => 53];
        $tf = $axes['TF'] ?? ['dominant_letter' => $type->type_code[2], 'dominant_percentage' => 53];
        $jp = $axes['JP'] ?? ['dominant_letter' => $type->type_code[3], 'dominant_percentage' => 53];

        return [
            '{{dimension_grid}}' => $this->buildDimensionGridHtml($dimensionCards),
            '{{preferred_name}}' => e($preferredName),
            '{{type_code}}' => e($type->type_code),
            '{{nickname}}' => e($type->nickname),
            '{{family_name}}' => e($type->family_name),
            '{{short_summary}}' => e($type->short_summary),
            '{{work_situation}}' => e($workSituation),
            '{{family_context}}' => e($familyContext),
            '{{weekly_experiment}}' => e($type->weekly_experiment),
            '{{EI_letter}}' => e((string) $ei['dominant_letter']),
            '{{EI_percentage}}' => e((string) $ei['dominant_percentage']),
            '{{SN_letter}}' => e((string) $sn['dominant_letter']),
            '{{SN_percentage}}' => e((string) $sn['dominant_percentage']),
            '{{TF_letter}}' => e((string) $tf['dominant_letter']),
            '{{TF_percentage}}' => e((string) $tf['dominant_percentage']),
            '{{JP_letter}}' => e((string) $jp['dominant_letter']),
            '{{JP_percentage}}' => e((string) $jp['dominant_percentage']),
        ];
    }

    private function resolvePreferredName(TestSession $session): string
    {
        $name = $session->preferred_name ?: $session->user?->name ?: 'Sahabat';

        return trim($name);
    }

    private function resolveBabNumber(int $sectionNumber): int
    {
        return match (true) {
            $sectionNumber <= 6 => 1,
            $sectionNumber <= 9 => 2,
            $sectionNumber <= 13 => 3,
            $sectionNumber <= 22 => 4,
            default => 5,
        };
    }

    private function resolveBabTitle(int $sectionNumber): string
    {
        return match ($this->resolveBabNumber($sectionNumber)) {
            1 => 'Mengenal Dirimu',
            2 => 'Kekuatan dan Tantangan',
            3 => 'Kerja, Karier, dan Belajar',
            4 => 'Relasi',
            default => 'Bertumbuh',
        };
    }

    private function resolveBabSubtitle(int $sectionNumber): string
    {
        return match ($this->resolveBabNumber($sectionNumber)) {
            1 => 'Siapa kamu, bagaimana membaca laporan ini, dan apakah hasilnya terasa pas.',
            2 => 'Apa yang paling alami bagimu, apa yang perlu dijaga, dan apa yang terjadi saat kamu tertekan.',
            3 => 'Lingkungan yang membuatmu bersinar, arah karier, cara belajar, dan hal yang menyalakan semangatmu.',
            4 => 'Cara kamu berkomunikasi, hadir sebagai teman, pasangan, orang tua, dan anggota keluarga.',
            default => 'Meluruskan mitos, melatih sisi penyeimbang, mencoba hal kecil yang baru, dan menyusun rencana.',
        };
    }
}
