<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kepribadian {{ $result->result_type_code }}</title>
    <style>
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('file://{{ str_replace('\\', '/', resource_path('fonts/PlusJakartaSans-Regular.ttf')) }}') format('truetype');
            font-weight: 400;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('file://{{ str_replace('\\', '/', resource_path('fonts/PlusJakartaSans-SemiBold.ttf')) }}') format('truetype');
            font-weight: 600;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('file://{{ str_replace('\\', '/', resource_path('fonts/PlusJakartaSans-Bold.ttf')) }}') format('truetype');
            font-weight: 700;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('file://{{ str_replace('\\', '/', resource_path('fonts/PlusJakartaSans-ExtraBold.ttf')) }}') format('truetype');
            font-weight: 800;
            font-style: normal;
        }
        @font-face {
            font-family: 'Plus Jakarta Sans';
            src: url('file://{{ str_replace('\\', '/', resource_path('fonts/PlusJakartaSans-BoldItalic.ttf')) }}') format('truetype');
            font-weight: 700;
            font-style: italic;
        }

        @page {
            margin: 22mm 13mm 14mm 13mm;
        }

        body {
            font-family: 'Plus Jakarta Sans', DejaVu Sans, sans-serif;
            color: #1F1B3A;
            font-size: 9.2pt;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }

        /* Warm Cream Background Repeating on Every Page */
        .pdf-cream-canvas {
            position: fixed;
            top: -22mm;
            left: -13mm;
            right: -13mm;
            bottom: -14mm;
            background-color: #FFF8EE;
            z-index: -20;
        }

        /* Fixed Violet Running Header Band (Every Page) */
        .pdf-header-band {
            position: fixed;
            top: -22mm;
            left: -13mm;
            right: -13mm;
            height: 18mm;
            background-color: #6C4CF1;
            z-index: 10;
        }

        .pdf-header-inner {
            position: fixed;
            top: -17.5mm;
            left: 0;
            right: 0;
            height: 12mm;
            z-index: 15;
        }

        .pdf-header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pdf-header-badge {
            display: inline-block;
            background-color: #3B2A8C;
            color: #FFFFFF;
            padding: 4px 13px 6.5px 13px;
            border-radius: 999px;
            font-size: 7.5pt;
            font-weight: 700;
            line-height: 1;
            letter-spacing: 0.4px;
            vertical-align: middle;
        }

        /* Fixed Running Footer (Every Page) */
        .pdf-running-footer {
            position: fixed;
            bottom: -10.5mm;
            left: 0;
            right: 0;
            height: 8mm;
            border-top: 1px solid #EFE7DA;
            padding-top: 3px;
            z-index: 15;
            font-size: 7.4pt;
            color: #4A4566;
        }

        .pdf-footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pdf-page-num::after {
            content: "Hal. " counter(page);
        }

        /* Cover Page */
        .cover-page {
            position: relative;
            page-break-after: always;
        }

        .cover-violet-backdrop {
            position: absolute;
            top: -5mm;
            left: -13mm;
            right: -13mm;
            height: 56mm;
            background-color: #6C4CF1;
            z-index: -5;
        }

        .cover-top-meta {
            text-align: center;
            padding-top: 1px;
            margin-bottom: 10px;
        }

        .cover-eyebrow {
            display: inline-block;
            background-color: #3B2A8C;
            color: #FFC93C;
            font-size: 7.8pt;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 0.8px;
            padding: 4px 14px 6.5px 14px;
            border-radius: 999px;
            margin-bottom: 6px;
            vertical-align: middle;
        }

        .cover-recipient-line {
            font-size: 11pt;
            font-weight: 700;
            color: #FFFFFF;
            margin: 0;
        }

        .cover-recipient-name {
            border-bottom: 1.5px solid #EDE8FE;
            padding: 0 6px 1px 6px;
        }

        .cover-main-card {
            background-color: #FFFFFF;
            border: 1px solid #EFE7DA;
            border-bottom: 3px solid #EADFCF;
            border-radius: 16px;
            padding: 15px 18px;
            margin-bottom: 11px;
        }

        .cover-main-table {
            width: 100%;
            border-collapse: collapse;
        }

        .cover-type-code {
            font-size: 40pt;
            font-weight: 800;
            color: #6C4CF1;
            line-height: 0.96;
            margin: 0 0 3px 0;
            letter-spacing: 0.5px;
        }

        .cover-type-nickname {
            font-size: 14.5pt;
            font-weight: 700;
            font-style: italic;
            color: #3B2A8C;
            margin: 0 0 6px 0;
        }

        .cover-family-pill {
            display: inline-block;
            background-color: #EDE8FE;
            color: #3B2A8C;
            font-size: 8pt;
            font-weight: 700;
            line-height: 1;
            padding: 3.5px 11px 6px 11px;
            border-radius: 999px;
            margin-bottom: 7px;
            vertical-align: middle;
        }

        .cover-summary {
            font-size: 9pt;
            color: #1F1B3A;
            line-height: 1.44;
            margin: 0 0 6px 0;
        }

        .cover-three-words {
            font-size: 8.6pt;
            color: #4A4566;
            margin: 0;
        }

        .cover-three-words strong {
            color: #6C4CF1;
            font-weight: 700;
        }

        .cover-illu-frame {
            background-color: transparent;
            border: 0;
            padding: 0;
            text-align: right;
        }

        .cover-section-heading {
            font-size: 11.5pt;
            font-weight: 700;
            color: #3B2A8C;
            margin: 0 0 6px 0;
        }

        /* 2x2 Dimension Preference Grid (Cover + Bagian 03) */
        .dim-grid-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px;
            margin: 0 -7px 6px -7px;
        }

        .dim-pref-card {
            width: 50%;
            background-color: #FFFFFF;
            border: 1px solid #EFE7DA;
            border-radius: 11px;
            padding: 8px 10px;
            vertical-align: top;
        }

        .dim-pref-card-soft {
            background-color: #FFF8EE;
        }

        .dim-pref-kicker {
            font-size: 7pt;
            font-weight: 800;
            color: #4A4566;
            letter-spacing: 0.4px;
            margin-bottom: 5px;
        }

        .dim-pills-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 4px 0;
            margin: 0 -4px 5px -4px;
        }

        .dim-pill-cell {
            width: 50%;
            border-radius: 999px;
            padding: 3.5px 6px 6.5px 6px;
            text-align: center;
            vertical-align: middle;
            font-size: 7.4pt;
            font-weight: 700;
            line-height: 1;
            background-color: #EDE8FE;
            color: #4A4566;
        }

        .dim-pill-cell.is-active {
            background-color: #6C4CF1;
            color: #FFFFFF;
        }

        .dim-pref-desc {
            font-size: 7.9pt;
            line-height: 1.38;
            color: #1F1B3A;
            margin: 0;
        }

        /* Cover Bottom Dark Violet Cards */
        .cover-bottom-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 9px 0;
            margin: 2px -9px 8px -9px;
        }

        .cover-dark-card {
            width: 50%;
            background-color: #3B2A8C;
            border-radius: 13px;
            padding: 11px 14px;
            vertical-align: top;
            color: #FFFFFF;
        }

        .dark-card-bar {
            width: 28px;
            height: 3px;
            border-radius: 999px;
            margin-bottom: 5px;
        }

        .dark-card-kicker {
            font-size: 7.6pt;
            font-weight: 800;
            letter-spacing: 0.5px;
            margin-bottom: 6px;
        }

        .owner-line {
            font-size: 8.4pt;
            color: #FFFFFF;
            margin-bottom: 3.5px;
            line-height: 1.35;
        }

        .owner-line strong {
            font-weight: 700;
            color: #FFFFFF;
        }

        .owner-line span {
            color: #EDE8FE;
        }

        .cover-strength-item {
            font-size: 8.4pt;
            color: #FFFFFF;
            margin-bottom: 3px;
            line-height: 1.35;
        }

        .cover-match-pill {
            display: inline-block;
            background-color: #FFC93C;
            color: #1F1B3A;
            font-size: 8pt;
            font-weight: 800;
            line-height: 1;
            padding: 3.5px 12px 6px 12px;
            border-radius: 999px;
            margin-right: 5px;
            vertical-align: middle;
        }

        .cover-disclaimer-pill {
            background-color: #EDE8FE;
            color: #4A4566;
            border-radius: 999px;
            padding: 5.5px 14px 7.5px 14px;
            text-align: center;
            font-size: 7.5pt;
            line-height: 1.15;
        }

        /* Bab & Bagian Flow */
        .bab-header-block {
            margin: 8px 0 8px 0;
            page-break-after: avoid;
        }

        .bab-page-break {
            page-break-before: always;
        }

        .bab-pill {
            display: inline-block;
            background-color: #FFC93C;
            color: #1F1B3A;
            font-size: 7.6pt;
            font-weight: 800;
            line-height: 1;
            padding: 3.5px 11px 6px 11px;
            border-radius: 999px;
            margin-bottom: 4px;
            vertical-align: middle;
        }

        h2.bab-title {
            font-size: 18pt;
            font-weight: 800;
            color: #3B2A8C;
            margin: 0 0 2px 0;
            line-height: 1.15;
        }

        .bab-subtitle {
            font-size: 8.8pt;
            color: #4A4566;
            margin: 0;
        }

        .section-card {
            background-color: #FFFFFF;
            border: 1px solid #EFE7DA;
            border-bottom: 2px solid #EADFCF;
            border-radius: 14px;
            padding: 13px 16px;
            margin-bottom: 10px;
        }

        .section-card-mint {
            border: 1.5px solid #2EC4B6;
        }

        .section-head {
            page-break-inside: avoid;
            page-break-after: avoid;
        }

        .section-card-keep {
            page-break-inside: avoid;
        }

        .section-badge {
            display: inline-block;
            background-color: #EDE8FE;
            color: #6C4CF1;
            font-size: 7pt;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 0.4px;
            padding: 3px 10px 5.5px 10px;
            border-radius: 999px;
            margin-bottom: 4px;
            page-break-after: avoid;
            vertical-align: middle;
        }

        h3.section-title {
            font-size: 13pt;
            font-weight: 800;
            color: #3B2A8C;
            margin: 0 0 7px 0;
            line-height: 1.25;
            page-break-after: avoid;
        }

        .prose p {
            margin: 0 0 7px 0;
            color: #1F1B3A;
        }

        .prose p:last-child {
            margin-bottom: 0;
        }

        .tk-box {
            border-radius: 10px;
            padding: 8px 11px;
            margin: 7px 0;
            color: #1F1B3A;
            font-size: 8.8pt;
            line-height: 1.45;
            page-break-inside: avoid;
        }

        .tk-box p {
            margin: 0;
        }

        .tk-box-mint { background-color: #D9F5F2; }
        .tk-box-yellow { background-color: #FFF1CC; }
        .tk-box-coral { background-color: #FFE6DE; }
        .tk-box-lavender { background-color: #EDE8FE; }
        .tk-box-pink { background-color: #FFE2EF; }

        .tk-pill {
            display: inline-block;
            border-radius: 999px;
            padding: 2.5px 9px 5px 9px;
            font-size: 6.9pt;
            font-weight: 800;
            line-height: 1;
            letter-spacing: 0.4px;
            margin-right: 4px;
            vertical-align: middle;
        }

        .tk-pill-yellow { background-color: #FFC93C; color: #1F1B3A; }
        .tk-pill-mint { background-color: #2EC4B6; color: #1F1B3A; }
        .tk-pill-coral { background-color: #FF7A59; color: #1F1B3A; }
        .tk-pill-lavender { background-color: #EDE8FE; color: #3B2A8C; }

        .tk-subkicker {
            font-size: 7.7pt;
            font-weight: 700;
            color: #4A4566;
            letter-spacing: 0.4px;
            margin: 8px 0 4px 0;
            page-break-after: avoid;
        }

        ul.tk-checklist, ul.tk-dotlist, ul.tk-arrow-list {
            margin: 5px 0 8px 0;
            padding-left: 16px;
        }

        ul.tk-checklist li, ul.tk-dotlist li, ul.tk-arrow-list li {
            margin-bottom: 4px;
            color: #1F1B3A;
        }

        ul.tk-checklist {
            list-style-type: none;
            padding-left: 0;
        }

        ul.tk-checklist li {
            padding-left: 15px;
            position: relative;
        }

        ul.tk-checklist li::before {
            content: "\2713";
            font-family: DejaVu Sans, sans-serif;
            position: absolute;
            left: 0;
            color: #0B5A53;
            font-weight: 700;
        }

        ul.tk-arrow-list {
            list-style-type: none;
            padding-left: 0;
        }

        ul.tk-arrow-list li {
            padding-left: 15px;
            position: relative;
        }

        ul.tk-arrow-list li::before {
            content: "\2192";
            font-family: DejaVu Sans, sans-serif;
            position: absolute;
            left: 0;
            color: #6C4CF1;
            font-weight: 700;
        }

        .tk-blindspot-item {
            margin-bottom: 7px;
            page-break-inside: avoid;
        }

        .tk-blindspot-title {
            margin-bottom: 2px;
        }

        .tk-bullet-dot {
            display: inline-block;
            width: 5px;
            height: 5px;
            border-radius: 999px;
            background-color: #6C4CF1;
            margin-right: 6px;
            vertical-align: middle;
        }

        .tk-pagar-row {
            padding-left: 11px;
            font-size: 8.8pt;
        }

        .tk-steps {
            margin: 6px 0;
        }

        .tk-step-item {
            position: relative;
            padding-left: 26px;
            min-height: 20px;
            margin-bottom: 7px;
            page-break-inside: avoid;
        }

        .tk-step-num {
            position: absolute;
            left: 0;
            top: 2px;
            width: 18px;
            height: 16px;
            padding-top: 0;
            padding-bottom: 2px;
            line-height: 15px;
            text-align: center;
            border-radius: 999px;
            background-color: #6C4CF1;
            color: #FFFFFF;
            font-size: 7.5pt;
            font-weight: 800;
        }

        .tk-step-body {
            display: block;
        }

        .tk-compat-card {
            background-color: #FFF8EE;
            border-radius: 10px;
            padding: 7px 10px;
            margin-bottom: 6px;
            page-break-inside: avoid;
        }

        .tk-compat-head {
            color: #3B2A8C;
            font-size: 8.8pt;
            margin-bottom: 2px;
        }

        .tk-compat-card p {
            margin: 0;
            font-size: 8.3pt;
            line-height: 1.4;
        }

        .tk-share-card {
            border: 1.5px dashed #6C4CF1;
            border-radius: 12px;
            padding: 10px 14px;
            background-color: #FFFFFF;
            margin-top: 6px;
            page-break-inside: avoid;
        }

        .tk-share-card-title {
            font-size: 9.5pt;
            font-weight: 800;
            color: #6C4CF1;
            margin-bottom: 5px;
        }

        .tk-plan-grid-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px;
            margin: 0 -7px;
        }

        .tk-grid-card-cell {
            width: 50%;
            vertical-align: top;
            background-color: #EDE8FE;
            border-radius: 10px;
            padding: 9px 11px;
            font-size: 8.5pt;
            line-height: 1.4;
        }

        .tk-grid-card-cell strong {
            color: #3B2A8C;
        }

        .tk-write-lines {
            margin: 4px 0 8px 0;
        }

        .tk-write-line {
            border-bottom: 1px solid #DDD3F7;
            height: 16px;
        }

        .tk-reflection-item {
            margin-bottom: 8px;
            page-break-inside: avoid;
        }

        .tk-reflection-q {
            font-weight: 700;
            margin-bottom: 2px;
        }

        .tk-closing-banner {
            background-color: #3B2A8C;
            color: #FFFFFF;
            border-radius: 12px;
            padding: 14px 16px;
            text-align: center;
            margin-top: 10px;
            page-break-inside: avoid;
        }

        .tk-closing-banner h3 {
            color: #FFC93C;
            font-size: 13pt;
            font-weight: 800;
            margin: 0 0 4px 0;
        }

        .tk-closing-banner p {
            color: #FFFFFF;
            font-size: 8.6pt;
            margin: 0;
        }

        .tk-note, .tk-muted {
            font-size: 8.5pt;
            color: #4A4566;
            margin-top: 5px;
        }

        .context-note-work {
            background-color: #FFF1CC;
            border-radius: 9px;
            padding: 7px 10px;
            margin-top: 6px;
            font-size: 8.3pt;
            page-break-inside: avoid;
        }

        .context-note-family {
            background-color: #D9F5F2;
            border-radius: 9px;
            padding: 7px 10px;
            margin-top: 6px;
            font-size: 8.3pt;
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    @php
        $preferredName = $snapshot['preferred_name'] ?? $session?->preferred_name ?? $result->user?->name ?? 'Peserta';
        $sections = $snapshot['sections'] ?? [];
        $testDate = ($session?->completed_at ?? $result->created_at)?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y');
        $matchPillBgs = ['#FFC93C', '#FFC93C'];
    @endphp

    <!-- Persistent Cream Canvas & Header/Footer -->
    <div class="pdf-cream-canvas"></div>
    <div class="pdf-header-band"></div>
    <div class="pdf-header-inner">
        <table class="pdf-header-table">
            <tr>
                <td style="text-align: left; vertical-align: middle;">
                    @if(!empty($headerLogoLockupDataUri))
                        <img src="{{ $headerLogoLockupDataUri }}" alt="Logo P2JAPSI dan {{ $siteName }}" style="height: 36px; width: auto; vertical-align: middle;">
                    @else
                        <strong style="color: #FFFFFF; font-size: 13pt;">P2JAPSI &times; {{ $siteName }}</strong>
                    @endif
                </td>
                <td style="text-align: right; vertical-align: middle;">
                    <span class="pdf-header-badge">LAPORAN TIPEKAMU &middot; {{ $result->result_type_code }}</span>
                </td>
            </tr>
        </table>
    </div>

    <div class="pdf-running-footer">
        <table class="pdf-footer-table">
            <tr>
                <td style="width: 48%; text-align: left;">
                    <strong style="color: #6C4CF1;">{{ $siteName }}</strong>
                    <span> &times; P2JAPSI &middot; Laporan Kepribadian {{ $result->result_type_code }}</span>
                </td>
                <td style="width: 24%; text-align: center;">
                    <span class="pdf-page-num"></span>
                </td>
                <td style="width: 28%; text-align: right;">
                    <span style="color: #6C4CF1; font-weight: 700;">p2japsi.id</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- PAGE 1: COVER PAGE -->
    <div class="cover-page">
        <div class="cover-violet-backdrop"></div>

        <div class="cover-top-meta">
            <div class="cover-eyebrow">LAPORAN KEPRIBADIAN 16 TIPE</div>
            <p class="cover-recipient-line">
                Disusun untuk: <span class="cover-recipient-name">{{ $preferredName }}</span>
            </p>
        </div>

        <div class="cover-main-card">
            <table class="cover-main-table">
                <tr>
                    <td style="width: {{ $illustrationDataUri ? '61%' : '100%' }}; vertical-align: middle; padding-right: 14px;">
                        <div class="cover-type-code">{{ $result->result_type_code }}</div>
                        <div class="cover-type-nickname">{{ $type?->nickname ?? $snapshot['type']['nickname'] ?? '' }}</div>
                        <div class="cover-family-pill">Keluarga {{ $type?->family_name ?? $snapshot['type']['family_name'] ?? '' }}</div>
                        <p class="cover-summary">{{ $type?->short_summary ?? $snapshot['type']['short_summary'] ?? '' }}</p>
                        @if($threeWords !== '')
                            <p class="cover-three-words">Dalam tiga kata: <strong>{{ $threeWords }}</strong></p>
                        @endif
                    </td>
                    @if($illustrationDataUri)
                        <td style="width: 39%; text-align: right; vertical-align: middle;">
                            <div class="cover-illu-frame">
                                <img src="{{ $illustrationDataUri }}" alt="{{ $result->result_type_code }}" style="width: 170px; height: auto;">
                            </div>
                        </td>
                    @endif
                </tr>
            </table>
        </div>

        <div class="cover-section-heading">Empat preferensimu</div>
        <table class="dim-grid-table">
            @foreach(array_chunk($dimensionCards, 2) as $pair)
                <tr>
                    @foreach($pair as $card)
                        <td class="dim-pref-card">
                            <div class="dim-pref-kicker">{{ $card['kicker'] }}</div>
                            <table class="dim-pills-table">
                                <tr>
                                    <td class="dim-pill-cell {{ !empty($card['is_left_dominant']) ? 'is-active' : '' }}">
                                        {{ $card['left_label'] }} ({{ $card['left_letter'] }}) {{ $card['left_percentage'] }}%
                                    </td>
                                    <td class="dim-pill-cell {{ empty($card['is_left_dominant']) ? 'is-active' : '' }}">
                                        {{ $card['right_label'] }} ({{ $card['right_letter'] }}) {{ $card['right_percentage'] }}%
                                    </td>
                                </tr>
                            </table>
                            <p class="dim-pref-desc"><strong>{{ $card['dominant_letter'] }}:</strong> {{ $card['description'] }}</p>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </table>

        <!-- Bottom Dual Dark Violet Cards: PEMILIK LAPORAN & KEKUATAN UTAMA -->
        <table class="cover-bottom-table">
            <tr>
                <td class="cover-dark-card">
                    <div class="dark-card-bar" style="background-color: #FFC93C;"></div>
                    <div class="dark-card-kicker" style="color: #FFC93C;">PEMILIK LAPORAN</div>
                    <div class="owner-line"><strong>Nama:</strong> <span>{{ $preferredName }}</span></div>
                    <div class="owner-line"><strong>Tanggal tes:</strong> <span>{{ $testDate }}</span></div>
                    <div class="owner-line"><strong>Tipe hasil tes:</strong> <span>{{ $result->result_type_code }} &middot; {{ $type?->nickname }}</span></div>
                    @if($cognitiveStack !== '')
                        <div class="owner-line" style="margin-bottom: 0;"><strong>Urutan alat pikir:</strong> <span>{{ $cognitiveStack }}</span></div>
                    @endif
                </td>
                <td class="cover-dark-card">
                    <div class="dark-card-bar" style="background-color: #2EC4B6;"></div>
                    <div class="dark-card-kicker" style="color: #FFC93C;">KEKUATAN UTAMA</div>
                    @foreach($topStrengths as $stTitle)
                        <div class="cover-strength-item">&bull; {{ $stTitle }}</div>
                    @endforeach
                    @if(!empty($topMatches))
                        <div style="border-top: 1px solid #593BD9; margin: 6px 0 5px 0;"></div>
                        <div style="font-size: 7.2pt; font-weight: 800; color: #2EC4B6; letter-spacing: 0.5px; margin-bottom: 5px;">SERING TERASA NYAMBUNG DENGAN</div>
                        <div>
                            @foreach(array_slice($topMatches, 0, 2) as $mIdx => $matchCode)
                                <span class="cover-match-pill" style="background-color: {{ $matchPillBgs[$mIdx % 2] }};">{{ $matchCode }}</span>
                            @endforeach
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="cover-disclaimer-pill">
            {{ $disclaimer }}
        </div>
    </div>

    <!-- BODY: 5 BAB & 30 BAGIAN -->
    @php $lastBab = null; @endphp
    @foreach($sections as $sec)
        @php
            $secNum = (int) ($sec['section_number'] ?? 0);
            $babNum = (int) ($sec['bab_number'] ?? 0);
            $showBabHeader = $babNum > 0 && $babNum !== $lastBab;
            $lastBab = $babNum;
        @endphp

        @if($showBabHeader)
            <div class="bab-header-block {{ $babNum > 1 ? 'bab-page-break' : '' }}">
                <div class="bab-pill">BAB {{ $babNum }}</div>
                <h2 class="bab-title">{{ $sec['bab_title'] ?? '' }}</h2>
                @if(!empty($sec['bab_subtitle']))
                    <p class="bab-subtitle">{{ $sec['bab_subtitle'] }}</p>
                @endif
            </div>
        @endif

        <div class="section-card {{ $secNum === 29 ? 'section-card-mint' : '' }} {{ $secNum !== 21 ? 'section-card-keep' : '' }}">
            <div class="section-head">
                <div class="section-badge">BAGIAN {{ str_pad((string) $secNum, 2, '0', STR_PAD_LEFT) }}</div>
                <h3 class="section-title">{{ $sec['section_title'] }}</h3>
            </div>

            @if($secNum === 3)
                <table class="dim-grid-table">
                    @foreach(array_chunk($dimensionCards, 2) as $pair)
                        <tr>
                            @foreach($pair as $card)
                                <td class="dim-pref-card dim-pref-card-soft">
                                    <div class="dim-pref-kicker">{{ $card['kicker'] }}</div>
                                    <table class="dim-pills-table">
                                        <tr>
                                            <td class="dim-pill-cell {{ !empty($card['is_left_dominant']) ? 'is-active' : '' }}">
                                                {{ $card['left_label'] }} ({{ $card['left_letter'] }}) {{ $card['left_percentage'] }}%
                                            </td>
                                            <td class="dim-pill-cell {{ empty($card['is_left_dominant']) ? 'is-active' : '' }}">
                                                {{ $card['right_label'] }} ({{ $card['right_letter'] }}) {{ $card['right_percentage'] }}%
                                            </td>
                                        </tr>
                                    </table>
                                    <p class="dim-pref-desc"><strong>{{ $card['dominant_letter'] }}:</strong> {{ $card['description'] }}</p>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </table>
                @php
                    $noteHtml = preg_replace('/<div class="tk-dim-grid">.*?<\/div><\/div>/s', '', (string) $sec['content_html']);
                    // Fallback strip if nested divs remained
                    if (str_contains($noteHtml, 'tk-dim-grid')) {
                        preg_match('/<p class="tk-note">.*?<\/p>/s', (string) $sec['content_html'], $m);
                        $noteHtml = $m[0] ?? '';
                    }
                @endphp
                <div class="prose">{!! $noteHtml !!}</div>
            @elseif($secNum === 28)
                @php
                    preg_match_all('/<div class="tk-grid-card">(.*?)<\/div>/s', (string) $sec['content_html'], $planMatches);
                    $planCards = $planMatches[1] ?? [];
                @endphp
                @if(count($planCards) > 0)
                    <table class="tk-plan-grid-table">
                        @foreach(array_chunk($planCards, 2) as $planRow)
                            <tr>
                                @foreach($planRow as $planHtml)
                                    <td class="tk-grid-card-cell">{!! $planHtml !!}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </table>
                @else
                    <div class="prose">{!! $sec['content_html'] !!}</div>
                @endif
            @else
                <div class="prose">
                    {!! $sec['content_html'] !!}
                </div>
            @endif

            @if(!empty($sec['work_context_note']))
                <div class="context-note-work">
                    <strong>Konteks Pekerjaan / Studi:</strong> {{ $sec['work_context_note'] }}
                </div>
            @endif

            @if(!empty($sec['family_context_note']))
                <div class="context-note-family">
                    <strong>Konteks Keluarga:</strong> {{ $sec['family_context_note'] }}
                </div>
            @endif
        </div>
    @endforeach
</body>
</html>
