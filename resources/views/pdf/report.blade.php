<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kepribadian {{ $result->result_type_code }}</title>
    <style>
        @font-face {
            font-family: 'Darling Coffee';
            src: url('file://{{ str_replace('\\', '/', public_path('fonts/darling-coffee.ttf')) }}') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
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
            margin: 26mm 13mm 15mm 13mm;
        }

        body {
            font-family: 'Plus Jakarta Sans', DejaVu Sans, sans-serif;
            color: #1F1B3A;
            font-size: 9.8pt;
            line-height: 1.52;
            margin: 0;
            padding: 0;
        }

        .brand-name-font {
            font-family: 'Darling Coffee', DejaVu Sans, sans-serif;
            font-weight: normal;
            letter-spacing: -0.5px;
        }

        /* Full-Bleed Violet Background Layer (Repeats on every PDF page) */
        .pdf-bg-canvas {
            position: fixed;
            top: -26mm;
            left: -13mm;
            right: -13mm;
            bottom: -15mm;
            background-color: #6C4CF1;
            z-index: -10;
        }

        /* Subtle Story & Feed Flat Geometric Accents (Clear of text & badges) */
        .pdf-deco-dot-1 {
            position: fixed;
            top: -19mm;
            left: 58%;
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background-color: #FFC93C;
            z-index: -9;
        }
        .pdf-deco-dot-2 {
            position: fixed;
            top: -13mm;
            left: 62%;
            width: 12px;
            height: 12px;
            border-radius: 999px;
            border: 2px solid #2EC4B6;
            z-index: -9;
        }
        .pdf-deco-dot-3 {
            position: fixed;
            bottom: -10mm;
            left: 52%;
            width: 7px;
            height: 7px;
            border-radius: 999px;
            background-color: #FF6FAE;
            z-index: -9;
        }

        /* Fixed Running Header: P2JAPSI + TipeKamu at Top-Left */
        .pdf-running-header {
            position: fixed;
            top: -20mm;
            left: 0;
            right: 0;
            height: 16mm;
            z-index: 5;
        }

        .pdf-header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .pdf-header-left {
            text-align: left;
            vertical-align: middle;
        }

        .pdf-header-right {
            text-align: right;
            vertical-align: middle;
        }

        .pdf-header-badge {
            display: inline-block;
            background-color: #3B2A8C;
            color: #FFFFFF;
            padding: 4px 12px;
            border-radius: 999px;
            font-size: 7.8pt;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        /* Fixed Running Footer */
        .pdf-running-footer {
            position: fixed;
            bottom: -10.5mm;
            left: 0;
            right: 0;
            height: 8mm;
            z-index: 5;
            font-size: 7.8pt;
            color: #EDE8FE;
        }

        .pdf-footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Cover Page Layout (Mirrors Story & Feed Card) */
        .cover-hero-header {
            text-align: center;
            margin-bottom: 10px;
        }

        .cover-eyebrow {
            display: inline-block;
            background-color: #3B2A8C;
            color: #FFC93C;
            font-size: 7.8pt;
            font-weight: 800;
            letter-spacing: 0.9px;
            padding: 4px 13px;
            border-radius: 999px;
            margin-bottom: 5px;
        }

        .cover-user-name {
            font-size: 20pt;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.15;
        }

        .lilac-type-card {
            background-color: #F3EFFE;
            border-radius: 18px;
            padding: 16px 20px;
            margin-bottom: 12px;
        }

        .type-card-table {
            width: 100%;
            border-collapse: collapse;
        }

        .type-code {
            font-size: 34pt;
            font-weight: 800;
            color: #6C4CF1;
            line-height: 1;
            margin: 0 0 3px 0;
            letter-spacing: 1px;
        }

        .type-nickname {
            font-size: 13.5pt;
            font-weight: 700;
            font-style: italic;
            color: #6C4CF1;
            margin: 0 0 6px 0;
        }

        .type-family-pill {
            display: inline-block;
            background-color: #EDE8FE;
            color: #3B2A8C;
            font-size: 8pt;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 999px;
            margin-bottom: 7px;
        }

        .type-summary {
            font-size: 9pt;
            color: #4A4566;
            line-height: 1.45;
            margin: 0;
        }

        .dim-section-title {
            font-size: 13pt;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0 0 8px 0;
        }

        /* Story & Feed Dimension Progress Bars */
        .dim-row {
            margin-bottom: 8px;
            page-break-inside: avoid;
        }

        .dim-label-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 3px;
            font-size: 8.5pt;
        }

        .dim-track {
            width: 100%;
            background-color: #F3EFFE;
            border-radius: 999px;
            padding: 3px;
        }

        .dim-track-inner {
            width: 100%;
            border-collapse: collapse;
        }

        .dim-track-inner td {
            padding: 0;
        }

        .dim-fill-pill {
            border-radius: 999px;
            padding: 2px 9px;
            font-size: 7.8pt;
            font-weight: 800;
            color: #1F1B3A;
            line-height: 1.1;
        }

        /* Bottom Highlight Cards (Matches Story & Feed #593BD9 dual cards) */
        .cover-cards-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 10px 0;
            margin: 8px -10px 10px -10px;
        }

        .story-highlight-card {
            background-color: #593BD9;
            border-radius: 16px;
            padding: 12px 14px;
            vertical-align: top;
            width: 50%;
            color: #FFFFFF;
        }

        .story-card-accent-bar {
            width: 48px;
            height: 4px;
            border-radius: 3px;
            margin-bottom: 6px;
        }

        .story-card-kicker {
            font-size: 7.8pt;
            font-weight: 800;
            letter-spacing: 0.7px;
            margin-bottom: 7px;
        }

        .meta-line {
            font-size: 8.4pt;
            color: #EDE8FE;
            margin-bottom: 4px;
            line-height: 1.35;
        }

        .meta-line strong {
            color: #FFFFFF;
        }

        .strength-item {
            font-size: 8.4pt;
            color: #FFFFFF;
            font-weight: 600;
            margin-bottom: 4px;
            line-height: 1.32;
        }

        .match-pill {
            display: inline-block;
            border-radius: 8px;
            padding: 3px 10px;
            font-size: 8.5pt;
            font-weight: 800;
            color: #1F1B3A;
            margin-right: 5px;
        }

        .cover-cta-pill {
            background-color: #3B2A8C;
            border-radius: 999px;
            padding: 7px 14px;
            text-align: center;
            color: #EDE8FE;
            font-size: 7.8pt;
            line-height: 1.35;
        }

        /* Chapter Pages (22 Sections) */
        .chapter-page {
            page-break-before: always;
        }

        .chapter-header {
            margin-bottom: 10px;
        }

        .chapter-num-pill {
            display: inline-block;
            background-color: #3B2A8C;
            color: #FFC93C;
            font-size: 7.8pt;
            font-weight: 800;
            letter-spacing: 0.7px;
            padding: 3px 11px;
            border-radius: 999px;
            margin-bottom: 5px;
        }

        h2.chapter-title {
            font-size: 15.5pt;
            font-weight: 800;
            color: #FFFFFF;
            margin: 0;
            line-height: 1.25;
        }

        .chapter-card {
            background-color: #FFFFFF;
            border-radius: 16px;
            padding: 16px 20px;
            color: #1F1B3A;
        }

        .chapter-dim-card {
            background-color: #593BD9;
            border-radius: 14px;
            padding: 12px 14px;
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .prose p {
            margin: 0 0 9px 0;
            color: #1F1B3A;
        }

        .prose h3, .prose h4 {
            color: #3B2A8C;
            font-weight: 800;
            margin: 12px 0 6px 0;
            font-size: 11pt;
        }

        .prose ul, .prose ol {
            margin: 0 0 11px 0;
            padding-left: 18px;
        }

        .prose li {
            margin-bottom: 4px;
            color: #1F1B3A;
        }

        .prose blockquote {
            background-color: #EDE8FE;
            border-left: 4px solid #6C4CF1;
            border-radius: 0 10px 10px 0;
            padding: 9px 13px;
            margin: 10px 0;
            color: #1F1B3A;
        }

        .context-card-work {
            background-color: #FFF1CC;
            color: #1F1B3A;
            border-radius: 14px;
            padding: 11px 15px;
            margin-top: 10px;
            font-size: 9pt;
            page-break-inside: avoid;
        }

        .context-card-family {
            background-color: #D9F5F2;
            color: #1F1B3A;
            border-radius: 14px;
            padding: 11px 15px;
            margin-top: 10px;
            font-size: 9pt;
            page-break-inside: avoid;
        }

        table.matrix {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 8.2pt;
        }

        table.matrix tr {
            page-break-inside: avoid;
        }

        table.matrix th, table.matrix td {
            border: 1px solid #EAE4F5;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }

        table.matrix th {
            background-color: #EDE8FE;
            color: #3B2A8C;
            font-weight: 800;
        }

        table.matrix tbody tr:nth-child(even) td {
            background-color: #FBF9FF;
        }
    </style>
</head>
<body>
    @php
        $preferredName = $snapshot['preferred_name'] ?? $session->preferred_name ?? $result->user?->name ?? 'Peserta';
        $sections = $snapshot['sections'] ?? [];
        $matrix = $snapshot['compatibility_matrix'] ?? [];
        $barFillColors = ['#FF7A59', '#FFC93C', '#2EC4B6', '#FF6FAE'];
        $orderedAxes = [];
        foreach (['EI', 'SN', 'TF', 'JP'] as $idx => $codeKey) {
            if (isset($axes[$codeKey]) && is_array($axes[$codeKey])) {
                $orderedAxes[] = array_merge($axes[$codeKey], ['_color' => $barFillColors[$idx] ?? '#2EC4B6']);
            }
        }
        if ($orderedAxes === [] && is_array($axes)) {
            foreach (array_values($axes) as $idx => $ax) {
                if (is_array($ax)) {
                    $orderedAxes[] = array_merge($ax, ['_color' => $barFillColors[$idx % 4]]);
                }
            }
        }

        $rawStrengths = $type?->strengths_json ?? $snapshot['type']['strengths'] ?? [];
        $topStrengths = [];
        foreach ((array) $rawStrengths as $st) {
            if (is_array($st) && ! empty($st['title'])) {
                $topStrengths[] = trim((string) $st['title']);
            } elseif (is_string($st) && trim($st) !== '') {
                $topStrengths[] = trim($st);
            }
            if (count($topStrengths) >= 3) {
                break;
            }
        }
        $matchPillBgs = ['#FFF1CC', '#D9F5F2', '#FFE6DE'];
    @endphp

    <!-- Persistent Full-Bleed Violet Background & Geometric Accents -->
    <div class="pdf-bg-canvas"></div>
    <div class="pdf-deco-dot-1"></div>
    <div class="pdf-deco-dot-2"></div>
    <div class="pdf-deco-dot-3"></div>

    <!-- Fixed Top-Left P2JAPSI + TipeKamu Logos Header (Every Page) -->
    <div class="pdf-running-header">
        <table class="pdf-header-table">
            <tr>
                <td class="pdf-header-left">
                    @if(!empty($headerLogoLockupDataUri))
                        <img src="{{ $headerLogoLockupDataUri }}" alt="Logo P2JAPSI dan {{ $siteName }}" style="height: 46px; width: auto; vertical-align: middle;">
                    @else
                        <strong style="color: #FFFFFF; font-size: 15pt;">P2JAPSI &times; {{ $siteName }}</strong>
                    @endif
                </td>
                <td class="pdf-header-right">
                    <span class="pdf-header-badge">LAPORAN 22 BAGIAN &middot; {{ $result->result_type_code }}</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Fixed Bottom Footer (Every Page) -->
    <div class="pdf-running-footer">
        <table class="pdf-footer-table">
            <tr>
                <td style="text-align: left;">
                    <strong style="color: #FFFFFF;">{{ $siteName }}</strong>
                    <span> &times; P2JAPSI &middot; Arsip Pribadi {{ $preferredName }} ({{ $result->result_type_code }})</span>
                </td>
                <td style="text-align: right;">
                    <span style="color: #FFC93C; font-weight: 700;">p2japsi.id</span>
                </td>
            </tr>
        </table>
    </div>

    <!-- Cover Page (Mirrors Story & Feed Card UI) -->
    <div>
        <div class="cover-hero-header">
            <div class="cover-eyebrow">LAPORAN KEPRIBADIAN LENGKAP 22 BAGIAN</div>
            <h1 class="cover-user-name">{{ $preferredName }}</h1>
        </div>

        <!-- Inner Lilac Type Card -->
        <div class="lilac-type-card">
            <table class="type-card-table">
                <tr>
                    <td style="width: {{ $illustrationDataUri ? '60%' : '100%' }}; vertical-align: middle; padding-right: 12px;">
                        <div class="type-code">{{ $result->result_type_code }}</div>
                        <div class="type-nickname">{{ $type->nickname }}</div>
                        <div class="type-family-pill">Keluarga {{ $type->family_name }}</div>
                        <p class="type-summary">{{ $type->short_summary }}</p>
                    </td>
                    @if($illustrationDataUri)
                        <td style="width: 40%; text-align: right; vertical-align: middle;">
                            <img src="{{ $illustrationDataUri }}" alt="{{ $type->type_code }}" style="width: 185px; height: auto; border-radius: 14px; border: 2px solid #EDE8FE;">
                        </td>
                    @endif
                </tr>
            </table>
        </div>

        <!-- Ringkasan Empat Dimensi (Exact Story & Feed Pill Progress Bars) -->
        <div class="dim-section-title">Ringkasan Empat Dimensi</div>
        @foreach($orderedAxes as $axis)
            @php
                $leftLabel = (string) ($axis['left_label'] ?? '');
                $rightLabel = (string) ($axis['right_label'] ?? '');
                $leftLetter = (string) ($axis['left_letter'] ?? '');
                $rightLetter = (string) ($axis['right_letter'] ?? '');
                $leftPct = (int) ($axis['left_percentage'] ?? 50);
                $rightPct = (int) ($axis['right_percentage'] ?? (100 - $leftPct));
                $domLetter = (string) ($axis['dominant_letter'] ?? ($leftPct >= $rightPct ? $leftLetter : $rightLetter));
                $domPct = max(20, min(100, (int) ($axis['dominant_percentage'] ?? ($domLetter === $leftLetter ? $leftPct : $rightPct))));
                $isLeftDom = $domLetter === $leftLetter;
                $barColor = $axis['_color'];
            @endphp
            <div class="dim-row">
                <table class="dim-label-table">
                    <tr>
                        <td style="text-align: left; color: {{ $isLeftDom ? '#FFFFFF' : '#E0D9FE' }}; font-weight: {{ $isLeftDom ? '700' : '400' }};">
                            {{ $leftLabel }} &bull; {{ $leftPct }}%
                            @if(!empty($axis['is_flexible']))
                                <span style="color: #FFC93C; font-size: 7.5pt; font-weight: 700;"> (Zona Fleksibel)</span>
                            @endif
                        </td>
                        <td style="text-align: right; color: {{ $isLeftDom ? '#E0D9FE' : '#FFFFFF' }}; font-weight: {{ $isLeftDom ? '400' : '700' }};">
                            {{ $rightPct }}% &bull; {{ $rightLabel }}
                        </td>
                    </tr>
                </table>
                <div class="dim-track">
                    <table class="dim-track-inner">
                        <tr>
                            @if($isLeftDom)
                                <td style="width: {{ $domPct }}%; text-align: right;">
                                    <div class="dim-fill-pill" style="background-color: {{ $barColor }};">
                                        {{ $domLetter }} {{ $domPct }}%
                                    </div>
                                </td>
                                <td style="width: {{ 100 - $domPct }}%;"></td>
                            @else
                                <td style="width: {{ 100 - $domPct }}%;"></td>
                                <td style="width: {{ $domPct }}%; text-align: left;">
                                    <div class="dim-fill-pill" style="background-color: {{ $barColor }};">
                                        {{ $domLetter }} {{ $domPct }}%
                                    </div>
                                </td>
                            @endif
                        </tr>
                    </table>
                </div>
            </div>
        @endforeach

        <!-- Dual Highlight Cards (Mirrors Story & Feed Bottom #593BD9 Cards) -->
        <table class="cover-cards-table">
            <tr>
                <td class="story-highlight-card">
                    <div class="story-card-accent-bar" style="background-color: #FFC93C;"></div>
                    <div class="story-card-kicker" style="color: #FFC93C;">DATA PESERTA &amp; KONTEKS</div>
                    <div class="meta-line"><strong>Disusun untuk:</strong> {{ $preferredName }}</div>
                    <div class="meta-line"><strong>Tanggal Tes:</strong> {{ ($session->completed_at ?? $result->created_at)?->translatedFormat('d F Y') }}</div>
                    <div class="meta-line"><strong>Kerja / Studi:</strong> {{ $snapshot['work_situation'] ?? 'Umum' }}</div>
                    <div class="meta-line" style="margin-bottom: 0;"><strong>Konteks Keluarga:</strong> {{ $snapshot['family_context'] ?? 'Umum' }}</div>
                </td>
                <td class="story-highlight-card">
                    <div class="story-card-accent-bar" style="background-color: #2EC4B6;"></div>
                    <div class="story-card-kicker" style="color: #2EC4B6;">KEKUATAN &amp; KECOCOKAN</div>
                    @if($topStrengths !== [])
                        @foreach($topStrengths as $stTitle)
                            <div class="strength-item">&bull; {{ $stTitle }}</div>
                        @endforeach
                    @endif
                    @if(!empty($topMatches))
                        <div style="border-top: 1px solid #8B70F6; margin: 7px 0 6px 0;"></div>
                        <div style="font-size: 7.4pt; font-weight: 800; color: #FF6FAE; letter-spacing: 0.6px; margin-bottom: 5px;">PALING COCOK DENGAN</div>
                        <div>
                            @foreach(array_slice($topMatches, 0, 3) as $mIdx => $matchCode)
                                <span class="match-pill" style="background-color: {{ $matchPillBgs[$mIdx % 3] }};">{{ $matchCode }}</span>
                            @endforeach
                        </div>
                    @endif
                </td>
            </tr>
        </table>

        <div class="cover-cta-pill">
            {{ $disclaimer }}
        </div>
    </div>

    <!-- 22 Chapters (Each in crisp card over the Story & Feed Violet background) -->
    @foreach($sections as $sec)
        <div class="chapter-page">
            <div class="chapter-header">
                <div class="chapter-num-pill">BAGIAN {{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }} DARI 22 &middot; {{ $result->result_type_code }}</div>
                <h2 class="chapter-title">{{ $sec['section_title'] }}</h2>
            </div>

            <div class="chapter-card">
                @if($sec['section_number'] === 3 && $orderedAxes !== [])
                    <div class="chapter-dim-card">
                        <div style="font-size: 9pt; font-weight: 800; color: #FFC93C; letter-spacing: 0.5px; margin-bottom: 8px;">SPEKTRUM EMPAT DIMENSI {{ $result->result_type_code }}</div>
                        @foreach($orderedAxes as $axis)
                            @php
                                $leftLabel = (string) ($axis['left_label'] ?? '');
                                $rightLabel = (string) ($axis['right_label'] ?? '');
                                $leftLetter = (string) ($axis['left_letter'] ?? '');
                                $rightLetter = (string) ($axis['right_letter'] ?? '');
                                $leftPct = (int) ($axis['left_percentage'] ?? 50);
                                $rightPct = (int) ($axis['right_percentage'] ?? (100 - $leftPct));
                                $domLetter = (string) ($axis['dominant_letter'] ?? ($leftPct >= $rightPct ? $leftLetter : $rightLetter));
                                $domPct = max(20, min(100, (int) ($axis['dominant_percentage'] ?? ($domLetter === $leftLetter ? $leftPct : $rightPct))));
                                $isLeftDom = $domLetter === $leftLetter;
                                $barColor = $axis['_color'];
                            @endphp
                            <div class="dim-row">
                                <table class="dim-label-table">
                                    <tr>
                                        <td style="text-align: left; color: {{ $isLeftDom ? '#FFFFFF' : '#E0D9FE' }}; font-weight: {{ $isLeftDom ? '700' : '400' }};">
                                            {{ $leftLabel }} ({{ $leftLetter }}) {{ $leftPct }}%
                                            @if(!empty($axis['is_flexible']))
                                                <span style="color: #FFC93C; font-size: 7.5pt; font-weight: 700;"> (Zona Fleksibel)</span>
                                            @endif
                                        </td>
                                        <td style="text-align: right; color: {{ $isLeftDom ? '#E0D9FE' : '#FFFFFF' }}; font-weight: {{ $isLeftDom ? '400' : '700' }};">
                                            {{ $rightPct }}% ({{ $rightLetter }}) {{ $rightLabel }}
                                        </td>
                                    </tr>
                                </table>
                                <div class="dim-track">
                                    <table class="dim-track-inner">
                                        <tr>
                                            @if($isLeftDom)
                                                <td style="width: {{ $domPct }}%; text-align: right;">
                                                    <div class="dim-fill-pill" style="background-color: {{ $barColor }};">
                                                        {{ $domLetter }} {{ $domPct }}%
                                                    </div>
                                                </td>
                                                <td style="width: {{ 100 - $domPct }}%;"></td>
                                            @else
                                                <td style="width: {{ 100 - $domPct }}%;"></td>
                                                <td style="width: {{ $domPct }}%; text-align: left;">
                                                    <div class="dim-fill-pill" style="background-color: {{ $barColor }};">
                                                        {{ $domLetter }} {{ $domPct }}%
                                                    </div>
                                                </td>
                                            @endif
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <div class="prose">
                    {!! $sec['content_html'] !!}
                </div>

                @if($sec['section_number'] === 11 && count($matrix) > 0)
                    <table class="matrix">
                        <thead>
                            <tr>
                                <th style="width: 18%;">Tipe</th>
                                <th style="width: 22%;">Kecocokan</th>
                                <th>Dinamika Hubungan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($matrix as $row)
                                <tr>
                                    <td><strong>{{ $row['partner_type_code'] }}</strong><br>{{ $row['partner_nickname'] }}</td>
                                    <td><strong>{{ $row['compatibility_level'] }}</strong></td>
                                    <td>{{ $row['compatibility_note'] }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @if(!empty($sec['work_context_note']))
                <div class="context-card-work">
                    <strong>Konteks Pekerjaan / Studi:</strong> {{ $sec['work_context_note'] }}
                </div>
            @endif

            @if(!empty($sec['family_context_note']))
                <div class="context-card-family">
                    <strong>Konteks Keluarga:</strong> {{ $sec['family_context_note'] }}
                </div>
            @endif
        </div>
    @endforeach
</body>
</html>
