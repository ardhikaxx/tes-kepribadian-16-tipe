<?php

namespace App\Services;

use App\Models\PersonalityCompatibility;
use App\Models\TestResult;
use App\Support\PublicAsset;
use GdImage;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use RuntimeException;

class StoryCardService
{
    public const FORMAT_STORY_9X16 = '9x16';

    public const FORMAT_FEED_4X5 = '4x5';

    private const TEMPLATE_9X16_PATH = 'images/story-template.webp';

    private const TEMPLATE_4X5_PATH = 'images/feed-template-4x5.webp';

    private const CANVAS_WIDTH = 1080;

    /**
     * Normalize requested format into a supported format constant.
     */
    public function normalizeFormat(?string $format): string
    {
        return strtolower(trim((string) $format)) === self::FORMAT_FEED_4X5
            ? self::FORMAT_FEED_4X5
            : self::FORMAT_STORY_9X16;
    }

    /**
     * Render and return an HTTP response for downloading or previewing the Card PNG (9:16 or 4:5).
     */
    public function response(TestResult $result, bool $inline = false, string $format = self::FORMAT_STORY_9X16): Response
    {
        $resolvedFormat = $this->normalizeFormat($format);
        $result->loadMissing(['personalityType', 'testSession.user']);

        $pngBinary = $this->renderPng($result, $resolvedFormat);
        $fileName = $this->buildFileName($result, $resolvedFormat);
        $disposition = $inline ? 'inline' : 'attachment';

        return response($pngBinary, 200, [
            'Content-Type' => 'image/png',
            'Content-Disposition' => sprintf('%s; filename="%s"', $disposition, $fileName),
            'Cache-Control' => 'no-store, no-cache, must-revalidate, max-age=0',
        ]);
    }

    /**
     * Render a personalized PNG card (1080x1920 for 9x16 Story, or 1080x1350 for 4x5 Feed)
     * from its corresponding WebP template.
     */
    public function renderPng(TestResult $result, string $format = self::FORMAT_STORY_9X16): string
    {
        $resolvedFormat = $this->normalizeFormat($format);
        $templateRelative = $resolvedFormat === self::FORMAT_FEED_4X5
            ? self::TEMPLATE_4X5_PATH
            : self::TEMPLATE_9X16_PATH;

        $templatePath = PublicAsset::path($templateRelative) ?? public_path($templateRelative);
        if (! is_file($templatePath)) {
            throw new RuntimeException('Template kartu WebP tidak ditemukan: '.$templatePath);
        }

        $image = @imagecreatefromwebp($templatePath);
        if (! $image instanceof GdImage) {
            throw new RuntimeException('Gagal memuat template kartu WebP.');
        }

        imagealphablending($image, true);
        imagesavealpha($image, true);

        $result->loadMissing(['personalityType', 'testSession.user']);
        $type = $result->personalityType;
        $snapshot = $result->generated_report_snapshot_json ?? [];

        $preferredName = trim((string) (
            $snapshot['preferred_name']
            ?? $result->testSession?->preferred_name
            ?? $result->testSession?->user?->name
            ?? 'Sahabat TipeKamu'
        ));
        if ($preferredName === '') {
            $preferredName = 'Sahabat TipeKamu';
        }

        $typeCode = (string) ($result->result_type_code ?: ($type?->type_code ?? 'INFP'));
        $nickname = (string) ($type?->nickname ?? $snapshot['type']['nickname'] ?? 'Tipe Kepribadian');
        $familyName = (string) ($type?->family_name ?? $snapshot['type']['family_name'] ?? '');
        $shortSummary = (string) ($type?->short_summary ?? $snapshot['type']['short_summary'] ?? '');
        $axes = $this->normalizeAxes($result->axis_percentages_json ?? []);
        $strengths = $this->extractTopStrengths($type?->strengths_json ?? $snapshot['type']['strengths'] ?? []);
        $topMatches = $this->extractTopMatches($result, $snapshot);

        $fonts = $this->resolveFonts();
        $colors = $this->allocateColors($image);

        if ($resolvedFormat === self::FORMAT_FEED_4X5) {
            $this->renderFeed4x5Layout(
                $image,
                $preferredName,
                $typeCode,
                $nickname,
                $familyName,
                $shortSummary,
                $axes,
                $strengths,
                $topMatches,
                $fonts,
                $colors,
            );
        } else {
            // 0. Playful On-Brand Flat Geometric Decorations (sparkles, rings, confetti)
            $this->drawDecorations($image, $colors);

            // 1. User Name (centered below top logos)
            $this->drawUserName($image, $preferredName, $fonts, $colors);

            // 2. Inner Lilac Card (Type Code, Archetype, Short Summary)
            $this->drawTypeCard($image, $typeCode, $nickname, $shortSummary, $fonts, $colors);

            // 3. Four Dimensions Labels + Filled Pill Progress Bars
            $this->drawDimensions($image, $axes, $fonts, $colors);

            // 4. Extra Engaging Data: Core Strengths + Family & Best Matches + CTA Footer
            $this->drawBottomHighlights($image, $strengths, $familyName, $topMatches, $fonts, $colors);
        }

        ob_start();
        imagepng($image, null, 6);
        $binary = (string) ob_get_clean();
        imagedestroy($image);

        return $binary;
    }

