@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'TipeKamu') . ' — Tes Kepribadian Online Gratis 16 Tipe | ' . ($siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian'))
@section('meta_description', $siteSettings['hero_subtitle'] ?? 'Tes kepribadian online gratis 16 tipe (MBTI Indonesia) berbasis psikologi preferensi empat dimensi. Jawab 60 pasang pernyataan dalam 8–12 menit dan unduh laporan PDF 30 bagian.')
@section('meta_keywords', 'tes kepribadian gratis, tes kepribadian online, tes 16 tipe kepribadian, tes mbti indonesia, tes mbti gratis, cek karakter diri, atlas 16 tipe, laporan kepribadian 30 bagian')
@section('canonical', route('home'))

@php
    $homeFaqs = [
        [
            'Apakah tes kepribadian ini bisa langsung diikuti secara gratis?',
            'Ya, kamu dapat mendaftar dalam 30 detik dan mengerjakan 60 pasang pernyataan tes kepribadian secara 100% gratis untuk melihat profil tipe, persentase empat dimensi, serta kartu hasilmu.',
        ],
        [
            'Apakah tes kepribadian TipeKamu sama dengan tes MBTI?',
            'TipeKamu menggunakan kerangka psikologi preferensi empat dimensi (E/I, S/N, T/F, J/P) yang menghasilkan 16 tipe kepribadian populer seperti INTJ, INFP, ENFP, atau ISTJ, disajikan dalam bahasa Indonesia yang hangat dengan indikator zona fleksibel.',
        ],
        [
            'Berapa lama waktu yang dibutuhkan untuk menyelesaikan tes?',
            'Rata-rata peserta membutuhkan waktu sekitar 8 hingga 12 menit untuk menjawab 60 pasang pernyataan reflektif dan mengisi konteks opsional.',
        ],
        [
            'Apa saja isi laporan 30 bagian dan dokumen PDF yang saya dapatkan?',
            'Laporan 30 bagian mengulas cara kerja pikiran (4 alat pikir), kekuatan inti, titik buta & pagar pengaman, dinamika karier dan gaya kerja, hubungan dan dinamika 16 tipe, hingga rencana aksi 30 hari dalam dokumen PDF pribadi.',
        ],
        [
            'Apakah hasil tes dipengaruhi oleh gender atau pekerjaan saya?',
            'Tidak. Kode tipe kepribadian 4 huruf dihitung murni dari jawaban Anda pada 60 pasang pernyataan menggunakan rumus proporsi empat kelompok (15 pasang per kelompok). Informasi konteks hanya memperkaya tampilan laporan.',
        ],
        [
            'Bagaimana jika saya harus berhenti di tengah jalan?',
            'Setiap jawaban langsung tersimpan ke akun Anda. Anda dapat menutup halaman dan melanjutkannya kapan saja dari Dashboard.',
        ],
    ];
@endphp

@push('schema')
    @php
        $homeFaqSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebApplication',
                    'name' => ($siteSettings['site_name'] ?? 'TipeKamu') . ' — Tes Kepribadian 16 Tipe',
                    'url' => route('home'),
                    'applicationCategory' => 'EducationalApplication',
                    'operatingSystem' => 'All',
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => url('/') . '#organization'],
                    'description' => $siteSettings['hero_subtitle'] ?? 'Tes kepribadian 16 tipe berbahasa Indonesia dengan 60 pasang pernyataan reflektif.',
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => array_map(static fn (array $faq): array => [
                        '@type' => 'Question',
                        'name' => $faq[0],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $faq[1],
                        ],
                    ], $homeFaqs),
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($homeFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- Hero Section (Full-bleed, flat solid colors + 12 Organic Periphery Character Cards) -->
    <section class="tk-hero-section">
        @php
            $typeImg = fn (string $code): string => \App\Support\PublicAsset::url("images/types/{$code}.webp");
        @endphp

        <!-- Full-Bleed Periphery Character Cards (Desktop: 12 organically scattered cards along outer edges) -->
        <div class="tk-hero-periphery d-none d-lg-block" aria-label="Karakter 16 Tipe Kepribadian">
            <!-- Left Wing (6 organically staggered cards) -->
            <a href="{{ route('type.show', 'INTJ') }}" class="tk-hero-char-card tk-char-l1" aria-label="INTJ — Perancang Strategis">
                <img src="{{ $typeImg('intj') }}" alt="INTJ Perancang Strategis" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INTP') }}" class="tk-hero-char-card tk-char-l2 d-none d-xl-block" aria-label="INTP — Pemikir Analitis">
                <img src="{{ $typeImg('intp') }}" alt="INTP Pemikir Analitis" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INFJ') }}" class="tk-hero-char-card tk-char-l3" aria-label="INFJ — Penasihat Hening">
                <img src="{{ $typeImg('infj') }}" alt="INFJ Penasihat Hening" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INFP') }}" class="tk-hero-char-card tk-char-l4 d-none d-xl-block" aria-label="INFP — Idealis Puitis">
                <img src="{{ $typeImg('infp') }}" alt="INFP Idealis Puitis" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ISFJ') }}" class="tk-hero-char-card tk-char-l5" aria-label="ISFJ — Pelindung Setia">
                <img src="{{ $typeImg('isfj') }}" alt="ISFJ Pelindung Setia" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTP') }}" class="tk-hero-char-card tk-char-l6" aria-label="ESTP — Eksekutor Lincah">
                <img src="{{ $typeImg('estp') }}" alt="ESTP Eksekutor Lincah" width="688" height="757" decoding="async" loading="eager">
            </a>

            <!-- Right Wing (6 organically staggered cards) -->
            <a href="{{ route('type.show', 'ENTP') }}" class="tk-hero-char-card tk-char-r1" aria-label="ENTP — Penjelajah Gagasan">
                <img src="{{ $typeImg('entp') }}" alt="ENTP Penjelajah Gagasan" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENTJ') }}" class="tk-hero-char-card tk-char-r2 d-none d-xl-block" aria-label="ENTJ — Komandan Visioner">
                <img src="{{ $typeImg('entj') }}" alt="ENTJ Komandan Visioner" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFP') }}" class="tk-hero-char-card tk-char-r3" aria-label="ENFP — Pemantik Inspirasi">
                <img src="{{ $typeImg('enfp') }}" alt="ENFP Pemantik Inspirasi" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFJ') }}" class="tk-hero-char-card tk-char-r4 d-none d-xl-block" aria-label="ENFJ — Penggerak Hangat">
                <img src="{{ $typeImg('enfj') }}" alt="ENFJ Penggerak Hangat" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTJ') }}" class="tk-hero-char-card tk-char-r5" aria-label="ESTJ — Pengelola Tegas">
                <img src="{{ $typeImg('estj') }}" alt="ESTJ Pengelola Tegas" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESFP') }}" class="tk-hero-char-card tk-char-r6" aria-label="ESFP — Pembawa Semarak">
                <img src="{{ $typeImg('esfp') }}" alt="ESFP Pembawa Semarak" width="688" height="757" decoding="async" loading="eager">
            </a>

            <!-- Subtle Flat Solid Confetti Accents along outer edges -->
            <span class="tk-hero-dot tk-dot-1" aria-hidden="true"></span>
            <span class="tk-hero-dot tk-dot-2" aria-hidden="true"></span>
            <span class="tk-hero-dot tk-dot-3" aria-hidden="true"></span>
            <span class="tk-hero-dot tk-dot-4" aria-hidden="true"></span>
        </div>

        <!-- Mobile & Tablet Full-Hero Periphery Character Cards (10 organically scattered cards framing entire Hero) -->
        <div class="tk-hero-mobile-periphery d-lg-none" aria-label="Karakter 16 Tipe Kepribadian">
            <!-- Left Wing (5 staggered cards top-to-bottom) -->
            <a href="{{ route('type.show', 'INTJ') }}" class="tk-hero-char-card tk-mchar-l1" aria-label="INTJ — Perancang Strategis">
                <img src="{{ $typeImg('intj') }}" alt="INTJ Perancang Strategis" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INFJ') }}" class="tk-hero-char-card tk-mchar-l2" aria-label="INFJ — Penasihat Hening">
                <img src="{{ $typeImg('infj') }}" alt="INFJ Penasihat Hening" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ISFJ') }}" class="tk-hero-char-card tk-mchar-l3" aria-label="ISFJ — Pelindung Setia">
                <img src="{{ $typeImg('isfj') }}" alt="ISFJ Pelindung Setia" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INTP') }}" class="tk-hero-char-card tk-mchar-l4" aria-label="INTP — Pemikir Analitis">
                <img src="{{ $typeImg('intp') }}" alt="INTP Pemikir Analitis" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTP') }}" class="tk-hero-char-card tk-mchar-l5" aria-label="ESTP — Eksekutor Lincah">
                <img src="{{ $typeImg('estp') }}" alt="ESTP Eksekutor Lincah" width="688" height="757" decoding="async" loading="eager">
            </a>

            <!-- Right Wing (5 staggered cards top-to-bottom) -->
            <a href="{{ route('type.show', 'ENTP') }}" class="tk-hero-char-card tk-mchar-r1" aria-label="ENTP — Penjelajah Gagasan">
                <img src="{{ $typeImg('entp') }}" alt="ENTP Penjelajah Gagasan" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFJ') }}" class="tk-hero-char-card tk-mchar-r2" aria-label="ENFJ — Penggerak Hangat">
                <img src="{{ $typeImg('enfj') }}" alt="ENFJ Penggerak Hangat" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFP') }}" class="tk-hero-char-card tk-mchar-r3" aria-label="ENFP — Pemantik Inspirasi">
                <img src="{{ $typeImg('enfp') }}" alt="ENFP Pemantik Inspirasi" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTJ') }}" class="tk-hero-char-card tk-mchar-r4" aria-label="ESTJ — Pengelola Tegas">
                <img src="{{ $typeImg('estj') }}" alt="ESTJ Pengelola Tegas" width="688" height="757" decoding="async" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESFP') }}" class="tk-hero-char-card tk-mchar-r5" aria-label="ESFP — Pembawa Semarak">
                <img src="{{ $typeImg('esfp') }}" alt="ESFP Pembawa Semarak" width="688" height="757" decoding="async" loading="eager">
            </a>

            <!-- Mobile Flat Solid Confetti Accents -->
            <span class="tk-hero-dot tk-mdot-1" aria-hidden="true"></span>
            <span class="tk-hero-dot tk-mdot-2" aria-hidden="true"></span>
            <span class="tk-hero-dot tk-mdot-3" aria-hidden="true"></span>
            <span class="tk-hero-dot tk-mdot-4" aria-hidden="true"></span>
        </div>

        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="tk-hero-header text-center position-relative">
                <p class="tk-hero-eyebrow mb-3">SAATNYA KENALI DIRIMU</p>
                <h1 class="tk-hero-title mb-3">
                    <span class="tk-hero-highlight tk-brand-font">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span>
                    <span>16 Tipe</span><br>
                    <span>Kepribadian</span>
                </h1>
                <p class="tk-hero-subtitle mx-auto mb-4">
                    {{ $siteSettings['hero_headline'] ?? 'Kenali Pola Dirimu, Pahami Cara Kamu Menjalani Dunia.' }}
                </p>

                <div class="d-flex flex-wrap justify-content-center align-items-center gap-3 mb-3">
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-hero-white btn-lg">
                            <span>Buka Panel Admin</span>
                            <i data-lucide="layout-dashboard" style="width:18px;height:18px;"></i>
                        </a>
                    @else
                        <a href="{{ route('tes.start') }}" class="btn btn-hero-white btn-lg">
                            <span>Mulai Tes Gratis</span>
                            <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
                        </a>
                    @endif
                    <a href="{{ route('atlas') }}" class="btn btn-outline-forest">
                        <i data-lucide="grid" style="width:17px;height:17px;"></i>
                        <span>Lihat 16 Tipe</span>
                    </a>
                </div>

                <!-- Subtle Trust Metrics Bar -->
                <div class="tk-hero-metrics">
                    <div class="tk-hero-metric-item">
                        <span class="tk-hero-metric-val">{{ $siteSettings['participant_count'] ?? '48.200+' }}</span>
                        <span class="tk-hero-metric-lbl">Peserta Reflektif</span>
                    </div>
                    <span class="tk-hero-metric-sep" aria-hidden="true"></span>
                    <div class="tk-hero-metric-item">
                        <span class="tk-hero-metric-val">{{ $siteSettings['reports_downloaded'] ?? '31.500+' }}</span>
                        <span class="tk-hero-metric-lbl">PDF Diunduh</span>
                    </div>
                </div>
            </div>

            <!-- Centerpiece Stage: Giant Sunset-Horizon Logo -->
            <div class="tk-hero-stage position-relative">
                <!-- Giant Sunset-Horizon Logo -->
                <div class="tk-hero-logo-center">
                    <img
                        src="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}"
                        alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}"
                        class="tk-hero-logo-img"
                        width="580"
                        height="580"
                        fetchpriority="high"
                    >
                </div>
            </div>
        </div>

        <!-- Subtle Bottom Fade Overlay into Next Section -->
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <!-- Lusion-Style Scrubbed Manifesto Text Illumination -->
    <section class="tk-manifesto-section">
        <div class="editorial-container text-center">
            <span class="badge-editorial mb-4">Filosofi <span class="tk-brand-font" style="font-size: 1.15em;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span></span>
            <p class="tk-manifesto-text mx-auto mb-0" data-scrub-manifesto>
                Setiap orang punya cara unik mengisi energi, memproses dunia, mengambil keputusan, dan menata hidup. Pahami polamu secara jernih bersama {{ $siteSettings['site_name'] ?? 'TipeKamu' }}.
            </p>
        </div>
    </section>

    <!-- 30-Section Report Overview (Simple 4-Pillar Bento Grid + On-Demand Chapter Preview) -->
    <section class="section-spacing">
        <div class="editorial-container">
            <div class="row align-items-end mb-4 g-3">
                <div class="col-lg-8">
                    <span class="badge-editorial mb-2">Isi Laporan Lengkap</span>
                    <h2 class="h1 mb-2">Gambaran 30 Bagian Laporan Pribadimu</h2>
                    <p class="text-secondary mb-0">Semua 30 bagian tersusun ke dalam 4 kelompok besar agar mudah dipahami. Klik bagian mana saja jika ingin mengintip isinya.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-forest btn-sm">
                            <span>Buka Panel Admin</span>
                            <i data-lucide="layout-dashboard" style="width:15px;height:15px;"></i>
                        </a>
                    @else
                        <a href="{{ route('tes.start') }}" class="btn btn-outline-forest btn-sm">
                            <span>Coba &amp; Dapatkan Milikmu</span>
                            <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
                        </a>
                    @endif
                </div>
            </div>

            @php
                $reportGroups = [
                    [
                        'range' => 'Bagian 01 – 09',
                        'min' => 1,
                        'max' => 9,
                        'title' => 'Mengenal Diri, Kekuatan & Tantangan',
                        'summary' => 'Ringkasan tipe, peta 4 dimensi, 4 alat pikir, kekuatan alami, titik buta + pagar pengaman, dan pola stres.',
                        'icon' => 'compass',
                        'bg' => '#EDE8FE',
                        'color' => '#3B2A8C',
                    ],
                    [
                        'range' => 'Bagian 10 – 13',
                        'min' => 10,
                        'max' => 13,
                        'title' => 'Kerja, Karier & Belajar',
                        'summary' => 'Gaya kerja ideal, arah karier yang selaras, cara belajar tercepat, serta pemicu semangat dan penguras energi.',
                        'icon' => 'briefcase',
                        'bg' => '#D9F5F2',
                        'color' => '#0B5A53',
                    ],
                    [
                        'range' => 'Bagian 14 – 22',
                        'min' => 14,
                        'max' => 22,
                        'title' => 'Relasi & Dinamika 16 Tipe',
                        'summary' => 'Gaya komunikasi, persahabatan, pasangan, orang tua, dinamika dengan 16 tipe, hingga kartu cara dekat.',
                        'icon' => 'heart-handshake',
                        'bg' => '#FFF1CC',
                        'color' => '#7A5600',
                    ],
                    [
                        'range' => 'Bagian 23 – 30',
                        'min' => 23,
                        'max' => 30,
                        'title' => 'Bertumbuh & Rencana 30 Hari',
                        'summary' => 'Mitos vs fakta, latihan penyeimbang, eksperimen 7 hari, pertanyaan refleksi, target 3–6 bulan, dan rencana 30 hari.',
                        'icon' => 'calendar-check',
                        'bg' => '#FFE6DE',
                        'color' => '#8C2E14',
                    ],
                ];

                $previewReplacements = [
                    '{{preferred_name}}' => 'Kamu',
                    '{{type_code}}' => 'XXXX',
                    '{{nickname}}' => 'XXXX',
                    '{{family_name}}' => 'XXXX',
                    '{{work_situation}}' => 'pekerjaan atau studimu',
                    '{{family_context}}' => 'keluargamu',
                    '{{short_summary}}' => 'Sosok hangat dan penuh gagasan yang peka membaca potensi orang lain.',
                    '{{EI_letter}}' => 'X',
                    '{{SN_letter}}' => 'X',
                    '{{TF_letter}}' => 'X',
                    '{{JP_letter}}' => 'X',
                    '{{EI_percentage}}' => 'XX',
                    '{{SN_percentage}}' => 'XX',
                    '{{TF_percentage}}' => 'XX',
                    '{{JP_percentage}}' => 'XX',
                    '{{EI_note}}' => 'mengisi energi lewat interaksi aktif.',
                    '{{SN_note}}' => 'menangkap pola dan kemungkinan masa depan.',
                    '{{TF_note}}' => 'menimbang keputusan dengan empati dan nilai.',
                    '{{JP_note}}' => 'menjaga ruang gerak tetap luwes.',
                    '{{flexible_summary}}' => 'Dimensi yang mendekati titik tengah ditandai sebagai Zona Fleksibel agar kamu paham sisi adaptifmu.',
                    '{{strengths_list}}' => 'Daftar kekuatan utamamu disusun beserta contoh penerapannya di keseharian.',
                    '{{blindspots_list}}' => 'Pola kebiasaan yang perlu diwaspadai saat lelah agar tidak memicu salah paham.',
                    '{{decision_pattern_text}}' => 'Kamu memadukan intuisi gambaran besar dengan pertimbangan nilai kemanusiaan saat memilih langkah penting.',
                    '{{communication_pattern_text}}' => 'Bahasa komunikasimu hangat dan ekspresif, paling hidup saat berdiskusi ide bermakna.',
                    '{{work_style_text}}' => 'kamu bekerja paling optimal dalam ritme yang memberi otonomi, variasi tantangan, dan tujuan yang jelas.',
                    '{{career_core_drivers}}' => 'ruang kreativitas, kolaborasi bermakna, dan dampak nyata bagi orang lain',
                    '{{career_paths_text}}' => 'konseling, edukasi, komunikasi kreatif, pengembangan SDM, maupun perancangan pengalaman.',
                    '{{relationship_pattern_text}}' => 'Kamu membangun kedekatan lewat ketulusan, rasa ingin tahu yang tulus, dan perhatian pada detail emosional.',
                    '{{stress_pattern_text}}' => 'Saat beban menumpuk, pikiran bisa terasa penuh dan sulit memilih prioritas utama.',
                    '{{learning_style_text}}' => 'Kamu paling cepat menyerap materi saat memahami gambaran besarnya terlebih dahulu lalu mempraktikkannya.',
                    '{{conflict_pattern_text}}' => 'Gesekan sering muncul ketika kebutuhan akan harmoni bertabrakan dengan ketegasan batas atau jadwal.',
                    '{{work_tailored_advice}}' => 'Saran penyesuaian ritme harian, cara mengatur prioritas, dan komunikasi tim disusun khusus sesuai kondisimu.',
                    '{{family_tailored_advice}}' => 'Panduan menjaga batas energi pribadi sambil tetap hadir hangat bagi orang terdekat.',
                    '{{weekly_experiment}}' => 'Latihan refleksi 7 hari yang ringan dan konkret untuk menguji kekuatan alamimu.',
                    '{{dimension_grid}}' => '<p>Peta 4 preferensi (E/I, S/N, T/F, J/P) beserta persentase dan penjelasan masing-masing kutub.</p>',
                ];
            @endphp

            <div id="reportOverviewGrid" class="row g-4">
                @foreach($reportGroups as $group)
                    @php
                        $groupSections = $reportSections->filter(
                            fn ($sec) => $sec->section_number >= $group['min'] && $sec->section_number <= $group['max']
                        );
                    @endphp
                    @if($groupSections->isNotEmpty())
                        <div class="col-lg-6">
                            <div class="tk-report-bento-card h-100">
                                <div class="tk-report-bento-head">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-3">
                                        <span class="tk-report-range-pill" style="background-color: {{ $group['bg'] }}; color: {{ $group['color'] }};">
                                            {{ $group['range'] }}
                                        </span>
                                        <span class="tk-report-group-icon" style="background-color: {{ $group['bg'] }}; color: {{ $group['color'] }};" aria-hidden="true">
                                            <i data-lucide="{{ $group['icon'] }}" style="width:18px;height:18px;"></i>
                                        </span>
                                    </div>
                                    <h3 class="h4 mb-1">{{ $group['title'] }}</h3>
                                    <p class="small text-secondary mb-0">{{ $group['summary'] }}</p>
                                </div>

                                <div class="tk-report-chapter-list">
                                    @foreach($groupSections as $sec)
                                        @php
                                            $previewHtml = strtr((string) $sec->content_body, $previewReplacements);
                                            $previewHtml = preg_replace('/\{\{[A-Za-z0-9_]+\}\}/', 'detail hasil tesmu', $previewHtml) ?? $previewHtml;
                                            $previewText = trim(preg_replace('/\s+/', ' ', strip_tags(preg_replace('/<\/(p|li|h[1-6]|div)>/i', '$0 ', $previewHtml))));
                                            $previewText = str_replace(['"', '“', '”'], '', html_entity_decode($previewText, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
                                            $previewText = preg_replace('/\b(?:[EI][NS][TF][JP])\b/', 'XXXX', $previewText);
                                            $previewWords = explode(' ', $previewText);
                                            $previewText = implode(' ', array_slice($previewWords, 0, max(12, (int) floor(count($previewWords) / 2)))) . ' …';
                                            $previewHtml = '<p>' . e($previewText) . '</p><p class="small fw-semibold mb-0" style="color: var(--violet);">Contoh singkat saja. Isi lengkap tersedia di laporan pribadimu.</p>';
                                            $previewHtml = preg_replace('/<div class="tk-subkicker">\s*CATATAN HARI KE-7\s*<\/div>\s*<div class="tk-write-lines">(?:<div class="tk-write-line"><\/div>)*<\/div>/i', '', $previewHtml) ?? $previewHtml;
                                            $previewHtml = preg_replace('/<div class="tk-write-lines">(?:<div class="tk-write-line"><\/div>)*<\/div>/i', '', $previewHtml) ?? $previewHtml;
                                            $collapseId = 'reportChapter' . $sec->section_number;
                                        @endphp
                                        <div class="tk-report-chapter-item">
                                            <button
                                                type="button"
                                                class="tk-report-chapter-trigger collapsed"
                                                data-bs-toggle="collapse"
                                                data-bs-target="#{{ $collapseId }}"
                                                aria-expanded="false"
                                                aria-controls="{{ $collapseId }}"
                                            >
                                                <span class="tk-report-chapter-num" style="background-color: {{ $group['bg'] }}; color: {{ $group['color'] }};">
                                                    {{ str_pad((string) $sec->section_number, 2, '0', STR_PAD_LEFT) }}
                                                </span>
                                                <span class="tk-report-chapter-title">{{ $sec->section_title }}</span>
                                                <span class="tk-report-chapter-chevron" aria-hidden="true">
                                                    <i data-lucide="chevron-down" style="width:16px;height:16px;"></i>
                                                </span>
                                            </button>
                                            <div id="{{ $collapseId }}" class="collapse" data-bs-parent="#reportOverviewGrid">
                                                <div class="tk-report-chapter-preview editorial-prose tk-preview-prose">
                                                    {!! $previewHtml !!}
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>

            <div class="tk-report-summary-bar mt-4">
                <div class="d-flex align-items-start align-items-md-center gap-3">
                    <span class="tk-report-group-icon flex-shrink-0" style="background-color: var(--mint-soft); color: var(--mint-dark);" aria-hidden="true">
                        <i data-lucide="file-check-2" style="width:20px;height:20px;"></i>
                    </span>
                    <div>
                        <div class="fw-bold" style="color: var(--ink);">30 Bagian Utuh &amp; Dokumen PDF Pribadi</div>
                        <div class="small text-secondary">Otomatis disesuaikan dengan tipe hasilmu, persentase 4 dimensi, serta profil Pemilik Laporan dalam format PDF siap simpan.</div>
                    </div>
                </div>
                @if(auth()->user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-peach flex-shrink-0">
                        <span>Buka Panel Admin</span>
                        <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                    </a>
                @else
                    <a href="{{ route('tes.start') }}" class="btn btn-peach flex-shrink-0">
                        <span>Mulai Tes Gratis</span>
                        <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <!-- How It Works — Lusion Sticky 3D Card-Stacking Deck -->
    <section class="section-spacing section-divider">
        <div class="editorial-container">
            <div class="text-center mb-5">
                <span class="badge-editorial mb-2">Cara Kerja</span>
                <h2 class="h1 mb-2">Tiga Langkah Sederhana Mengenal Dirimu</h2>
                <p class="text-secondary mb-0">Dirancang agar tenang, fokus, dan langsung memberi manfaat nyata.</p>
            </div>

            <div class="tk-stack-deck" data-stack-deck>
                <div class="tk-stack-card" style="background-color: var(--violet-soft); border-color: rgba(108,76,241,0.22);">
                    <div class="row align-items-center g-4">
                        <div class="col-md-2 text-md-center">
                            <div class="tk-stack-num" style="color: var(--violet);">01</div>
                        </div>
                        <div class="col-md-7">
                            <span class="badge-editorial bg-white mb-2">LANGKAH 01 · 30 DETIK</span>
                            <h3 class="h2 mb-2">Daftar Akun Gratis</h3>
                            <p class="text-secondary mb-0">Buat akun dengan email dan nomor telepon aktif dalam 30 detik agar progres dan arsip laporanmu tersimpan aman kapan saja.</p>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <div class="tk-stack-icon-box" style="background-color: var(--violet); color: #FFFFFF;">
                                <i data-lucide="user-plus" style="width:28px;height:28px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tk-stack-card" style="background-color: var(--mint-soft); border-color: rgba(46,196,182,0.28);">
                    <div class="row align-items-center g-4">
                        <div class="col-md-2 text-md-center">
                            <div class="tk-stack-num" style="color: var(--mint-dark);">02</div>
                        </div>
                        <div class="col-md-7">
                            <span class="badge-editorial bg-white mb-2" style="color: var(--mint-dark);">LANGKAH 02 · 8–12 MENIT</span>
                            <h3 class="h2 mb-2">Jawab 60 Pasang Pernyataan</h3>
                            <p class="text-secondary mb-0">Pilih opsi A atau B per nomor dalam 4 kelompok (15 soal per dimensi) dengan tiga checkpoint reflektif agar tetap fokus tanpa kelelahan.</p>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <div class="tk-stack-icon-box" style="background-color: var(--mint); color: var(--ink);">
                                <i data-lucide="check-circle" style="width:28px;height:28px;"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="tk-stack-card" style="background-color: var(--sunshine-soft); border-color: rgba(255,201,60,0.4);">
                    <div class="row align-items-center g-4">
                        <div class="col-md-2 text-md-center">
                            <div class="tk-stack-num" style="color: var(--sunshine-dark);">03</div>
                        </div>
                        <div class="col-md-7">
                            <span class="badge-editorial bg-white mb-2" style="color: var(--sunshine-dark);">LANGKAH 03 · LAPORAN LENGKAP</span>
                            <h3 class="h2 mb-2">Baca &amp; Unduh 30 Bagian</h3>
                            <p class="text-secondary mb-0">Pahami proporsi empat dimensimu, urutan alat pikir, dinamika dengan 16 tipe, serta akses laporan lengkap 30 bagian dan dokumen PDF pribadimu.</p>
                        </div>
                        <div class="col-md-3 text-md-end">
                            <div class="tk-stack-icon-box" style="background-color: var(--sunshine); color: var(--ink);">
                                <i data-lucide="file-down" style="width:28px;height:28px;"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Before & After Comparison + Sample ENFP Card -->
    <section class="section-spacing section-divider">
        <div class="editorial-container">
            <div class="row g-4 align-items-stretch">
                <div class="col-lg-6 d-flex flex-column gap-3">
                    <div>
                        <span class="badge-editorial mb-2">Dampak Refleksi</span>
                        <h2 class="h2 mb-2">Sebelum &amp; Sesudah Memahami Pola Dirimu</h2>
                    </div>

                    <div class="paper-card p-4">
                        <div class="d-flex align-items-center gap-2 mb-2 text-secondary fw-semibold small">
                            <i data-lucide="cloud-fog" style="width:16px;height:16px;"></i>
                            <span>SEBELUM MEMAHAMI POLA DIRI</span>
                        </div>
                        <ul class="small text-secondary mb-0 ps-3 d-flex flex-column gap-2">
                            <li>Sering merasa bersalah karena tidak produktif dengan cara kerja orang lain.</li>
                            <li>Bingung mengapa diskusi dengan pasangan atau rekan sering terasa tidak nyambung.</li>
                            <li>Mengulang titik buta yang sama saat berada di bawah tekanan pekerjaan.</li>
                        </ul>
                    </div>

                    <div class="paper-card p-4" style="border-color: rgba(108,76,241,0.28); background-color: var(--violet-soft);">
                        <div class="d-flex align-items-center gap-2 mb-2 fw-semibold small" style="color: var(--violet-dark);">
                            <i data-lucide="sun" style="width:16px;height:16px;"></i>
                            <span>SESUDAH MEMAHAMI POLA DIRI</span>
                        </div>
                        <ul class="small text-dark mb-0 ps-3 d-flex flex-column gap-2">
                            <li>Menata jadwal dan lingkungan kerja sesuai ritme energi alamimu.</li>
                            <li>Memiliki bahasa yang jernih untuk menjembatani perbedaan gaya komunikasi.</li>
                            <li>Memiliki rencana aksi 30 hari serta eksperimen mingguan yang realistis.</li>
                        </ul>
                    </div>
                </div>

                @if($sampleType)
                    <div class="col-lg-6">
                        <div class="paper-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="badge-editorial family-badge-diplomat border-0">Contoh Kartu Hasil</span>
                                    <span class="fw-bold font-editorial fs-4" style="color: var(--violet);">{{ $sampleType->type_code }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="{{ $sampleType->illustration_url }}" alt="Ilustrasi kepribadian {{ $sampleType->type_code }} ({{ $sampleType->nickname }})" width="688" height="757" loading="lazy" decoding="async" style="width: 112px; height: auto;" class="rounded-3 flex-shrink-0">
                                    <div>
                                        <h3 class="h4 mb-1">{{ $sampleType->nickname }}</h3>
                                        <div class="small text-secondary mb-1">Keluarga {{ $sampleType->family_name }}</div>
                                    </div>
                                </div>
                                <p class="small text-secondary mb-4">{{ $sampleType->short_summary }}</p>

                                <x-spectrum-bars :axes="[
                                    'EI' => ['left_letter' => 'E', 'left_label' => 'Ekstrovert', 'left_percentage' => 68, 'right_letter' => 'I', 'right_label' => 'Introvert', 'right_percentage' => 32, 'dominant_letter' => 'E', 'is_flexible' => false],
                                    'SN' => ['left_letter' => 'S', 'left_label' => 'Sensing', 'left_percentage' => 26, 'right_letter' => 'N', 'right_label' => 'Intuition', 'right_percentage' => 74, 'dominant_letter' => 'N', 'is_flexible' => false],
                                    'TF' => ['left_letter' => 'T', 'left_label' => 'Thinking', 'left_percentage' => 44, 'right_letter' => 'F', 'right_label' => 'Feeling', 'right_percentage' => 56, 'dominant_letter' => 'F', 'is_flexible' => true],
                                    'JP' => ['left_letter' => 'J', 'left_label' => 'Judging', 'left_percentage' => 31, 'right_letter' => 'P', 'right_label' => 'Perceiving', 'right_percentage' => 69, 'dominant_letter' => 'P', 'is_flexible' => false],
                                ]" />
                            </div>

                            <div class="pt-4 mt-3 border-top d-flex justify-content-between align-items-center" style="border-color: var(--border-subtle) !important;">
                                <span class="small text-secondary">Contoh ilustrasi profil ENFP</span>
                                <a href="{{ route('type.show', $sampleType->type_code) }}" class="small fw-semibold">Lihat Profil ENFP &rarr;</a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <!-- GSAP Pinned Horizontal Scroll Showcase: 4 Personality Families -->
    <section id="tkHorizontalShowcase" class="tk-hscroll-section section-divider">
        <div class="tk-hscroll-pin">
            <div class="editorial-container tk-hscroll-header">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3">
                    <div>
                        <span class="badge-editorial mb-2">Empat Keluarga Besar · Scroll Interaktif</span>
                        <h2 class="h1 mb-1">Mengenal 16 Tipe Kepribadian</h2>
                        <p class="text-secondary mb-0">Scroll ke bawah untuk menggeser galeri 4 keluarga besar secara horizontal.</p>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('atlas') }}" class="btn btn-outline-forest btn-sm">Buka Atlas Lengkap</a>
                    </div>
                </div>
            </div>

            @php
                $familyMeta = [
                    'Analis' => [
                        'num' => '01',
                        'desc' => 'Pemikir strategis, pencipta sistem, dan penjelajah konsep logis yang tajam melihat pola jangka panjang.',
                        'bg' => '#EDE8FE',
                        'text' => '#3B2A8C',
                        'pill_bg' => '#6C4CF1',
                        'pill_text' => '#FFFFFF',
                    ],
                    'Diplomat' => [
                        'num' => '02',
                        'desc' => 'Penggerak nilai kemanusiaan, empati mendalam, dan pencari makna yang menginspirasi orang di sekitarnya.',
                        'bg' => '#D9F5F2',
                        'text' => '#0B5A53',
                        'pill_bg' => '#2EC4B6',
                        'pill_text' => '#1F1B3A',
                    ],
                    'Penjaga' => [
                        'num' => '03',
                        'desc' => 'Pilar keandalan, keteraturan praktis, dan penjaga komitmen bersama yang hangat dan terstruktur.',
                        'bg' => '#FFF1CC',
                        'text' => '#7A5600',
                        'pill_bg' => '#FFC93C',
                        'pill_text' => '#1F1B3A',
                    ],
                    'Penjelajah' => [
                        'num' => '04',
                        'desc' => 'Eksekutor tangkas, seniman momen kini, dan pemecah masalah nyata yang adaptif di segala situasi.',
                        'bg' => '#FFE6DE',
                        'text' => '#8C2E14',
                        'pill_bg' => '#FF7A59',
                        'pill_text' => '#1F1B3A',
                    ],
                ];
            @endphp

            <div class="tk-hscroll-viewport">
                <div class="tk-hscroll-track">
                    <div class="tk-hscroll-panel tk-hscroll-panel-intro">
                        <div class="tk-hpanel-inner tk-hpanel-violet d-flex flex-column justify-content-between h-100">
                            <div>
                                <span class="tk-hpanel-tag-light mb-3">4 KELUARGA · 16 TIPE</span>
                                <h3 class="display-6 fw-bold text-white mb-3" style="line-height: 1.15;">Setiap Tipe Punya Kekuatan Unik.</h3>
                                <p class="mb-0" style="color: #EDE8FE; max-width: 340px;">
                                    Tidak ada tipe yang lebih unggul atau lebih lemah. Jelajahi keempat keluarga besar untuk melihat bagaimana tiap pola berpikir bekerja.
                                </p>
                            </div>
                            <div class="d-flex align-items-center justify-content-between pt-4 mt-4 border-top" style="border-color: rgba(255,255,255,0.22) !important;">
                                <span class="small fw-semibold text-white">Scroll untuk lanjut ke kanan</span>
                                <span class="tk-hpanel-arrow-circle">
                                    <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
                                </span>
                            </div>
                        </div>
                    </div>

                    @foreach($familyMeta as $famName => $meta)
                        @php $famTypes = $families->get($famName, collect()); @endphp
                        <div class="tk-hscroll-panel">
                            <div class="tk-hpanel-inner d-flex flex-column justify-content-between h-100" style="background-color: {{ $meta['bg'] }};">
                                <div>
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <span class="tk-hpanel-pill" style="background-color: {{ $meta['pill_bg'] }}; color: {{ $meta['pill_text'] }};">
                                            KELUARGA {{ strtoupper($famName) }}
                                        </span>
                                        <span class="tk-hpanel-num" style="color: {{ $meta['text'] }};">{{ $meta['num'] }}</span>
                                    </div>
                                    <h3 class="h2 fw-bold mb-2" style="color: var(--ink);">{{ $famName }}</h3>
                                    <p class="small mb-4" style="color: var(--ink-soft);">{{ $meta['desc'] }}</p>
                                </div>

                                <div class="row g-2">
                                    @foreach($famTypes as $t)
                                        <div class="col-6">
                                            <a href="{{ route('type.show', $t->type_code) }}" class="tk-hpanel-type-card text-decoration-none">
                                                <div class="fw-bold font-editorial fs-5" style="color: {{ $meta['text'] }};">{{ $t->type_code }}</div>
                                                <div class="small text-secondary text-truncate">{{ $t->nickname }}</div>
                                            </a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="editorial-container mt-3">
                <div class="tk-hscroll-progress-wrap">
                    <div class="tk-hscroll-progress-bar" data-hscroll-progress></div>
                </div>
            </div>
        </div>
    </section>

    <!-- Infinite GSAP Marquee Ticker Strip -->
    <div class="tk-marquee-strip" aria-hidden="true">
        <div class="tk-marquee-track" data-gsap-marquee>
            @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                <div class="tk-marquee-group">
                    @foreach(['INTJ · Arsitek', 'INTP · Pemikir', 'ENTJ · Komandan', 'ENTP · Inovator', 'INFJ · Advokat', 'INFP · Mediator', 'ENFJ · Protagonis', 'ENFP · Pemantik', 'ISTJ · Logistik', 'ISFJ · Pelindung', 'ESTJ · Eksekutif', 'ESFJ · Konsul', 'ISTP · Virtuoso', 'ISFP · Petualang', 'ESTP · Pengusaha', 'ESFP · Penghibur'] as $label)
                        <span class="tk-marquee-item">{{ $label }}</span>
                        <span class="tk-marquee-dot">&bull;</span>
                    @endforeach
                </div>
            @endfor
        </div>
    </div>

    <!-- Latest Journal Articles -->
    @if($latestArticles->isNotEmpty())
        <section class="section-spacing section-divider">
            <div class="editorial-container">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="badge-editorial mb-2">Artikel Editorial</span>
                        <h2 class="h2 mb-0">Bacaan Reflektif Terbaru</h2>
                    </div>
                    <a href="{{ route('blog.index') }}" class="small fw-semibold">Semua Artikel &rarr;</a>
                </div>

                <div class="row g-4">
                    @foreach($latestArticles as $article)
                        <div class="col-md-4">
                            <a href="{{ route('blog.show', $article->slug) }}" class="paper-card paper-card-hover p-4 d-flex flex-column h-100 text-decoration-none">
                                <span class="badge-editorial align-self-start mb-3">{{ $article->category }}</span>
                                <h3 class="h5 mb-2">{{ $article->title }}</h3>
                                <p class="small text-secondary flex-grow-1 mb-3">{{ $article->excerpt }}</p>
                                <div class="small text-muted d-flex align-items-center justify-content-between">
                                    <span>{{ $article->reading_time_minutes }} menit baca</span>
                                    <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <!-- FAQ & Final CTA -->
    <section class="section-spacing section-divider">
        <div class="editorial-container">
            <div class="row g-4 align-items-start">
                <div class="col-lg-7">
                    <span class="badge-editorial mb-2">Pertanyaan Umum</span>
                    <h2 class="h2 mb-4">Hal yang Sering Ditanyakan</h2>

                    <div class="accordion" id="homeFaqAccordion">
                        @foreach($homeFaqs as $idx => $faq)
                            <div class="paper-card mb-2 overflow-hidden">
                                <h3 class="accordion-header">
                                    <button class="accordion-button {{ $idx > 0 ? 'collapsed' : '' }} fw-semibold bg-transparent text-dark shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#faqItem{{ $idx }}">
                                        {{ $faq[0] }}
                                    </button>
                                </h3>
                                <div id="faqItem{{ $idx }}" class="accordion-collapse collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#homeFaqAccordion">
                                    <div class="accordion-body pt-0 small text-secondary">
                                        {{ $faq[1] }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="paper-card p-4 p-md-5 text-center" style="background-color: var(--violet); color: #FFFFFF;">
                        <h3 class="h2 text-white mb-3">Siap Mengenal Dirimu Lebih Jernih?</h3>
                        <p class="mb-4" style="color: #EDE8FE;">
                            Luangkan {{ $siteSettings['estimated_duration'] ?? '8–12 menit' }} untuk menjawab 60 pasang pernyataan reflektif dan dapatkan laporan lengkap 30 bagian beserta dokumen PDF pribadimu.
                        </p>
                        @if(auth()->user()?->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-peach">
                                <span>Buka Panel Admin</span>
                                <i data-lucide="layout-dashboard" style="width:17px;height:17px;"></i>
                            </a>
                        @else
                            <a href="{{ route('tes.start') }}" class="btn btn-peach">
                                <span>Mulai Tes Gratis Sekarang</span>
                                <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection



