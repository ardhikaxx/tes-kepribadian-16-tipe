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
        .brand-name-font {
            font-family: 'Darling Coffee', DejaVu Sans, sans-serif;
            font-weight: normal;
        }
        @page {
            margin: 22mm 18mm 22mm 18mm;
        }
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1F1B3A;
            font-size: 10.5pt;
            line-height: 1.55;
            margin: 0;
            padding: 0;
        }
        .cover-page {
            background-color: #FFF8EE;
            border: 1px solid #EAE4F5;
            border-radius: 12px;
            padding: 36px 32px;
            text-align: center;
        }
        .brand-tag {
            display: inline-block;
            background-color: #EDE8FE;
            color: #3B2A8C;
            padding: 5px 14px;
            border-radius: 999px;
            font-size: 9pt;
            font-weight: bold;
            margin-bottom: 18px;
        }
        .type-code {
            font-size: 38pt;
            font-weight: bold;
            color: #6C4CF1;
            letter-spacing: 3px;
            margin: 10px 0 4px 0;
        }
        .nickname {
            font-size: 18pt;
            font-weight: bold;
            margin: 0 0 8px 0;
        }
        .subtitle {
            font-size: 10.5pt;
            color: #4A4566;
            margin: 0 auto 18px auto;
            width: 88%;
        }
        .meta-box {
            background-color: #FFFFFF;
            border: 1px solid #EAE4F5;
            border-radius: 10px;
            padding: 14px 18px;
            margin-top: 20px;
            text-align: left;
            font-size: 9.5pt;
        }
        .chapter-page {
            page-break-before: always;
        }
        .chapter-num {
            color: #6C4CF1;
            font-size: 9pt;
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        h2.chapter-title {
            font-size: 16pt;
            color: #1F1B3A;
            border-bottom: 1px solid #EAE4F5;
            padding-bottom: 8px;
            margin: 0 0 14px 0;
        }
        .prose p {
            margin: 0 0 10px 0;
        }
        .prose ul, .prose ol {
            margin: 0 0 12px 0;
            padding-left: 20px;
        }
        .prose li {
            margin-bottom: 5px;
        }
        .prose blockquote {
            background-color: #EDE8FE;
            border-left: 3px solid #6C4CF1;
            padding: 10px 14px;
            margin: 12px 0;
        }
        .context-box {
            background-color: #FFF8EE;
            border: 1px solid #EAE4F5;
            border-radius: 8px;
            padding: 10px 14px;
            margin-top: 12px;
            font-size: 9.5pt;
        }
        .bar-row {
            margin-bottom: 10px;
        }
        .bar-labels {
            font-size: 9pt;
            margin-bottom: 3px;
        }
        .bar-track {
            width: 100%;
            height: 9px;
            background-color: #D9F5F2;
            border-radius: 6px;
        }
        .bar-fill {
            height: 9px;
            background-color: #2EC4B6;
            border-radius: 6px;
        }
        table.matrix {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 8.5pt;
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
            font-weight: bold;
        }
        .footer-note {
            margin-top: 18px;
            font-size: 8.5pt;
            color: #4A4566;
            border-top: 1px solid #EAE4F5;
            padding-top: 8px;
        }
    </style>
</head>
<body>
    @php
        $preferredName = $snapshot['preferred_name'] ?? $session->preferred_name ?? $result->user?->name ?? 'Peserta';
        $sections = $snapshot['sections'] ?? [];
        $matrix = $snapshot['compatibility_matrix'] ?? [];
    @endphp

    <!-- Cover Page -->
    <div class="cover-page">
        <div class="brand-tag"><span class="brand-name-font" style="font-size: 11pt;">{{ $siteName }}</span> · Laporan Kepribadian Lengkap 22 Bagian (Gratis)</div>

        @if($illustrationDataUri)
            <div style="margin: 10px 0;">
                <img src="{{ $illustrationDataUri }}" alt="{{ $type->type_code }}" style="width: 230px; height: auto;">
            </div>
        @endif

        <div class="type-code">{{ $result->result_type_code }}</div>
        <div class="nickname">{{ $type->nickname }}</div>
        <div style="font-size: 10pt; color: #3B2A8C; font-weight: bold; margin-bottom: 10px;">Keluarga {{ $type->family_name }}</div>
        <p class="subtitle">{{ $type->short_summary }}</p>

        <div class="meta-box">
            <div><strong>Disusun untuk:</strong> {{ $preferredName }}</div>
            <div><strong>Tanggal Selesai Tes:</strong> {{ ($session->completed_at ?? $result->created_at)?->translatedFormat('d F Y') }}</div>
            <div><strong>Konteks Kerja / Studi:</strong> {{ $snapshot['work_situation'] ?? 'Umum' }}</div>
            <div><strong>Konteks Keluarga:</strong> {{ $snapshot['family_context'] ?? 'Umum' }}</div>
        </div>

        <div style="margin-top: 20px; text-align: left;">
            <div style="font-weight: bold; font-size: 10pt; margin-bottom: 8px; color: #3B2A8C;">Ringkasan Empat Dimensi</div>
            @foreach($axes as $axis)
                <div class="bar-row">
                    <div class="bar-labels">
                        <strong>{{ $axis['dominant_label'] ?? '' }} ({{ $axis['dominant_letter'] ?? '' }}): {{ $axis['dominant_percentage'] ?? 50 }}%</strong>
                        vs {{ $axis['other_label'] ?? '' }} ({{ $axis['other_letter'] ?? '' }}): {{ $axis['other_percentage'] ?? 50 }}%
                        @if(!empty($axis['is_flexible'])) — <em>Zona Fleksibel</em> @endif
                    </div>
                    <div class="bar-track">
                        <div class="bar-fill" style="width: {{ (int) ($axis['dominant_percentage'] ?? 50) }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="footer-note">{{ $disclaimer }}</div>
    </div>

    <!-- 22 Chapters (1 chapter per section page for clean 22+ page structure) -->
    @foreach($sections as $sec)
        <div class="chapter-page">
            <div class="chapter-num">BAGIAN {{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }} DARI 22 · {{ $result->result_type_code }}</div>
            <h2 class="chapter-title">{{ $sec['section_title'] }}</h2>

            @if($sec['section_number'] === 3)
                <div style="margin-bottom: 14px;">
                    @foreach($axes as $axis)
                        <div class="bar-row">
                            <div class="bar-labels">
                                <strong>{{ $axis['left_label'] ?? '' }} ({{ $axis['left_letter'] ?? '' }}) {{ $axis['left_percentage'] ?? 50 }}%</strong>
                                —
                                <strong>{{ $axis['right_percentage'] ?? 50 }}% {{ $axis['right_label'] ?? '' }} ({{ $axis['right_letter'] ?? '' }})</strong>
                                @if(!empty($axis['is_flexible'])) (Zona Fleksibel) @endif
                            </div>
                            <div class="bar-track">
                                <div class="bar-fill" style="width: {{ (int) ($axis['dominant_percentage'] ?? 50) }}%;"></div>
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
                            <th style="width: 16%;">Tipe</th>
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

            @if(!empty($sec['work_context_note']))
                <div class="context-box">
                    <strong>Konteks Pekerjaan / Studi:</strong> {{ $sec['work_context_note'] }}
                </div>
            @endif

            @if(!empty($sec['family_context_note']))
                <div class="context-box">
                    <strong>Konteks Keluarga:</strong> {{ $sec['family_context_note'] }}
                </div>
            @endif

            <div class="footer-note">
                <span class="brand-name-font" style="font-size: 9.5pt;">{{ $siteName }}</span> · Arsip Pribadi {{ $preferredName }} ({{ $result->result_type_code }}) · Bagian {{ $sec['section_number'] }}
            </div>
        </div>
    @endforeach
</body>
</html>