    /**
     * Build a clean, share-friendly filename for the downloaded image.
     */
    public function buildFileName(TestResult $result, string $format = self::FORMAT_STORY_9X16): string
    {
        $resolvedFormat = $this->normalizeFormat($format);
        $typeCode = strtoupper((string) ($result->result_type_code ?: 'TIPEKAMU'));
        $snapshot = $result->generated_report_snapshot_json ?? [];
        $name = (string) (
            $snapshot['preferred_name']
            ?? $result->testSession?->preferred_name
            ?? $result->testSession?->user?->name
            ?? 'pengguna'
        );

        $slug = Str::slug(Str::limit($name, 30, ''));
        $suffix = $slug !== '' ? '-'.$slug : '';
        $prefix = $resolvedFormat === self::FORMAT_FEED_4X5 ? 'TipeKamu-Feed-4x5' : 'TipeKamu-Story';

        return sprintf('%s-%s%s.png', $prefix, $typeCode, $suffix);
    }

    /**
     * @param  array<string, string>  $fonts
     * @param  array<string, int>  $colors
     */
    private function drawUserName(GdImage $image, string $name, array $fonts, array $colors): void
    {
        $displayName = Str::limit($name, 34, '...');
        $fontSize = $this->fitFontSize($displayName, $fonts['extrabold'], 40.0, 26.0, 820);
        $bbox = imagettfbbox($fontSize, 0, $fonts['extrabold'], $displayName);
        $textWidth = $bbox ? abs($bbox[2] - $bbox[0]) : 0;
        $x = (int) round((self::CANVAS_WIDTH - $textWidth) / 2);

        imagettftext($image, $fontSize, 0, $x, 332, $colors['white'], $fonts['extrabold'], $displayName);
    }

    /**
     * @param  array<string, string>  $fonts
     * @param  array<string, int>  $colors
     */
    private function drawTypeCard(
        GdImage $image,
        string $typeCode,
        string $nickname,
        string $shortSummary,
        array $fonts,
        array $colors,
    ): void {
        $leftX = 154;
        $maxTextWidth = 460;

        // Type code (e.g., ISFJ)
        imagettftext($image, 76.0, 0, $leftX, 504, $colors['violet'], $fonts['extrabold'], strtoupper($typeCode));

        // Archetype nickname (e.g., Pelindung Setia)
        $nickSize = $this->fitFontSize($nickname, $fonts['bold_italic'], 27.0, 20.0, $maxTextWidth);
        imagettftext($image, $nickSize, 0, $leftX, 558, $colors['violet'], $fonts['bold_italic'], $nickname);

        // Short summary wrapped cleanly across up to 4 lines
        $lines = $this->wrapText($shortSummary, $fonts['regular'], 17.0, $maxTextWidth, 4);
        $y = 602;
        foreach ($lines as $line) {
            imagettftext($image, 17.0, 0, $leftX, $y, $colors['ink_soft'], $fonts['regular'], $line);
            $y += 28;
        }
    }

    /**
     * @param  array<int, array{code: string, left_label: string, left_pct: int, right_label: string, right_pct: int, is_left_dominant: bool, dominant_letter: string, dominant_pct: int}>  $axes
     * @param  array<string, string>  $fonts
     * @param  array<string, int>  $colors
     */
    private function drawDimensions(GdImage $image, array $axes, array $fonts, array $colors): void
    {
        $barLeft = 112;
        $barRight = 971;
        $barSpecs = [
            ['label_y' => 968, 'bar_y1' => 989, 'bar_y2' => 1040, 'fill' => $colors['coral']],
            ['label_y' => 1094, 'bar_y1' => 1115, 'bar_y2' => 1166, 'fill' => $colors['sunshine']],
            ['label_y' => 1221, 'bar_y1' => 1242, 'bar_y2' => 1293, 'fill' => $colors['mint']],
            ['label_y' => 1343, 'bar_y1' => 1364, 'bar_y2' => 1415, 'fill' => $colors['bubblegum']],
        ];

        foreach ($axes as $index => $axis) {
            if (! isset($barSpecs[$index])) {
                break;
            }

            $spec = $barSpecs[$index];
            $leftText = sprintf('%s • %d%%', $axis['left_label'], $axis['left_pct']);
            $rightText = sprintf('%d%% • %s', $axis['right_pct'], $axis['right_label']);

            $leftFont = $axis['is_left_dominant'] ? $fonts['bold'] : $fonts['regular'];
            $rightFont = $axis['is_left_dominant'] ? $fonts['regular'] : $fonts['bold'];
            $leftColor = $axis['is_left_dominant'] ? $colors['white'] : $colors['white_muted'];
            $rightColor = $axis['is_left_dominant'] ? $colors['white_muted'] : $colors['white'];

            imagettftext($image, 19.5, 0, $barLeft, $spec['label_y'], $leftColor, $leftFont, $leftText);

            $rightBbox = imagettfbbox(19.5, 0, $rightFont, $rightText);
            $rightWidth = $rightBbox ? abs($rightBbox[2] - $rightBbox[0]) : 0;
            imagettftext($image, 19.5, 0, $barRight - $rightWidth, $spec['label_y'], $rightColor, $rightFont, $rightText);

            // Draw filled pill bar inside the lilac track (with 5px inner padding)
            $pad = 5;
            $trackX1 = $barLeft + $pad;
            $trackX2 = $barRight - $pad;
            $trackWidth = $trackX2 - $trackX1;
            $fillY1 = $spec['bar_y1'] + $pad;
            $fillY2 = $spec['bar_y2'] - $pad;
            $fillHeight = $fillY2 - $fillY1;
            $radius = (int) floor($fillHeight / 2);

            $pct = max(16, min(100, $axis['dominant_pct']));
            $fillWidth = max($fillHeight + 10, (int) round($trackWidth * ($pct / 100)));

            if ($axis['is_left_dominant']) {
                $fx1 = $trackX1;
                $fx2 = $trackX1 + $fillWidth;
            } else {
                $fx2 = $trackX2;
                $fx1 = $trackX2 - $fillWidth;
            }

            $this->drawRoundedRect($image, $fx1, $fillY1, $fx2, $fillY2, $radius, $spec['fill']);

            // Draw dominant letter + percentage badge inside the filled pill in Ink #1F1B3A (contrast rule)
            $pillLabel = sprintf('%s %d%%', $axis['dominant_letter'], $axis['dominant_pct']);
            $pillBbox = imagettfbbox(15.5, 0, $fonts['extrabold'], $pillLabel);
            $pillTextW = $pillBbox ? abs($pillBbox[2] - $pillBbox[0]) : 0;
            if (($fx2 - $fx1) >= $pillTextW + 32) {
                $pillTextX = $axis['is_left_dominant']
                    ? $fx2 - $pillTextW - 18
                    : $fx1 + 18;
                $pillTextY = $fillY1 + (int) round(($fillHeight + 16) / 2);
                imagettftext($image, 15.5, 0, $pillTextX, $pillTextY, $colors['ink'], $fonts['extrabold'], $pillLabel);
            }
        }
    }

