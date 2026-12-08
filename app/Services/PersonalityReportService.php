<?php

namespace App\Services;

use App\Models\PersonalityCompatibility;
use App\Models\PersonalityType;
use App\Models\ReportSectionTemplate;
use App\Models\TestSession;

class PersonalityReportService
{
    /**
     * Build the immutable 22-section snapshot payload stored in test_results.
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

        $placeholders = $this->buildPlaceholderMap($session, $type, $scoringData);

        $sections = [];
        foreach ($templatesBySection as $sectionNumber => $template) {
            $sections[] = [
                'section_number' => (int) $sectionNumber,
                'section_title' => $this->renderTemplateString($template->section_title, $placeholders),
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
                'illustration_path' => $type->illustration_path,
                'strengths' => $type->strengths_json ?? [],
                'blindspots' => $type->blindspots_json ?? [],
                'weekly_experiment' => $type->weekly_experiment,
            ],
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
     * @param  array<string, mixed>  $scoringData
     * @return array<string, string>
     */
    private function buildPlaceholderMap(TestSession $session, PersonalityType $type, array $scoringData): array
    {
        $preferredName = $this->resolvePreferredName($session);
        $workSituation = $session->work_situation ?: 'aktivitas kerja maupun studi sehari-hari';
        $familyContext = $session->family_context ?: 'lingkungan keluarga dan keseharian';

        $axes = $scoringData['axis_percentages'] ?? [];
        $flexibleAxes = $scoringData['flexible_axes'] ?? [];

        $ei = $axes['EI'] ?? ['dominant_letter' => $type->type_code[0], 'dominant_percentage' => 50, 'is_flexible' => false, 'dominant_label' => ''];
        $sn = $axes['SN'] ?? ['dominant_letter' => $type->type_code[1], 'dominant_percentage' => 50, 'is_flexible' => false, 'dominant_label' => ''];
        $tf = $axes['TF'] ?? ['dominant_letter' => $type->type_code[2], 'dominant_percentage' => 50, 'is_flexible' => false, 'dominant_label' => ''];
        $jp = $axes['JP'] ?? ['dominant_letter' => $type->type_code[3], 'dominant_percentage' => 50, 'is_flexible' => false, 'dominant_label' => ''];

        $flexibleText = count($flexibleAxes) > 0
            ? 'Dimensi '.implode(', ', $flexibleAxes).' berada di zona fleksibel (dekat titik tengah), artinya kecenderunganmu pada area tersebut sangat adaptif dan dapat bergeser mengikuti tuntutan situasi.'
            : 'Keempat dimensimu menunjukkan preferensi arah yang cukup tegas melampaui zona titik tengah, memberi sinyal pola kebiasaan yang konsisten.';

        $strengthsHtml = '<ul>';
        foreach (($type->strengths_json ?? []) as $item) {
            $title = e((string) ($item['title'] ?? ''));
            $desc = e((string) ($item['desc'] ?? ''));
            $strengthsHtml .= "<li><strong>{$title}:</strong> {$desc}</li>";
        }
        $strengthsHtml .= '</ul>';

        $blindspotsHtml = '<ul>';
        foreach (($type->blindspots_json ?? []) as $item) {
            $title = e((string) ($item['title'] ?? ''));
            $desc = e((string) ($item['desc'] ?? ''));
            $blindspotsHtml .= "<li><strong>{$title}:</strong> {$desc}</li>";
        }
        $blindspotsHtml .= '</ul>';

        $narratives = $this->buildContextualNarratives($type->type_code, $workSituation, $familyContext);

        return [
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
            '{{EI_note}}' => e($this->dimensionNote($ei)),
            '{{SN_note}}' => e($this->dimensionNote($sn)),
            '{{TF_note}}' => e($this->dimensionNote($tf)),
            '{{JP_note}}' => e($this->dimensionNote($jp)),
            '{{flexible_summary}}' => e($flexibleText),
            '{{strengths_list}}' => $strengthsHtml,
            '{{blindspots_list}}' => $blindspotsHtml,
            '{{decision_pattern_text}}' => e($narratives['decision']),
            '{{communication_pattern_text}}' => e($narratives['communication']),
            '{{work_style_text}}' => e($narratives['work_style']),
            '{{career_core_drivers}}' => e($narratives['career_drivers']),
            '{{career_paths_text}}' => e($narratives['career_paths']),
            '{{relationship_pattern_text}}' => e($narratives['relationship']),
            '{{stress_pattern_text}}' => e($narratives['stress']),
            '{{learning_style_text}}' => e($narratives['learning']),
            '{{conflict_pattern_text}}' => e($narratives['conflict']),
            '{{work_tailored_advice}}' => e($narratives['work_advice']),
            '{{family_tailored_advice}}' => e($narratives['family_advice']),
        ];
    }

