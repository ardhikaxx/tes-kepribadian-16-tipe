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
}