    /**
     * Draw the extra bottom highlights (Core Strengths, Family & Best Matches, Viral CTA)
     * to utilize the lower space of the purple card gracefully.
     *
     * @param  array<int, string>  $strengths
     * @param  array<int, string>  $topMatches
     * @param  array<string, string>  $fonts
     * @param  array<string, int>  $colors
     */
    private function drawBottomHighlights(
        GdImage $image,
        array $strengths,
        string $familyName,
        array $topMatches,
        array $fonts,
        array $colors,
    ): void {
        // Subtle horizontal divider below the 4th bar
        imagefilledrectangle($image, 112, 1450, 971, 1452, $colors['violet_line']);

        // Left Card: Kekuatan Utama
        $this->drawRoundedRect($image, 112, 1472, 532, 1718, 24, $colors['violet_card']);
        $this->drawRoundedRect($image, 138, 1472, 230, 1478, 3, $colors['sunshine']);
        $this->drawFourPointStar($image, 504, 1502, 13, 4, $colors['violet_line']);
        imagettftext($image, 13.5, 0, 138, 1510, $colors['sunshine'], $fonts['extrabold'], 'KEKUATAN UTAMA');

        $sy = 1548;
        $displayStrengths = array_slice($strengths, 0, 3);
        if ($displayStrengths === []) {
            $displayStrengths = ['Reflektif & Autentik', 'Peka pada Sekitar', 'Konsisten Bertumbuh'];
        }

        foreach ($displayStrengths as $strengthTitle) {
            // Mint bullet dot
            imagefilledellipse($image, 145, $sy - 6, 11, 11, $colors['mint']);
            $wrapped = $this->wrapText($strengthTitle, $fonts['semibold'], 15.5, 345, 2);
            foreach ($wrapped as $lineIdx => $line) {
                imagettftext($image, 15.5, 0, 164, $sy + ($lineIdx * 21), $colors['white'], $fonts['semibold'], $line);
            }
            $sy += count($wrapped) > 1 ? 52 : 40;
            if ($sy > 1698) {
                break;
            }
        }

        // Right Card: Keluarga Tipe + Paling Cocok Dengan
        $this->drawRoundedRect($image, 552, 1472, 971, 1718, 24, $colors['violet_card']);
        $this->drawRoundedRect($image, 578, 1472, 670, 1478, 3, $colors['mint']);
        $this->drawFourPointStar($image, 943, 1502, 13, 4, $colors['violet_line']);
        imagettftext($image, 13.5, 0, 578, 1510, $colors['mint'], $fonts['extrabold'], 'KELUARGA TIPE');

        $familyLabel = $familyName !== '' ? 'Keluarga '.$familyName : '16 Tipe Kepribadian';
        $familySize = $this->fitFontSize($familyLabel, $fonts['bold'], 22.0, 16.0, 365);
        imagettftext($image, $familySize, 0, 578, 1554, $colors['white'], $fonts['bold'], $familyLabel);

        // Divider inside right card
        imagefilledrectangle($image, 578, 1580, 945, 1581, $colors['violet_line']);

        imagettftext($image, 13.5, 0, 578, 1618, $colors['bubblegum'], $fonts['extrabold'], 'PALING COCOK DENGAN');

        $pillColors = [$colors['sunshine_soft'], $colors['mint_soft'], $colors['coral_soft']];
        $px = 578;
        $py1 = 1638;
        $py2 = 1684;
        foreach (array_slice($topMatches, 0, 3) as $idx => $matchCode) {
            $pillBg = $pillColors[$idx % count($pillColors)];
            $pillW = 110;
            $this->drawRoundedRect($image, $px, $py1, $px + $pillW, $py2, 18, $pillBg);

            $codeBbox = imagettfbbox(17.0, 0, $fonts['extrabold'], $matchCode);
            $codeW = $codeBbox ? abs($codeBbox[2] - $codeBbox[0]) : 0;
            $codeX = $px + (int) round(($pillW - $codeW) / 2);
            imagettftext($image, 17.0, 0, $codeX, 1669, $colors['ink'], $fonts['extrabold'], $matchCode);

            $px += $pillW + 14;
        }

        // Bottom Viral CTA Pill
        $this->drawRoundedRect($image, 112, 1736, 971, 1806, 35, $colors['violet_dark']);
        $ctaPrefix = 'Cek tipe kepribadianmu gratis di ';
        $ctaBrand = $this->resolvePublicHostLabel();

        $prefixBox = imagettfbbox(18.0, 0, $fonts['semibold'], $ctaPrefix);
        $brandBox = imagettfbbox(18.5, 0, $fonts['extrabold'], $ctaBrand);
        $prefixW = $prefixBox ? abs($prefixBox[2] - $prefixBox[0]) : 0;
        $brandW = $brandBox ? abs($brandBox[2] - $brandBox[0]) : 0;
        $totalW = $prefixW + $brandW + 6;
        $startX = (int) round((self::CANVAS_WIDTH - $totalW) / 2);

        // Flanking mini sparkles inside CTA pill
        $this->drawFourPointStar($image, $startX - 24, 1771, 10, 3, $colors['sunshine']);
        $this->drawFourPointStar($image, $startX + $totalW + 24, 1771, 10, 3, $colors['mint']);

        imagettftext($image, 18.0, 0, $startX, 1779, $colors['white'], $fonts['semibold'], $ctaPrefix);
        imagettftext($image, 18.5, 0, $startX + $prefixW + 6, 1779, $colors['sunshine'], $fonts['extrabold'], $ctaBrand);
    }