    private function resolvePreferredName(TestSession $session): string
    {
        $name = $session->preferred_name ?: $session->user?->name ?: 'Sahabat';

        return trim($name);
    }

    /**
     * @param  array<string, mixed>  $axis
     */
    private function dimensionNote(array $axis): string
    {
        $label = (string) ($axis['dominant_label'] ?? '');
        $flex = ! empty($axis['is_flexible'])
            ? 'Berada di zona fleksibel; mudah menyesuaikan diri di kedua sisi.'
            : "Preferensi {$label} terasa cukup kuat dan konsisten.";

        return $flex;
    }

    /**
     * @return array<string, string>
     */
    private function buildContextualNarratives(string $code, string $workSituation, string $familyContext): array
    {
        $isE = $code[0] === 'E';
        $isN = $code[1] === 'N';
        $isF = $code[2] === 'F';
        $isJ = $code[3] === 'J';

        $decision = ($isN ? 'Kamu cenderung mencari pola konseptual dan dampak jangka panjang terlebih dahulu' : 'Kamu bertumpu pada fakta konkret, bukti nyata, dan pengalaman yang sudah teruji')
            .', lalu menyaring pilihan lewat '
            .($isF ? 'nilai kemanusiaan, keharmonisan hubungan, dan keaslian perasaan.' : 'konsistensi logika, efisiensi sistem, serta ukuran objektif yang adil.');

        $communication = ($isE ? 'Kamu sering menjernihkan pikiran sambil berdialog langsung secara terbuka dan responsif' : 'Kamu lebih nyaman merangkai gagasan di dalam kepala lebih dulu sebelum berbicara atau menuliskannya')
            .', dengan kecenderungan bahasa yang '
            .($isF ? 'hangat, empatik, dan memperhatikan nada perasaan lawan bicara.' : 'lugas, terstruktur, dan berfokus langsung pada inti persoalan.');

        $workStyle = ($isJ ? 'kamu bekerja paling tenang ketika prioritas, tenggat, dan alur tanggung jawab terpetakan jelas sejak awal' : 'kamu bekerja paling bertenaga ketika memiliki ruang otonomi, keluwesan eksperimen, dan variasi tantangan')
            .' serta mendapatkan kadar interaksi yang sesuai kebutuhan energi '
            .($isE ? 'kolaboratifmu.' : 'fokus mandirimu.');

        $careerDrivers = match (true) {
            $isN && ! $isF => 'otonomi intelektual, perancangan sistem strategis, dan pemecahan masalah kompleks',
            $isN && $isF => 'makna kemanusiaan yang tulus, kreativitas gagasan, dan ruang mendampingi pertumbuhan orang lain',
            ! $isN && ! $isF => 'kejelasan hasil nyata, ketertiban operasional, dan keahlian teknis yang terukur',
            default => 'pelayanan bermakna, kehangatan komunitas, dan kontribusi praktis yang langsung terasa manfaatnya',
        };

        $careerPaths = match ($code) {
            'INTJ', 'ENTJ' => 'Arsitek strategi bisnis, manajemen produk, konsultan sistem, riset kebijakan, atau kepemimpinan operasional.',
            'INTP', 'ENTP' => 'Analis data, rekayasa perangkat lunak, perancang inovasi produk, penulis esai analisis, atau riset teknologi.',
            'INFJ', 'ENFJ' => 'Konseling & pengembangan SDM, pendidik, strategi komunikasi sosial, penulis editorial, atau fasilitator komunitas.',
            'INFP', 'ENFP' => 'Desain pengalaman pengguna, penulis kreatif, psikologi pendidikan, pengembangan komunitas, atau kurasi konten.',
            'ISTJ', 'ESTJ' => 'Manajemen proyek, audit & keuangan, operasional logistik, tata kelola sistem, atau administrasi publik.',
            'ISFJ', 'ESFJ' => 'Layanan kesehatan & edukasi, koordinasi program komunitas, manajemen hubungan pelanggan, atau perencana acara.',
            'ISTP', 'ESTP' => 'Rekayasa lapangan, manajemen krisis operasional, pengembangan bisnis tangkas, analisis teknis, atau wirausaha praktis.',
            default => 'Desain visual & kerajinan, pengalaman pelanggan, produksi kreatif, pendampingan sosial, atau peran hospitality.',
        };

        $relationship = ($isF ? 'Kamu menunjukkan kasih sayang lewat perhatian emosional, kesetiaan mendengarkan, dan upaya menjaga kehangatan suasana' : 'Kamu menunjukkan kepedulian lewat keandalan tindakan nyata, kejujuran membangun, dan kesediaan membantu menyelesaikan masalah')
            .', sambil membutuhkan keseimbangan antara kedekatan dan '
            .($isE ? 'aktivitas sosial yang hidup.' : 'ruang hening pribadi yang dihormati.');

        $stress = ($isJ ? 'ketidakpastian berkepanjangan dan ketidakteraturan orang lain sering memicu ketegangan kendali' : 'aturan yang terlalu mengekang tanpa ruang bernapas cepat membuat energimu terkuras')
            .'. Di bawah tekanan berat, kecenderungan '
            .($isF ? 'memendam perasaan atau cemas memikirkan penilaian orang lain dapat meningkat.' : 'menarik diri secara dingin atau menjadi terlalu kritis pada detail teknis dapat menguat.');

        $learning = $isN
            ? 'Kamu menyerap materi paling cepat ketika memahami "mengapa" dan gambaran besarnya lebih dulu sebelum masuk ke latihan teknis.'
            : 'Kamu belajar paling mantap melalui contoh konkret, demonstrasi nyata, dan latihan langkah demi langkah yang langsung bisa dipraktikkan.';

        $conflict = ($isF ? 'dorongan menjaga kedamaian dapat membuatmu menunda membicarakan masalah hingga rasa kecewa menumpuk' : 'keinginan menyelesaikan pokok persoalan dengan cepat dapat terdengar terlalu tajam bagi pihak yang sedang sensitif')
            .'. Memperlambat tempo sejenak membantu kedua sisi saling mendengar.';

        $workAdvice = "Untuk peranmu saat ini ({$workSituation}), jadwalkan ritme harian yang menghormati pola {$code}: lindungi waktu fokus tanpa distraksi, komunikasikan ekspektasi sejak awal secara tertulis, dan pilih satu proyek berprioritas tinggi untuk dituntaskan sebelum menambah komitmen baru.";

        $familyAdvice = "Dalam situasi {$familyContext}, beri tahu orang terdekat secara sederhana bagaimana cara terbaik mendukung energimu—misalnya kapan kamu butuh waktu tenang sejenak dan kapan kamu siap berdiskusi penuh—sehingga kebutuhan ruang pribadi maupun kebersamaan sama-sama terjaga.";

        return [
            'decision' => $decision,
            'communication' => $communication,
            'work_style' => $workStyle,
            'career_drivers' => $careerDrivers,
            'career_paths' => $careerPaths,
            'relationship' => $relationship,
            'stress' => $stress,
            'learning' => $learning,
            'conflict' => $conflict,
            'work_advice' => $workAdvice,
            'family_advice' => $familyAdvice,
        ];
    }
}
