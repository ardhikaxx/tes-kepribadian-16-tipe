<?php

namespace App\Services;

use App\Models\SiteSetting;
use App\Models\TestResult;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class ReportPdfService
{
    public function download(TestResult $result): Response
    {
        $result->loadMissing(['personalityType', 'testSession', 'user']);

        $snapshot = $result->generated_report_snapshot_json;
        $type = $result->personalityType;
        $typeCode = $result->result_type_code;
        $preferredName = (string) ($snapshot['preferred_name'] ?? $result->testSession?->preferred_name ?? $result->user?->name ?? 'Pengguna');

        $illustrationDataUri = $this->resolveIllustrationDataUri($type?->illustration_path, $typeCode);
        $headerLogoLockupDataUri = $this->resolveHeaderLogoLockupDataUri();
        $topMatches = $this->extractTopMatches($snapshot, $typeCode);

        $fontCacheDir = storage_path('fonts');
        if (! is_dir($fontCacheDir)) {
            mkdir($fontCacheDir, 0755, true);
        }

        $settings = SiteSetting::allCached();

        $pdf = Pdf::loadView('pdf.report', [
            'result' => $result,
            'session' => $result->testSession,
            'type' => $type,
            'snapshot' => $snapshot,
            'axes' => $result->axis_percentages_json ?? [],
            'flexibleAxes' => $result->flexible_axes_json ?? [],
            'illustrationDataUri' => $illustrationDataUri,
            'headerLogoLockupDataUri' => $headerLogoLockupDataUri,
            'topMatches' => $topMatches,
            'siteName' => $settings['site_name'] ?? 'TipeKamu',
            'disclaimer' => $settings['disclaimer_text'] ?? 'Asesmen reflektif non-klinis.',
        ])->setPaper('a4', 'portrait');

        $slugName = Str::slug($preferredName) ?: 'pengguna';
        $filename = "laporan-kepribadian-{$typeCode}-{$slugName}.pdf";

        return $pdf->download($filename);
    }

    private function resolveIllustrationDataUri(?string $path, string $typeCode): ?string
    {
        $candidates = [];

        if (! empty($path)) {
            $candidates[] = public_path(ltrim($path, '/'));
            $candidates[] = storage_path('app/public/'.ltrim($path, '/'));
        }

        $candidates[] = public_path('images/types/'.strtolower($typeCode).'.webp');

        foreach ($candidates as $filePath) {
            if (is_file($filePath) && is_readable($filePath)) {
                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

                // Convert WebP to PNG data URI in-memory for universal DomPDF compatibility
                if ($ext === 'webp' && function_exists('imagecreatefromwebp')) {
                    $gd = @imagecreatefromwebp($filePath);
                    if ($gd !== false) {
                        imagesavealpha($gd, true);
                        ob_start();
                        imagepng($gd);
                        $pngRaw = ob_get_clean();
                        imagedestroy($gd);
                        if ($pngRaw !== false && $pngRaw !== '') {
                            return 'data:image/png;base64,'.base64_encode($pngRaw);
                        }
                    }
                }

                $mime = match ($ext) {
                    'svg' => 'image/svg+xml',
                    'png' => 'image/png',
                    'jpg', 'jpeg' => 'image/jpeg',
                    'webp' => 'image/webp',
                    default => null,
                };

                if ($mime !== null) {
                    $raw = file_get_contents($filePath);
                    if ($raw !== false) {
                        return 'data:'.$mime.';base64,'.base64_encode($raw);
                    }
                }
            }
        }

        return null;
    }

    /**
     * Extract the exact proportional P2JAPSI + TipeKamu header lockup from the Story template
     * as a transparent pure-white PNG data URI so alignment and proportions match Story & Feed.
     */
    private function resolveHeaderLogoLockupDataUri(): ?string
    {
        $templatePath = public_path('images/story-template.webp');
        if (! is_file($templatePath) || ! function_exists('imagecreatefromwebp')) {
            return null;
        }

        $src = @imagecreatefromwebp($templatePath);
        if ($src === false) {
            return null;
        }

        $x0 = 274;
        $y0 = 95;
        $w = 530;
        $h = 98;

        if (imagesx($src) < ($x0 + $w) || imagesy($src) < ($y0 + $h)) {
            imagedestroy($src);

            return null;
        }

        $out = imagecreatetruecolor($w, $h);
        imagealphablending($out, false);
        imagesavealpha($out, true);
        imagefill($out, 0, 0, imagecolorallocatealpha($out, 255, 255, 255, 127));

        $alphaPalette = [];
        for ($a = 0; $a <= 127; $a++) {
            $alphaPalette[$a] = imagecolorallocatealpha($out, 255, 255, 255, $a);
        }

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgba = imagecolorat($src, $x0 + $x, $y0 + $y);
                $r = ($rgba >> 16) & 0xFF;
                $g = ($rgba >> 8) & 0xFF;
                $t = (($r - 108) / 147.0 + ($g - 77) / 178.0) / 2.0;

                if ($t < 0.03) {
                    continue;
                }

                $t = min(1.0, $t);
                $alpha = max(0, min(127, 127 - (int) round($t * 127)));
                imagesetpixel($out, $x, $y, $alphaPalette[$alpha]);
            }
        }
        imagedestroy($src);

        ob_start();
        imagepng($out);
        $pngRaw = ob_get_clean();
        imagedestroy($out);

        if ($pngRaw === false || $pngRaw === '') {
            return null;
        }

        return 'data:image/png;base64,'.base64_encode($pngRaw);
    }

    /**
     * Extract top 3 compatible type codes from the report snapshot for the PDF highlight card.
     *
     * @param  array<string, mixed>  $snapshot
     * @return array<int, string>
     */
    private function extractTopMatches(array $snapshot, string $typeCode): array
    {
        $matrix = $snapshot['compatibility_matrix'] ?? [];
        if (! is_array($matrix) || $matrix === []) {
            return [];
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
            if ($code !== '' && $code !== strtoupper($typeCode) && ! in_array($code, $codes, true)) {
                $codes[] = $code;
            }
            if (count($codes) >= 3) {
                break;
            }
        }

        return $codes;
    }
}