    /**
     * Normalize axis_percentages_json into a fixed 4-dimension ordered list.
     *
     * @param  array<string, mixed>  $rawAxes
     * @return array<int, array{code: string, left_label: string, left_pct: int, right_label: string, right_pct: int, is_left_dominant: bool, dominant_letter: string, dominant_pct: int}>
     */
    private function normalizeAxes(array $rawAxes): array
    {
        $defaults = [
            'EI' => ['left_letter' => 'E', 'left_label' => 'Ekstrovert', 'right_letter' => 'I', 'right_label' => 'Introvert'],
            'SN' => ['left_letter' => 'S', 'left_label' => 'Sensing', 'right_letter' => 'N', 'right_label' => 'Intuition'],
            'TF' => ['left_letter' => 'T', 'left_label' => 'Thinking', 'right_letter' => 'F', 'right_label' => 'Feeling'],
            'JP' => ['left_letter' => 'J', 'left_label' => 'Judging', 'right_letter' => 'P', 'right_label' => 'Perceiving'],
        ];

        $normalized = [];
        foreach ($defaults as $code => $fallback) {
            $axis = is_array($rawAxes[$code] ?? null) ? $rawAxes[$code] : [];
            $leftLetter = (string) ($axis['left_letter'] ?? $fallback['left_letter']);
            $rightLetter = (string) ($axis['right_letter'] ?? $fallback['right_letter']);
            $leftLabel = (string) ($axis['left_label'] ?? $fallback['left_label']);
            $rightLabel = (string) ($axis['right_label'] ?? $fallback['right_label']);
            $leftPct = (int) ($axis['left_percentage'] ?? 50);
            $rightPct = (int) ($axis['right_percentage'] ?? (100 - $leftPct));
            $dominantLetter = (string) ($axis['dominant_letter'] ?? ($leftPct >= $rightPct ? $leftLetter : $rightLetter));
            $isLeftDominant = $dominantLetter === $leftLetter;

            $normalized[] = [
                'code' => $code,
                'left_label' => $leftLabel,
                'left_pct' => $leftPct,
                'right_label' => $rightLabel,
                'right_pct' => $rightPct,
                'is_left_dominant' => $isLeftDominant,
                'dominant_letter' => $dominantLetter,
                'dominant_pct' => $isLeftDominant ? $leftPct : $rightPct,
            ];
        }

        return $normalized;
    }

    /**
     * @param  array<int, mixed>  $strengths
     * @return array<int, string>
     */
    private function extractTopStrengths(array $strengths): array
    {
        $titles = [];
        foreach ($strengths as $item) {
            if (is_array($item) && ! empty($item['title'])) {
                $titles[] = trim((string) $item['title']);
            } elseif (is_string($item) && trim($item) !== '') {
                $titles[] = trim($item);
            }
        }

        return $titles;
    }

    /**
     * Extract top 3 compatible personality type codes from the report snapshot or database.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<int, string>
     */
    private function extractTopMatches(TestResult $result, array $snapshot): array
    {
        $matrix = $snapshot['compatibility_matrix'] ?? [];

        if (! is_array($matrix) || $matrix === []) {
            $matrix = PersonalityCompatibility::query()
                ->where('type_code', $result->result_type_code)
                ->get()
                ->map(fn (PersonalityCompatibility $item): array => [
                    'partner_type_code' => $item->partner_type_code,
                    'compatibility_level' => $item->compatibility_level,
                ])
                ->all();
        }

        $scoreLevel = static function (string $level): int {
            $lower = Str::lower($level);

            return match (true) {
                str_contains($lower, 'sangat') || str_contains($lower, 'tinggi') || str_contains($lower, 'alami') => 3,
                str_contains($lower, 'harmonis') || str_contains($lower, 'baik') || str_contains($lower, 'saling') => 2,
                default => 1,
            };
        };

        usort($matrix, static function (array $a, array $b) use ($scoreLevel): int {
            return $scoreLevel((string) ($b['compatibility_level'] ?? ''))
                <=> $scoreLevel((string) ($a['compatibility_level'] ?? ''));
        });

        $codes = [];
        foreach ($matrix as $entry) {
            $code = strtoupper(trim((string) ($entry['partner_type_code'] ?? '')));
            if ($code !== '' && $code !== strtoupper((string) $result->result_type_code) && ! in_array($code, $codes, true)) {
                $codes[] = $code;
            }
            if (count($codes) >= 3) {
                break;
            }
        }

        return $codes !== [] ? $codes : ['ENFP', 'INFJ', 'ENTP'];
    }

    private function resolvePublicHostLabel(): string
    {
        $host = (string) parse_url((string) config('app.url'), PHP_URL_HOST);
        if ($host === '' || in_array($host, ['localhost', '127.0.0.1', '::1'], true)) {
            return 'TipeKamu';
        }

        return preg_replace('/^www\./i', '', $host) ?: 'TipeKamu';
    }

    /**
     * @return array<string, string>
     */
    private function resolveFonts(): array
    {
        $fontDir = resource_path('fonts');
        $fallbackRegular = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans.ttf');
        $fallbackBold = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans-Bold.ttf');
        $fallbackItalic = base_path('vendor/dompdf/dompdf/lib/fonts/DejaVuSans-BoldOblique.ttf');

        $pick = static fn (string $file, string $fallback): string => is_file($fontDir.DIRECTORY_SEPARATOR.$file)
            ? $fontDir.DIRECTORY_SEPARATOR.$file
            : $fallback;

        return [
            'regular' => $pick('PlusJakartaSans-Regular.ttf', $fallbackRegular),
            'semibold' => $pick('PlusJakartaSans-SemiBold.ttf', $fallbackBold),
            'bold' => $pick('PlusJakartaSans-Bold.ttf', $fallbackBold),
            'extrabold' => $pick('PlusJakartaSans-ExtraBold.ttf', $fallbackBold),
            'bold_italic' => $pick('PlusJakartaSans-BoldItalic.ttf', $fallbackItalic),
        ];
    }

    /**
     * @return array<string, int>
     */
    private function allocateColors(GdImage $image): array
    {
        return [
            'white' => imagecolorallocate($image, 255, 255, 255),
            'white_muted' => imagecolorallocate($image, 224, 217, 254),
            'ink' => imagecolorallocate($image, 0x1F, 0x1B, 0x3A),
            'ink_soft' => imagecolorallocate($image, 0x4A, 0x45, 0x66),
            'violet' => imagecolorallocate($image, 0x6C, 0x4C, 0xF1),
            'violet_dark' => imagecolorallocate($image, 0x3B, 0x2A, 0x8C),
            'violet_card' => imagecolorallocate($image, 0x59, 0x3B, 0xD9),
            'violet_line' => imagecolorallocate($image, 0x8B, 0x70, 0xF6),
            'coral' => imagecolorallocate($image, 0xFF, 0x7A, 0x59),
            'coral_soft' => imagecolorallocate($image, 0xFF, 0xE6, 0xDE),
            'sunshine' => imagecolorallocate($image, 0xFF, 0xC9, 0x3C),
            'sunshine_soft' => imagecolorallocate($image, 0xFF, 0xF1, 0xCC),
            'mint' => imagecolorallocate($image, 0x2E, 0xC4, 0xB6),
            'mint_soft' => imagecolorallocate($image, 0xD9, 0xF5, 0xF2),
            'bubblegum' => imagecolorallocate($image, 0xFF, 0x6F, 0xAE),
        ];
    }

    private function fitFontSize(string $text, string $font, float $maxSize, float $minSize, int $maxWidth): float
    {
        $size = $maxSize;
        while ($size > $minSize) {
            $bbox = imagettfbbox($size, 0, $font, $text);
            $width = $bbox ? abs($bbox[2] - $bbox[0]) : 0;
            if ($width <= $maxWidth) {
                return $size;
            }
            $size -= 1.5;
        }

        return $minSize;
    }

    /**
     * Word-wrap text to fit within $maxWidth pixels, capped at $maxLines.
     *
     * @return array<int, string>
     */
    private function wrapText(string $text, string $font, float $fontSize, int $maxWidth, int $maxLines): array
    {
        $clean = trim((string) preg_replace('/\s+/', ' ', $text));
        if ($clean === '') {
            return [];
        }

        $words = explode(' ', $clean);
        $lines = [];
        $current = '';

        foreach ($words as $word) {
            $candidate = $current === '' ? $word : $current.' '.$word;
            $bbox = imagettfbbox($fontSize, 0, $font, $candidate);
            $width = $bbox ? abs($bbox[2] - $bbox[0]) : 0;

            if ($width <= $maxWidth || $current === '') {
                $current = $candidate;
            } else {
                $lines[] = $current;
                $current = $word;

                if (count($lines) === $maxLines) {
                    $lastIdx = $maxLines - 1;
                    $lines[$lastIdx] = rtrim($lines[$lastIdx], '.,;: ').'...';

                    return $lines;
                }
            }
        }

        if ($current !== '' && count($lines) < $maxLines) {
            $lines[] = $current;
        }

        return $lines;
    }

