@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'TipeKamu') . ' — Tes Kepribadian Online 16 Tipe | ' . ($siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian'))
@section('meta_description', $siteSettings['hero_subtitle'] ?? 'Tes kepribadian online 16 tipe berbasis psikologi preferensi empat dimensi. Jawab 48 pernyataan reflektif dalam 8–10 menit untuk mengenal pola dirimu.')
@section('meta_keywords', 'tes kepribadian gratis, tes kepribadian online, tes 16 tipe kepribadian, tes mbti indonesia, cek karakter diri, atlas 16 tipe, laporan kepribadian 22 bagian')
@section('canonical', route('home'))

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
                    'description' => $siteSettings['hero_subtitle'] ?? 'Tes kepribadian 16 tipe berbahasa Indonesia dengan 48 pernyataan reflektif.',
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'Apakah tes kepribadian ini bisa langsung diikuti?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Ya, kamu dapat mendaftar dan mengerjakan 48 pernyataan tes kepribadian secara langsung untuk melihat profil tipe, spektrum empat dimensi, serta kartu hasilmu.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Berapa lama waktu yang dibutuhkan untuk menyelesaikan tes?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Rata-rata peserta membutuhkan waktu sekitar 8 hingga 10 menit untuk menjawab 48 pernyataan reflektif dan mengisi konteks opsional.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Apakah hasil tes dipengaruhi oleh gender atau pekerjaan saya?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Tidak. Kode tipe kepribadian 4 huruf dihitung murni dari jawaban Anda pada 48 pernyataan menggunakan algoritma deterministik. Informasi pekerjaan dan keluarga hanya memperkaya contoh rekomendasi di laporan.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Bagaimana jika saya harus berhenti di tengah jalan?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Setiap jawaban langsung tersimpan ke akun Anda. Anda dapat menutup halaman dan melanjutkannya kapan saja dari Dashboard.',
                            ],
                        ],
                    ],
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
            $typeImg = fn (string $code): string => asset("images/types/{$code}.webp") . '?v=' . filemtime(public_path("images/types/{$code}.webp"));
        @endphp

        <!-- Full-Bleed Periphery Character Cards (Desktop: 12 organically scattered cards along outer edges) -->
        <div class="tk-hero-periphery d-none d-lg-block" aria-label="Karakter 16 Tipe Kepribadian">
            <!-- Left Wing (6 organically staggered cards) -->
            <a href="{{ route('type.show', 'INTJ') }}" class="tk-hero-char-card tk-char-l1" aria-label="INTJ — The Architect">
                <img src="{{ $typeImg('intj') }}" alt="INTJ The Architect" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INTP') }}" class="tk-hero-char-card tk-char-l2 d-none d-xl-block" aria-label="INTP — The Logician">
                <img src="{{ $typeImg('intp') }}" alt="INTP The Logician" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INFJ') }}" class="tk-hero-char-card tk-char-l3" aria-label="INFJ — The Advocate">
                <img src="{{ $typeImg('infj') }}" alt="INFJ The Advocate" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INFP') }}" class="tk-hero-char-card tk-char-l4 d-none d-xl-block" aria-label="INFP — The Mediator">
                <img src="{{ $typeImg('infp') }}" alt="INFP The Mediator" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ISFJ') }}" class="tk-hero-char-card tk-char-l5" aria-label="ISFJ — The Defender">
                <img src="{{ $typeImg('isfj') }}" alt="ISFJ The Defender" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTP') }}" class="tk-hero-char-card tk-char-l6" aria-label="ESTP — The Entrepreneur">
                <img src="{{ $typeImg('estp') }}" alt="ESTP The Entrepreneur" loading="eager">
            </a>

            <!-- Right Wing (6 organically staggered cards) -->
            <a href="{{ route('type.show', 'ENTP') }}" class="tk-hero-char-card tk-char-r1" aria-label="ENTP — The Debater">
                <img src="{{ $typeImg('entp') }}" alt="ENTP The Debater" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENTJ') }}" class="tk-hero-char-card tk-char-r2 d-none d-xl-block" aria-label="ENTJ — The Commander">
                <img src="{{ $typeImg('entj') }}" alt="ENTJ The Commander" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFP') }}" class="tk-hero-char-card tk-char-r3" aria-label="ENFP — The Campaigner">
                <img src="{{ $typeImg('enfp') }}" alt="ENFP The Campaigner" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFJ') }}" class="tk-hero-char-card tk-char-r4 d-none d-xl-block" aria-label="ENFJ — The Protagonist">
                <img src="{{ $typeImg('enfj') }}" alt="ENFJ The Protagonist" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTJ') }}" class="tk-hero-char-card tk-char-r5" aria-label="ESTJ — The Executive">
                <img src="{{ $typeImg('estj') }}" alt="ESTJ The Executive" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESFP') }}" class="tk-hero-char-card tk-char-r6" aria-label="ESFP — The Entertainer">
                <img src="{{ $typeImg('esfp') }}" alt="ESFP The Entertainer" loading="eager">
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
            <a href="{{ route('type.show', 'INTJ') }}" class="tk-hero-char-card tk-mchar-l1" aria-label="INTJ — The Architect">
                <img src="{{ $typeImg('intj') }}" alt="INTJ The Architect" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INFJ') }}" class="tk-hero-char-card tk-mchar-l2" aria-label="INFJ — The Advocate">
                <img src="{{ $typeImg('infj') }}" alt="INFJ The Advocate" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ISFJ') }}" class="tk-hero-char-card tk-mchar-l3" aria-label="ISFJ — The Defender">
                <img src="{{ $typeImg('isfj') }}" alt="ISFJ The Defender" loading="eager">
            </a>
            <a href="{{ route('type.show', 'INTP') }}" class="tk-hero-char-card tk-mchar-l4" aria-label="INTP — The Logician">
                <img src="{{ $typeImg('intp') }}" alt="INTP The Logician" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTP') }}" class="tk-hero-char-card tk-mchar-l5" aria-label="ESTP — The Entrepreneur">
                <img src="{{ $typeImg('estp') }}" alt="ESTP The Entrepreneur" loading="eager">
            </a>

            <!-- Right Wing (5 staggered cards top-to-bottom) -->
            <a href="{{ route('type.show', 'ENTP') }}" class="tk-hero-char-card tk-mchar-r1" aria-label="ENTP — The Debater">
                <img src="{{ $typeImg('entp') }}" alt="ENTP The Debater" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFJ') }}" class="tk-hero-char-card tk-mchar-r2" aria-label="ENFJ — The Protagonist">
                <img src="{{ $typeImg('enfj') }}" alt="ENFJ The Protagonist" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ENFP') }}" class="tk-hero-char-card tk-mchar-r3" aria-label="ENFP — The Campaigner">
                <img src="{{ $typeImg('enfp') }}" alt="ENFP The Campaigner" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESTJ') }}" class="tk-hero-char-card tk-mchar-r4" aria-label="ESTJ — The Executive">
                <img src="{{ $typeImg('estj') }}" alt="ESTJ The Executive" loading="eager">
            </a>
            <a href="{{ route('type.show', 'ESFP') }}" class="tk-hero-char-card tk-mchar-r5" aria-label="ESFP — The Entertainer">
                <img src="{{ $typeImg('esfp') }}" alt="ESFP The Entertainer" loading="eager">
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
                    <a href="{{ route('tes.start') }}" class="btn btn-hero-white btn-lg">
                        <span>Mulai Tes Gratis</span>
                        <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
                    </a>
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
                        src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}"
                        alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}"
                        class="tk-hero-logo-img"
                        width="580"
                        height="580"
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
                Setiap orang punya cara unik mengisi energi, memproses dunia, mengambil keputusan, dan menata hidup. Pahami polamu secara jernih — 100% gratis selamanya.
            </p>
        </div>
    </section>

    <!-- 22-Section Report Preview (Compact Interactive Split-Panel) -->
    <section class="section-spacing">
        <div class="editorial-container">
            <div class="row align-items-end mb-4 g-3">
                <div class="col-lg-8">
                    <span class="badge-editorial mb-2">Isi Laporan Lengkap</span>
                    <h2 class="h1 mb-2">Gambaran 22 Bagian Laporan Pribadimu</h2>
                    <p class="text-secondary mb-0">Kenali seluruh 22 bab laporan terstruktur yang disusun khusus sesuai hasil asesmenmu beserta dokumen PDF pribadinya.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('tes.start') }}" class="btn btn-outline-forest btn-sm">
                        <span>Coba &amp; Dapatkan Milikmu</span>
                        <i data-lucide="arrow-right" style="width:15px;height:15px;"></i>
                    </a>
                </div>
            </div>

            <div id="reportPreviewCarousel" class="tk-report-shell">
                <div class="row g-0">
                    <div class="col-lg-5 tk-report-toc-pane">
                        <div class="tk-report-toc-header">
                            <span class="fw-bold small text-uppercase" style="letter-spacing: 0.06em; color: var(--ink);">Daftar 22 Bab</span>
                            <span class="tk-report-free-tag">22 Bab + PDF</span>
                        </div>

                        <div class="tk-report-toc-list" role="tablist" aria-label="Daftar 22 Bagian Laporan">
                            @foreach($reportSections as $idx => $sec)
                                <button type="button" class="tk-toc-btn" data-carousel-jump="{{ $idx }}">
                                    <span class="tk-toc-num">{{ str_pad((string)$sec->section_number, 2, '0', STR_PAD_LEFT) }}</span>
                                    <span class="tk-toc-title">{{ $sec->section_title }}</span>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-lg-7 tk-report-preview-pane d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="tk-report-counter-pill" data-carousel-counter>1 / {{ $reportSections->count() }}</span>
                                    <span class="small text-secondary d-none d-sm-inline">Pratinjau Bab</span>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <button type="button" class="carousel-control-btn tk-ctrl-sm" data-carousel-prev aria-label="Bab sebelumnya">
                                        <i data-lucide="chevron-left" style="width:16px;height:16px;"></i>
                                    </button>
                                    <button type="button" class="carousel-control-btn tk-ctrl-sm" data-carousel-next aria-label="Bab berikutnya">
                                        <i data-lucide="chevron-right" style="width:16px;height:16px;"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="tk-report-progress-track mb-4">
                                <div class="tk-report-progress-fill" data-carousel-progress style="width: {{ $reportSections->count() > 0 ? round(100 / $reportSections->count(), 1) : 100 }}%;"></div>
                            </div>

                            <div class="report-carousel-viewport">
                                <div class="report-carousel-track">
                                    @php
                                        $accentStyles = [
                                            ['bg' => '#EDE8FE', 'color' => '#3B2A8C'],
                                            ['bg' => '#D9F5F2', 'color' => '#0B5A53'],
                                            ['bg' => '#FFF1CC', 'color' => '#7A5600'],
                                            ['bg' => '#FFE6DE', 'color' => '#8C2E14'],
                                            ['bg' => '#FFE2EF', 'color' => '#8A1F52'],
                                        ];
                                    @endphp
                                    @foreach($reportSections as $idx => $sec)
                                        @php
                                            $accent = $accentStyles[$idx % count($accentStyles)];
                                            $previewBody = preg_replace(
                                                ['/\{\{preferred_name\}\}/', '/\{\{type_code\}\}/', '/\{\{nickname\}\}/', '/\{\{family_name\}\}/', '/\{\{work_situation\}\}/', '/\{\{family_context\}\}/', '/\{\{[A-Za-z0-9_]+\}\}/'],
                                                ['Kamu', 'ENFP', 'Pemantik Inspirasi', 'Diplomat', 'Pekerjaan/Studi', 'Keluarga', '...'],
                                                $sec->content_body
                                            );
                                        @endphp
                                        <div class="report-carousel-slide">
                                            <span class="tk-chapter-chip mb-3" style="background-color: {{ $accent['bg'] }}; color: {{ $accent['color'] }};">
                                                BAB {{ str_pad((string)$sec->section_number, 2, '0', STR_PAD_LEFT) }} DARI 22
                                            </span>
                                            <h3 class="h3 mb-3">{{ $sec->section_title }}</h3>
                                            <p class="text-secondary mb-0" style="line-height: 1.72;">
                                                {{ \Illuminate\Support\Str::limit(strip_tags($previewBody), 280) }}
                                            </p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="tk-report-preview-footer mt-4 pt-3 border-top d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: var(--border-subtle) !important;">
                            <div class="d-flex align-items-center gap-2 small text-secondary">
                                <i data-lucide="file-check-2" style="width:16px;height:16px;color:var(--mint-dark);"></i>
                                <span>Otomatis dipersonalisasi sesuai hasil tesmu &amp; siap unduh PDF</span>
                            </div>
                            <a href="{{ route('tes.start') }}" class="small fw-bold" style="color: var(--violet);">
                                Mulai Tes &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How It Works — Lusion Sticky 3D Card-Stacking Deck -->
    <section class="section-spacing section-divider">
        <div class="editorial-container">
            <div class="text-center mb-5">
                <span class="badge-editorial mb-2">Cara Kerja</span>
                <h2 class="h1 mb-2">Tiga Langkah Sederhana Tanpa Biaya</h2>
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
                            <span class="badge-editorial bg-white mb-2" style="color: var(--mint-dark);">LANGKAH 02 · 8–10 MENIT</span>
                            <h3 class="h2 mb-2">Jawab 48 Pernyataan</h3>
                            <p class="text-secondary mb-0">Satu pernyataan per layar dengan skala 5 titik dan tiga checkpoint reflektif setiap 12 pertanyaan agar tetap fokus tanpa kelelahan.</p>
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
                            <h3 class="h2 mb-2">Baca &amp; Unduh 22 Bagian</h3>
                            <p class="text-secondary mb-0">Pahami spektrum empat dimensimu, Compatibility Matrix 16 tipe, serta akses laporan lengkap 22 halaman dan dokumen PDF pribadimu.</p>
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
                                    <img src="{{ $sampleType->illustration_url }}" alt="{{ $sampleType->type_code }}" style="width: 138px; height: auto;" class="rounded-3 shadow-sm flex-shrink-0">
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
                        <span class="badge-editorial mb-2">Jurnal Editorial</span>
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
                        @php
                            $faqs = [
                                ['Apakah tes kepribadian ini bisa langsung diikuti?', 'Ya, kamu dapat mendaftar dan mengerjakan 48 pernyataan tes kepribadian secara langsung untuk melihat profil tipe, spektrum empat dimensi, serta kartu hasilmu.'],
                                ['Berapa lama waktu yang dibutuhkan untuk menyelesaikan tes?', 'Rata-rata peserta membutuhkan waktu sekitar 8 hingga 10 menit untuk menjawab 48 pernyataan reflektif dan mengisi konteks opsional.'],
                                ['Apakah hasil tes dipengaruhi oleh gender atau pekerjaan saya?', 'Tidak. Kode tipe kepribadian 4 huruf dihitung murni dari jawaban Anda pada 48 pernyataan menggunakan algoritma deterministik. Informasi pekerjaan dan keluarga hanya memperkaya contoh rekomendasi di laporan.'],
                                ['Bagaimana jika saya harus berhenti di tengah jalan?', 'Setiap jawaban langsung tersimpan ke akun Anda. Anda dapat menutup halaman dan melanjutkannya kapan saja dari Dashboard.'],
                            ];
                        @endphp
                        @foreach($faqs as $idx => $faq)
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
                            Luangkan 8–10 menit untuk menjawab 48 pernyataan dan dapatkan laporan lengkap 22 bagian beserta dokumen PDF pribadimu.
                        </p>
                        <a href="{{ route('tes.start') }}" class="btn btn-peach rounded-pill px-4 py-2 fw-bold">
                            <span>Mulai Tes Gratis Sekarang</span>
                            <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/carousel.js') }}"></script>
@endpush
