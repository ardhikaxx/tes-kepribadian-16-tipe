@extends('layouts.app')

@section('title', ($siteSettings['site_name'] ?? 'TipeKamu') . ' — ' . ($siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian'))

@section('content')
    <!-- Hero Section -->
    <section class="hero-section">
        <div class="editorial-container">
            <div class="row align-items-center g-4 g-lg-5">
                <div class="col-lg-6">
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <span class="hero-brand-emblem">
                            <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}" width="46" height="46" style="display:block;">
                        </span>
                        <div>
                            <div class="fw-bold font-editorial fs-5" style="color: var(--violet); line-height: 1.15;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</div>
                            <div class="small text-secondary">{{ $siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian' }}</div>
                        </div>
                    </div>

                    <div class="d-inline-flex flex-wrap align-items-center gap-2 mb-3">
                        <span class="badge-editorial">
                            <i data-lucide="sparkles" style="width:14px;height:14px;"></i>
                            <span>100% Gratis Selamanya</span>
                        </span>
                        <span class="badge-editorial" style="background-color: var(--sunshine-soft); color: var(--sunshine-dark); border-color: rgba(255, 201, 60, 0.45);">
                            <i data-lucide="clock" style="width:14px;height:14px;"></i>
                            <span>{{ $siteSettings['estimated_duration'] ?? '8–10 menit' }} · 48 Pernyataan</span>
                        </span>
                    </div>

                    <h1 class="hero-title mb-3">{{ $siteSettings['hero_headline'] ?? 'Kenali Pola Dirimu, Pahami Cara Kamu Menjalani Dunia.' }}</h1>
                    <p class="lead text-secondary mb-4" style="font-size: 1.08rem;">
                        {{ $siteSettings['hero_subtitle'] ?? 'Tes kepribadian 16 tipe berbasis empat dimensi psikologi preferensi dengan laporan lengkap 22 bagian dan PDF gratis.' }}
                    </p>

                    <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                        <a href="{{ route('tes.start') }}" class="btn btn-forest btn-lg">
                            <span>Mulai Tes Gratis</span>
                            <i data-lucide="arrow-right" style="width:18px;height:18px;"></i>
                        </a>
                        <a href="{{ route('atlas') }}" class="btn btn-outline-forest">
                            <i data-lucide="grid" style="width:17px;height:17px;"></i>
                            <span>Lihat 16 Tipe</span>
                        </a>
                    </div>

                    <div class="d-flex flex-wrap gap-4 pt-2 small text-secondary">
                        <div>
                            <div class="fw-bold fs-5 text-dark font-editorial">{{ $siteSettings['participant_count'] ?? '48.200+' }}</div>
                            <div>Peserta Reflektif</div>
                        </div>
                        <div class="border-start ps-4" style="border-color: var(--border-strong) !important;">
                            <div class="fw-bold fs-5 text-dark font-editorial">{{ $siteSettings['reports_downloaded'] ?? '31.500+' }}</div>
                            <div>Laporan PDF Diunduh</div>
                        </div>
                        <div class="border-start ps-4" style="border-color: var(--border-strong) !important;">
                            <div class="fw-bold fs-5 text-dark font-editorial">22 Bab</div>
                            <div>Tanpa Paywall</div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="paper-card p-3 p-md-4 text-center position-relative">
                        <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3" style="background-color: var(--violet-soft); color: var(--violet-dark); font-size: 0.82rem; font-weight: 600;">
                            <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}" width="22" height="22" style="display:block;">
                            <span>{{ $siteSettings['site_name'] ?? 'TipeKamu' }} · 16 Tipe Kepribadian</span>
                        </div>
                        <img src="{{ asset('images/hero-editorial.svg') }}" alt="Ilustrasi Laporan Kepribadian TipeKamu" class="img-fluid rounded-4">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 22-Section Report Preview Carousel -->
    <section class="section-spacing section-divider">
        <div class="editorial-container">
            <div class="row align-items-end mb-4 g-3">
                <div class="col-lg-8">
                    <span class="badge-editorial mb-2">Isi Laporan Lengkap</span>
                    <h2 class="h1 mb-2">Gambaran 22 Bagian Laporan Pribadimu</h2>
                    <p class="text-secondary mb-0">Tidak ada halaman yang dikunci. Setelah menyelesaikan tes, seluruh 22 bab dan file PDF terbuka penuh secara gratis.</p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <a href="{{ route('tes.start') }}" class="btn btn-outline-forest btn-sm">Coba &amp; Dapatkan Milikmu</a>
                </div>
            </div>

            <div id="reportPreviewCarousel" class="paper-card p-3 p-md-4 mb-4">
                <div class="d-flex align-items-center justify-content-between mb-3 pb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <span class="small fw-semibold text-secondary">Pratinjau Bab Laporan</span>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small fw-semibold text-dark me-2" data-carousel-counter>1 / {{ $reportSections->count() }}</span>
                        <button type="button" class="carousel-control-btn" data-carousel-prev aria-label="Bab sebelumnya">
                            <i data-lucide="chevron-left" style="width:18px;height:18px;"></i>
                        </button>
                        <button type="button" class="carousel-control-btn" data-carousel-next aria-label="Bab berikutnya">
                            <i data-lucide="chevron-right" style="width:18px;height:18px;"></i>
                        </button>
                    </div>
                </div>

                <div class="report-carousel-viewport">
                    <div class="report-carousel-track">
                        @foreach($reportSections as $sec)
                            @php
                                $previewBody = preg_replace(
                                    ['/\{\{preferred_name\}\}/', '/\{\{type_code\}\}/', '/\{\{nickname\}\}/', '/\{\{family_name\}\}/', '/\{\{work_situation\}\}/', '/\{\{family_context\}\}/', '/\{\{[A-Za-z0-9_]+\}\}/'],
                                    ['Kamu', 'ENFP', 'Pemantik Inspirasi', 'Diplomat', 'Pekerjaan/Studi', 'Keluarga', '...'],
                                    $sec->content_body
                                );
                            @endphp
                            <div class="report-carousel-slide px-1">
                                <div class="soft-surface p-4">
                                    <div class="small fw-bold mb-1" style="color: var(--forest);">BAGIAN {{ $sec->section_number }} DARI 22</div>
                                    <h3 class="h4 mb-2">{{ $sec->section_title }}</h3>
                                    <p class="text-secondary mb-0">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($previewBody), 260) }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- 22 Section Titles Grid -->
            <div class="row g-2">
                @foreach($reportSections as $idx => $sec)
                    <div class="col-md-6 col-lg-4">
                        <button type="button" class="report-nav-item border bg-white bg-opacity-75" data-carousel-jump="{{ $idx }}">
                            <span class="fw-bold" style="color: var(--forest); min-width: 24px;">{{ str_pad((string)$sec->section_number, 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $sec->section_title }}</span>
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section class="section-spacing section-divider">
        <div class="editorial-container">
            <div class="text-center mb-5">
                <span class="badge-editorial mb-2">Cara Kerja</span>
                <h2 class="h1 mb-2">Tiga Langkah Sederhana Tanpa Biaya</h2>
                <p class="text-secondary mb-0">Dirancang agar tenang, fokus, dan langsung memberi manfaat nyata.</p>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="paper-card p-4 h-100">
                        <div class="brand-dot mb-3">
                            <i data-lucide="user-plus" style="width:18px;height:18px;"></i>
                        </div>
                        <div class="small fw-bold text-secondary mb-1">LANGKAH 01</div>
                        <h3 class="h5 mb-2">Daftar Akun Gratis</h3>
                        <p class="text-secondary small mb-0">Buat akun dengan email dan nomor telepon aktif dalam 30 detik agar progres dan arsip laporanmu tersimpan aman.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="paper-card p-4 h-100">
                        <div class="brand-dot mb-3" style="background-color: var(--sage);">
                            <i data-lucide="check-circle" style="width:18px;height:18px;"></i>
                        </div>
                        <div class="small fw-bold text-secondary mb-1">LANGKAH 02</div>
                        <h3 class="h5 mb-2">Jawab 48 Pernyataan</h3>
                        <p class="text-secondary small mb-0">Satu pernyataan per layar dengan skala 5 titik dan tiga checkpoint reflektif setiap 12 pertanyaan.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="paper-card p-4 h-100">
                        <div class="brand-dot mb-3" style="background-color: var(--family-penjelajah);">
                            <i data-lucide="file-down" style="width:18px;height:18px;"></i>
                        </div>
                        <div class="small fw-bold text-secondary mb-1">LANGKAH 03</div>
                        <h3 class="h5 mb-2">Baca &amp; Unduh 22 Bagian</h3>
                        <p class="text-secondary small mb-0">Pahami spektrum empat dimensimu, Compatibility Matrix 16 tipe, dan unduh PDF lengkap 22 halaman gratis.</p>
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
                        <div class="d-flex align-items-center gap-2 mb-2 fw-semibold small" style="color: var(--forest);">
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

                <!-- Sample ENFP Card -->
                @if($sampleType)
                    <div class="col-lg-6">
                        <div class="paper-card p-4 h-100 d-flex flex-column justify-content-between">
                            <div>
                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <span class="badge-editorial family-badge-diplomat border-0">Contoh Kartu Hasil</span>
                                    <span class="fw-bold font-editorial fs-4" style="color: var(--forest);">{{ $sampleType->type_code }}</span>
                                </div>
                                <div class="d-flex align-items-center gap-3 mb-3">
                                    <img src="{{ $sampleType->illustration_url }}" alt="{{ $sampleType->type_code }}" style="width: 92px; height: 92px;" class="flex-shrink-0">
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

    <!-- 4 Personality Families -->
    <section class="section-spacing section-divider">
        <div class="editorial-container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-3">
                <div>
                    <span class="badge-editorial mb-2">Empat Keluarga Besar</span>
                    <h2 class="h1 mb-1">Mengenal 16 Tipe Kepribadian</h2>
                    <p class="text-secondary mb-0">Dikelompokkan berdasarkan cara utama memahami dunia dan menimbang keputusan.</p>
                </div>
                <a href="{{ route('atlas') }}" class="btn btn-outline-forest btn-sm">Buka Atlas Lengkap</a>
            </div>

            @php
                $familyMeta = [
                    'Analis' => ['desc' => 'Pemikir strategis, pencipta sistem, dan penjelajah konsep logis.', 'badge' => 'family-badge-analis'],
                    'Diplomat' => ['desc' => 'Penggerak nilai kemanusiaan, empati mendalam, dan pencari makna.', 'badge' => 'family-badge-diplomat'],
                    'Penjaga' => ['desc' => 'Pilar keandalan, keteraturan praktis, dan penjaga komitmen bersama.', 'badge' => 'family-badge-penjaga'],
                    'Penjelajah' => ['desc' => 'Eksekutor tangkas, seniman momen kini, dan pemecah masalah nyata.', 'badge' => 'family-badge-penjelajah'],
                ];
            @endphp

            <div class="row g-3">
                @foreach($familyMeta as $famName => $meta)
                    @php $famTypes = $families->get($famName, collect()); @endphp
                    <div class="col-md-6 col-lg-3">
                        <div class="paper-card p-4 h-100 d-flex flex-column">
                            <span class="badge-editorial {{ $meta['badge'] }} border-0 align-self-start mb-2">{{ $famName }}</span>
                            <p class="small text-secondary mb-3">{{ $meta['desc'] }}</p>
                            <div class="d-flex flex-wrap gap-2 mt-auto">
                                @foreach($famTypes as $t)
                                    <a href="{{ route('type.show', $t->type_code) }}" class="btn btn-sm btn-outline-forest px-3 py-1" style="font-size:0.82rem;">
                                        {{ $t->type_code }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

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
                                ['Apakah tes dan laporan 22 bagian benar-benar gratis?', 'Ya, 100% gratis tanpa biaya tersembunyi, tanpa paket langganan, dan tanpa bagian laporan yang dikunci.'],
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
                        <p class="mb-4" style="color: rgba(255,255,255,0.88);">
                            Luangkan 8–10 menit untuk menjawab 48 pernyataan dan bawa pulang laporan lengkap 22 bagian serta PDF pribadi secara gratis.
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