    /**
     * Render the 4:5 (1080x1350) portrait feed card layout.
     *
     * @param  array<int, array{code: string, left_label: string, left_pct: int, right_label: string, right_pct: int, is_left_dominant: bool, dominant_letter: string, dominant_pct: int}>  $axes
     * @param  array<int, string>  $strengths
     * @param  array<int, string>  $topMatches
     * @param  array<string, string>  $fonts
     * @param  array<string, int>  $colors
     */
    private function renderFeed4x5Layout(
        GdImage $image,
        string $preferredName,
        string $typeCode,
        string $nickname,
        string $familyName,
        string $shortSummary,
        array $axes,
        array $strengths,
        array $topMatches,
        array $fonts,
        array $colors,
    ): void {
        // 0. Subtle corner sparkles flanking P2JAPSI x TipeKamu header
        $this->drawFourPointStar($image, 146, 142, 18, 5, $colors['sunshine']);
        $this->drawHollowCircle($image, 194, 192, 18, 3, $colors['mint']);
        imagefilledellipse($image, 128, 206, 10, 10, $colors['bubblegum']);

        $this->drawFourPointStar($image, 932, 140, 20, 6, $colors['coral']);
        $this->drawHollowCircle($image, 886, 194, 18, 3, $colors['sunshine']);
        imagefilledellipse($image, 954, 202, 10, 10, $colors['mint']);

        // Subtle sparkle inside top-right of inner lilac card (clear of brain mark)
        $this->drawFourPointStar($image, 936, 314, 13, 4, $colors['sunshine']);
        imagefilledellipse($image, 908, 304, 8, 8, $colors['bubblegum']);

        // 1. User Name (centered at Y=252)
        $displayName = Str::limit($preferredName, 34, '...');
        $nameSize = $this->fitFontSize($displayName, $fonts['extrabold'], 34.0, 24.0, 820);
        $nameBox = imagettfbbox($nameSize, 0, $fonts['extrabold'], $displayName);
        $nameW = $nameBox ? abs($nameBox[2] - $nameBox[0]) : 0;
        imagettftext($image, $nameSize, 0, (int) round((self::CANVAS_WIDTH - $nameW) / 2), 252, $colors['white'], $fonts['extrabold'], $displayName);

        // 2. Inner Lilac Card (Y = 282 .. 588) — Type Code, Nickname, 3-line Summary
        $leftX = 152;
        $maxTextWidth = 490;
        imagettftext($image, 66.0, 0, $leftX, 390, $colors['violet'], $fonts['extrabold'], strtoupper($typeCode));

        $nickSize = $this->fitFontSize($nickname, $fonts['bold_italic'], 24.5, 18.0, $maxTextWidth);
        imagettftext($image, $nickSize, 0, $leftX, 438, $colors['violet'], $fonts['bold_italic'], $nickname);

        $summaryLines = $this->wrapText($shortSummary, $fonts['regular'], 16.0, $maxTextWidth, 4);
        $sy = 476;
        foreach ($summaryLines as $line) {
            imagettftext($image, 16.0, 0, $leftX, $sy, $colors['ink_soft'], $fonts['regular'], $line);
            $sy += 25;
        }

        // 3. Heading "Ringkasan Empat Dimensi" + playful confetti cluster on right
        imagettftext($image, 29.0, 0, 112, 650, $colors['white'], $fonts['extrabold'], 'Ringkasan Empat Dimensi');

        $this->drawFourPointStar($image, 916, 636, 20, 6, $colors['sunshine']);
        $this->drawConfettiPill($image, 856, 634, 30, 10, -24.0, $colors['coral']);
        $this->drawHollowCircle($image, 804, 642, 20, 4, $colors['bubblegum']);
        $this->drawConfettiPill($image, 954, 650, 24, 9, 22.0, $colors['mint']);

        // 4. Four Dimensions (compact, razor-sharp)
        $barLeft = 112;
        $barRight = 971;
        $barSpecs = [
            ['label_y' => 702, 'bar_y1' => 714, 'bar_y2' => 750, 'fill' => $colors['coral']],
            ['label_y' => 776, 'bar_y1' => 788, 'bar_y2' => 824, 'fill' => $colors['sunshine']],
            ['label_y' => 850, 'bar_y1' => 862, 'bar_y2' => 898, 'fill' => $colors['mint']],
            ['label_y' => 924, 'bar_y1' => 936, 'bar_y2' => 972, 'fill' => $colors['bubblegum']],
        ];

        foreach ($axes as $index => $axis) {
            if (! isset($barSpecs[$index])) {
                break;
            }

            $spec = $barSpecs[$index];
            $leftText = sprintf('%s • %d%%', $axis['left_label'], $axis['left_pct']);
            $rightText = sprintf('%d%% • %s', $axis['right_pct'], $axis['right_label']);

            $leftFont = $axis['is_left_dominant'] ? $fonts['bold'] : $fonts['regular'];
            $rightFont = $axis['is_left_dominant'] ? $fonts['regular'] : $fonts['bold'];
            $leftColor = $axis['is_left_dominant'] ? $colors['white'] : $colors['white_muted'];
            $rightColor = $axis['is_left_dominant'] ? $colors['white_muted'] : $colors['white'];

            imagettftext($image, 16.5, 0, $barLeft, $spec['label_y'], $leftColor, $leftFont, $leftText);

            $rightBbox = imagettfbbox(16.5, 0, $rightFont, $rightText);
            $rightWidth = $rightBbox ? abs($rightBbox[2] - $rightBbox[0]) : 0;
            imagettftext($image, 16.5, 0, $barRight - $rightWidth, $spec['label_y'], $rightColor, $rightFont, $rightText);

            $pad = 4;
            $trackX1 = $barLeft + $pad;
            $trackX2 = $barRight - $pad;
            $trackWidth = $trackX2 - $trackX1;
            $fillY1 = $spec['bar_y1'] + $pad;
            $fillY2 = $spec['bar_y2'] - $pad;
            $fillHeight = $fillY2 - $fillY1;
            $radius = (int) floor($fillHeight / 2);

            $pct = max(16, min(100, $axis['dominant_pct']));
            $fillWidth = max($fillHeight + 10, (int) round($trackWidth * ($pct / 100)));

            if ($axis['is_left_dominant']) {
                $fx1 = $trackX1;
                $fx2 = $trackX1 + $fillWidth;
            } else {
                $fx2 = $trackX2;
                $fx1 = $trackX2 - $fillWidth;
            }

            $this->drawRoundedRect($image, $fx1, $fillY1, $fx2, $fillY2, $radius, $spec['fill']);

            $pillLabel = sprintf('%s %d%%', $axis['dominant_letter'], $axis['dominant_pct']);
            $pillBbox = imagettfbbox(13.0, 0, $fonts['extrabold'], $pillLabel);
            $pillTextW = $pillBbox ? abs($pillBbox[2] - $pillBbox[0]) : 0;
            if (($fx2 - $fx1) >= $pillTextW + 26) {
                $pillTextX = $axis['is_left_dominant']
                    ? $fx2 - $pillTextW - 14
                    : $fx1 + 14;
                $pillTextY = $fillY1 + (int) round(($fillHeight + 13) / 2);
                imagettftext($image, 13.0, 0, $pillTextX, $pillTextY, $colors['ink'], $fonts['extrabold'], $pillLabel);
            }
        }

        // 5. Divider + Two-Column Highlight Cards (Y = 1012 .. 1188)
        imagefilledrectangle($image, 112, 994, 971, 996, $colors['violet_line']);

        // Left Card: Kekuatan Utama (top 2-3 strengths)
        $this->drawRoundedRect($image, 112, 1012, 532, 1188, 22, $colors['violet_card']);
        $this->drawRoundedRect($image, 136, 1012, 224, 1017, 3, $colors['sunshine']);
        $this->drawFourPointStar($image, 506, 1038, 11, 3, $colors['violet_line']);
        imagettftext($image, 12.5, 0, 136, 1046, $colors['sunshine'], $fonts['extrabold'], 'KEKUATAN UTAMA');

        $cy = 1078;
        $displayStrengths = array_slice($strengths, 0, 3);
        if ($displayStrengths === []) {
            $displayStrengths = ['Reflektif & Autentik', 'Peka pada Sekitar', 'Konsisten Bertumbuh'];
        }

        foreach ($displayStrengths as $strengthTitle) {
            imagefilledellipse($image, 142, $cy - 5, 9, 9, $colors['mint']);
            $wrapped = $this->wrapText($strengthTitle, $fonts['semibold'], 13.5, 355, 2);
            foreach ($wrapped as $lineIdx => $line) {
                imagettftext($image, 13.5, 0, 158, $cy + ($lineIdx * 18), $colors['white'], $fonts['semibold'], $line);
            }
            $cy += count($wrapped) > 1 ? 42 : 31;
            if ($cy > 1174) {
                break;
            }
        }

        // Right Card: Keluarga Tipe + Paling Cocok Dengan
        $this->drawRoundedRect($image, 552, 1012, 971, 1188, 22, $colors['violet_card']);
        $this->drawRoundedRect($image, 576, 1012, 664, 1017, 3, $colors['mint']);
        $this->drawFourPointStar($image, 945, 1038, 11, 3, $colors['violet_line']);
        imagettftext($image, 12.5, 0, 576, 1046, $colors['mint'], $fonts['extrabold'], 'KELUARGA TIPE');

        $familyLabel = $familyName !== '' ? 'Keluarga '.$familyName : '16 Tipe Kepribadian';
        $familySize = $this->fitFontSize($familyLabel, $fonts['bold'], 19.5, 15.0, 365);
        imagettftext($image, $familySize, 0, 576, 1080, $colors['white'], $fonts['bold'], $familyLabel);

        imagefilledrectangle($image, 576, 1098, 945, 1099, $colors['violet_line']);
        imagettftext($image, 12.0, 0, 576, 1126, $colors['bubblegum'], $fonts['extrabold'], 'PALING COCOK DENGAN');

        $pillColors = [$colors['sunshine_soft'], $colors['mint_soft'], $colors['coral_soft']];
        $px = 576;
        foreach (array_slice($topMatches, 0, 3) as $idx => $matchCode) {
            $pillW = 110;
            $this->drawRoundedRect($image, $px, 1140, $px + $pillW, 1174, 15, $pillColors[$idx % count($pillColors)]);

            $codeBox = imagettfbbox(15.0, 0, $fonts['extrabold'], $matchCode);
            $codeW = $codeBox ? abs($codeBox[2] - $codeBox[0]) : 0;
            imagettftext($image, 15.0, 0, $px + (int) round(($pillW - $codeW) / 2), 1164, $colors['ink'], $fonts['extrabold'], $matchCode);
            $px += $pillW + 14;
        }

        // 6. Bottom Viral CTA Pill (Y = 1206 .. 1262)
        $this->drawRoundedRect($image, 112, 1206, 971, 1262, 28, $colors['violet_dark']);
        $ctaPrefix = 'Cek tipe kepribadianmu gratis di ';
        $ctaBrand = $this->resolvePublicHostLabel();

        $prefixBox = imagettfbbox(16.5, 0, $fonts['semibold'], $ctaPrefix);
        $brandBox = imagettfbbox(17.0, 0, $fonts['extrabold'], $ctaBrand);
        $prefixW = $prefixBox ? abs($prefixBox[2] - $prefixBox[0]) : 0;
        $brandW = $brandBox ? abs($brandBox[2] - $brandBox[0]) : 0;
        $totalW = $prefixW + $brandW + 6;
        $startX = (int) round((self::CANVAS_WIDTH - $totalW) / 2);

        $this->drawFourPointStar($image, $startX - 22, 1234, 9, 3, $colors['sunshine']);
        $this->drawFourPointStar($image, $startX + $totalW + 22, 1234, 9, 3, $colors['mint']);

        imagettftext($image, 16.5, 0, $startX, 1241, $colors['white'], $fonts['semibold'], $ctaPrefix);
        imagettftext($image, 17.0, 0, $startX + $prefixW + 6, 1241, $colors['sunshine'], $fonts['extrabold'], $ctaBrand);
    }

    /**
     * Draw tasteful flat geometric decorations (sparkles, confetti capsules, rings, and 4-color brand dots)
     * in open negative spaces without overlapping any text or logo.
     *
     * @param  array<string, int>  $colors
     */
    private function drawDecorations(GdImage $image, array $colors): void
    {
        // 1. Subtle top corners flanking the P2JAPSI + TipeKamu header
        $this->drawFourPointStar($image, 146, 152, 20, 6, $colors['sunshine']);
        $this->drawHollowCircle($image, 198, 212, 22, 4, $colors['mint']);
        imagefilledellipse($image, 128, 228, 12, 12, $colors['bubblegum']);

        $this->drawFourPointStar($image, 932, 148, 22, 7, $colors['coral']);
        $this->drawHollowCircle($image, 886, 216, 20, 4, $colors['sunshine']);
        imagefilledellipse($image, 954, 222, 12, 12, $colors['mint']);

        // 2. Subtle sparkle inside top-right of inner lilac card (clear of brain icon)
        $this->drawFourPointStar($image, 934, 420, 14, 4, $colors['sunshine']);
        imagefilledellipse($image, 904, 408, 8, 8, $colors['bubblegum']);

        // 3. Playful editorial confetti cluster in the open right pocket beside "Ringkasan Empat Dimensi"
        $this->drawFourPointStar($image, 898, 826, 28, 8, $colors['sunshine']);
        $this->drawFourPointStar($image, 820, 886, 17, 5, $colors['mint']);
        $this->drawHollowCircle($image, 760, 824, 28, 5, $colors['bubblegum']);
        $this->drawConfettiPill($image, 828, 816, 36, 12, -28.0, $colors['coral']);
        $this->drawConfettiPill($image, 924, 886, 34, 12, 24.0, $colors['bubblegum']);
        $this->drawConfettiPill($image, 718, 878, 28, 10, -18.0, $colors['sunshine']);
        imagefilledellipse($image, 868, 864, 13, 13, $colors['white_muted']);
        imagefilledellipse($image, 952, 844, 10, 10, $colors['mint']);
    }

    /**
     * Draw a crisp 4-point sparkle star centered at ($cx, $cy).
     */
    private function drawFourPointStar(GdImage $image, int $cx, int $cy, int $outerR, int $innerR, int $color): void
    {
        $points = [
            $cx, $cy - $outerR,
            $cx + $innerR, $cy - $innerR,
            $cx + $outerR, $cy,
            $cx + $innerR, $cy + $innerR,
            $cx, $cy + $outerR,
            $cx - $innerR, $cy + $innerR,
            $cx - $outerR, $cy,
            $cx - $innerR, $cy - $innerR,
        ];

        imagefilledpolygon($image, $points, $color);
    }

    /**
     * Draw a clean hollow circle (ring) centered at ($cx, $cy).
     */
    private function drawHollowCircle(GdImage $image, int $cx, int $cy, int $diameter, int $thickness, int $color): void
    {
        $steps = max(1, $thickness);
        for ($i = 0; $i < $steps; $i++) {
            $d = max(2, $diameter - ($i * 2));
            imageellipse($image, $cx, $cy, $d, $d, $color);
        }
    }

    /**
     * Draw a rotated flat confetti capsule centered at ($cx, $cy).
     */
    private function drawConfettiPill(
        GdImage $image,
        int $cx,
        int $cy,
        int $length,
        int $thickness,
        float $angleDeg,
        int $color,
    ): void {
        $rad = deg2rad($angleDeg);
        $half = ($length - $thickness) / 2;
        $dx = cos($rad) * $half;
        $dy = sin($rad) * $half;

        $x1 = (int) round($cx - $dx);
        $y1 = (int) round($cy - $dy);
        $x2 = (int) round($cx + $dx);
        $y2 = (int) round($cy + $dy);

        imagesetthickness($image, $thickness);
        imageline($image, $x1, $y1, $x2, $y2, $color);
        imagesetthickness($image, 1);

        imagefilledellipse($image, $x1, $y1, $thickness, $thickness, $color);
        imagefilledellipse($image, $x2, $y2, $thickness, $thickness, $color);
    }

    /**
     * Draw a solid filled rounded rectangle with smooth corners.
     */
    private function drawRoundedRect(GdImage $image, int $x1, int $y1, int $x2, int $y2, int $radius, int $color): void
    {
        $maxRadius = (int) floor(min($x2 - $x1, $y2 - $y1) / 2);
        $r = max(0, min($radius, $maxRadius));

        if ($r === 0) {
            imagefilledrectangle($image, $x1, $y1, $x2, $y2, $color);

            return;
        }

        imagefilledrectangle($image, $x1 + $r, $y1, $x2 - $r, $y2, $color);
        imagefilledrectangle($image, $x1, $y1 + $r, $x2, $y2 - $r, $color);

        $d = $r * 2;
        imagefilledellipse($image, $x1 + $r, $y1 + $r, $d, $d, $color);
        imagefilledellipse($image, $x2 - $r, $y1 + $r, $d, $d, $color);
        imagefilledellipse($image, $x1 + $r, $y2 - $r, $d, $d, $color);
        imagefilledellipse($image, $x2 - $r, $y2 - $r, $d, $d, $color);
    }
}
