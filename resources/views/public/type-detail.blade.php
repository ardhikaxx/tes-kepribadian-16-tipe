@extends('layouts.app')

@section('title', 'Kepribadian ' . $type->type_code . ' (' . $type->nickname . '): Karakter, Kelebihan & Kecocokan — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('meta_description', 'Mengenal tipe kepribadian ' . $type->type_code . ' (' . $type->nickname . ') dari keluarga ' . $type->family_name . ': sifat utama, kekuatan, titik buta, dan dinamika kecocokan. ' . $type->short_summary)
@section('meta_keywords', 'kepribadian ' . strtolower($type->type_code) . ', tipe ' . strtolower($type->type_code) . ', sifat ' . strtolower($type->type_code) . ', kelebihan kekurangan ' . strtolower($type->type_code) . ', kecocokan ' . strtolower($type->type_code) . ', ' . strtolower($type->nickname) . ', keluarga ' . strtolower($type->family_name))
@section('canonical', route('type.show', $type->type_code))
@section('og_type', 'article')
@section('og_image', $type->illustration_url)

@php
    $allTypesByCode = $allTypes->keyBy('type_code');
    $topCompatible = ($compatibilities ?? collect())
        ->where('compatibility_level', 'Sangat Selaras')
        ->where('partner_type_code', '!=', $type->type_code)
        ->values();
    if ($topCompatible->isEmpty()) {
        $topCompatible = ($compatibilities ?? collect())->take(4);
    }
    $topCompatibleNames = $topCompatible
        ->map(function ($c) use ($allTypesByCode): string {
            $p = $allTypesByCode->get($c->partner_type_code);
            return $c->partner_type_code . ($p ? ' (' . $p->nickname . ')' : '');
        })
        ->implode(', ');
@endphp

@push('schema')
    @php
        $strengthNames = collect($type->strengths_json ?? [])->pluck('title')->filter()->implode(', ');
        $blindspotNames = collect($type->blindspots_json ?? [])->pluck('title')->filter()->implode(', ');
        $typeSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Article',
                    'headline' => 'Kepribadian ' . $type->type_code . ' (' . $type->nickname . ') — Karakter, Kekuatan & Kecocokan',
                    'description' => $type->short_summary,
                    'image' => [
                        '@type' => 'ImageObject',
                        'url' => $type->illustration_url,
                        'width' => 688,
                        'height' => 757,
                    ],
                    'url' => route('type.show', $type->type_code),
                    'inLanguage' => 'id-ID',
                    'keywords' => 'kepribadian ' . $type->type_code . ', ' . $type->nickname . ', keluarga ' . $type->family_name . ', 16 tipe kepribadian',
                    'datePublished' => ($type->created_at ?? now())->toIso8601String(),
                    'dateModified' => ($type->updated_at ?? now())->toIso8601String(),
                    'author' => ['@id' => url('/') . '#organization'],
                    'publisher' => ['@id' => url('/') . '#organization'],
                    'isPartOf' => ['@id' => url('/') . '#website'],
                    'mainEntityOfPage' => [
                        '@type' => 'WebPage',
                        '@id' => route('type.show', $type->type_code),
                    ],
                ],
                [
                    '@type' => 'FAQPage',
                    'mainEntity' => array_values(array_filter([
                        [
                            '@type' => 'Question',
                            'name' => 'Apa itu tipe kepribadian ' . $type->type_code . ' (' . $type->nickname . ')?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => $type->type_code . ' (' . $type->nickname . ') merupakan salah satu dari 16 tipe kepribadian yang berada di keluarga ' . $type->family_name . '. ' . $type->short_summary,
                            ],
                        ],
                        $strengthNames !== '' ? [
                            '@type' => 'Question',
                            'name' => 'Apa saja kekuatan utama tipe kepribadian ' . $type->type_code . '?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Kekuatan utama ' . $type->type_code . ' antara lain: ' . $strengthNames . '.',
                            ],
                        ] : null,
                        $blindspotNames !== '' ? [
                            '@type' => 'Question',
                            'name' => 'Apa titik buta yang perlu disadari oleh tipe ' . $type->type_code . '?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Beberapa titik buta yang perlu diperhatikan ' . $type->type_code . ' meliputi: ' . $blindspotNames . '.',
                            ],
                        ] : null,
                        $topCompatibleNames !== '' ? [
                            '@type' => 'Question',
                            'name' => 'Tipe kepribadian apa yang paling cocok dengan ' . $type->type_code . '?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Tipe yang cenderung sangat selaras dengan ' . $type->type_code . ' antara lain ' . $topCompatibleNames . ' karena memiliki kesamaan cara memandang dunia sambil saling menyeimbangkan energi.',
                            ],
                        ] : null,
                    ])),
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => '16 Tipe Kepribadian', 'item' => route('atlas')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $type->type_code . ' — ' . $type->nickname, 'item' => route('type.show', $type->type_code)],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($typeSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- Family-Colored Full-Bleed Subhero -->
    <section class="tk-subhero tk-subhero-{{ $type->family_slug }}">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => '16 Tipe Kepribadian', 'url' => route('atlas')],
                ['label' => $type->type_code . ' — ' . $type->nickname],
            ]" />

            <div class="row align-items-center g-4 mt-1">
                <div class="col-md-5 text-center">
                    <img src="{{ $type->illustration_url }}" alt="Ilustrasi kepribadian {{ $type->type_code }} ({{ $type->nickname }}) keluarga {{ $type->family_name }}" width="688" height="757" fetchpriority="high" class="img-fluid rounded-4 shadow-sm" style="max-width: 260px; width: 100%; height: auto;" decoding="async">
                </div>
                <div class="col-md-7">
                    <h1 class="tk-subhero-title mb-2">
                        <span class="tk-highlight-inline">{{ $type->type_code }}</span> {{ $type->nickname }}
                    </h1>
                    <p class="small fw-semibold mb-3" style="color: var(--ink-soft);">Keluarga {{ $type->family_name }} &middot; Kode {{ $type->type_code }}</p>
                    <p class="lead text-secondary mb-4">{{ $type->short_summary }}</p>

                    <div class="d-flex flex-wrap gap-2">
                        @if(auth()->user()?->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-hero-white">
                                <span>Buka Panel Admin</span>
                                <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                            </a>
                        @else
                            <a href="{{ route('tes.start') }}" class="btn btn-hero-white">
                                <span>Ikuti Tes 60 Pasang Pernyataan Gratis</span>
                                <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </a>
                        @endif
                        <a href="{{ route('atlas') }}" class="btn btn-outline-forest">Lihat Tipe Lain</a>
                    </div>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="editorial-container">
            @php
                $letterMeanings = [
                    'E' => ['Ekstrovert', 'Mengisi ulang energi melalui interaksi sosial, diskusi aktif, dan keterlibatan langsung dengan lingkungan luar.'],
                    'I' => ['Introvert', 'Mengisi ulang energi melalui ketenangan pribadi, refleksi batin, dan percakapan mendalam.'],
                    'S' => ['Sensing', 'Memproses informasi lewat fakta konkret, detail indrawi, dan pengalaman nyata yang teruji.'],
                    'N' => ['Intuition', 'Memproses informasi lewat pola konseptual, makna tersirat, dan kemungkinan jangka panjang.'],
                    'T' => ['Thinking', 'Menimbang keputusan berdasarkan konsistensi logika, kriteria objektif, dan efektivitas sistem.'],
                    'F' => ['Feeling', 'Menimbang keputusan berdasarkan nilai kemanusiaan, empati, dan harmoni hubungan.'],
                    'J' => ['Judging', 'Menyukai struktur yang jelas, perencanaan teratur, dan kepastian keputusan yang tuntas.'],
                    'P' => ['Perceiving', 'Menyukai keluwesan ruang gerak, spontanitas, dan menjaga pilihan tetap terbuka untuk penyesuaian.'],
                ];
                $letterColors = ['#6C4CF1', '#2EC4B6', '#FF7A59', '#FFC93C'];
                $letterTexts = ['#FFFFFF', '#1F1B3A', '#1F1B3A', '#1F1B3A'];
            @endphp

            <!-- 4-Letter Breakdown Cards -->
            <div class="row g-3 mb-4">
                @foreach(str_split($type->type_code) as $lIdx => $letter)
                    @php [$lTitle, $lDesc] = $letterMeanings[$letter] ?? [$letter, '']; @endphp
                    <div class="col-sm-6 col-lg-3">
                        <div class="paper-card paper-card-hover p-4 h-100">
                            <div class="d-flex align-items-center gap-3 mb-2">
                                <span class="tk-letter-chip" style="background-color: {{ $letterColors[$lIdx % 4] }}; color: {{ $letterTexts[$lIdx % 4] }};">{{ $letter }}</span>
                                <span class="fw-bold">{{ $lTitle }}</span>
                            </div>
                            <p class="small text-secondary mb-0">{{ $lDesc }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Strengths & Blindspots -->
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="paper-card p-4 h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="tk-kpi-icon" style="background-color: var(--mint-soft); color: var(--mint-dark);">
                                <i data-lucide="award" style="width:20px;height:20px;"></i>
                            </span>
                            <h2 class="h4 mb-0">Kekuatan Utama</h2>
                        </div>
                        <div class="d-flex flex-column gap-3">
                            @foreach(($type->strengths_json ?? []) as $item)
                                <div class="soft-surface p-3">
                                    <div class="fw-bold mb-1" style="color: var(--ink);">{{ $item['title'] ?? '' }}</div>
                                    <div class="small text-secondary">{{ $item['desc'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="paper-card p-4 h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <span class="tk-kpi-icon" style="background-color: var(--sunshine-soft); color: var(--sunshine-dark);">
                                <i data-lucide="lightbulb" style="width:20px;height:20px;"></i>
                            </span>
                            <h2 class="h4 mb-0">Titik Buta yang Perlu Disadari</h2>
                        </div>
                        <div class="d-flex flex-column gap-3">
                            @foreach(($type->blindspots_json ?? []) as $item)
                                <div class="soft-surface p-3">
                                    <div class="fw-bold mb-1" style="color: var(--ink);">{{ $item['title'] ?? '' }}</div>
                                    <div class="small text-secondary">{{ $item['desc'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weekly Experiment & Editorial Content -->
            <div class="paper-card p-4 p-md-5 mb-4">
                <div class="p-4 rounded-4 mb-4" style="background-color: var(--violet-soft); border: 1px solid rgba(108,76,241,0.2);">
                    <div class="d-flex align-items-center gap-2 fw-bold mb-2" style="color: var(--violet-dark);">
                        <i data-lucide="flask-conical" style="width:18px;height:18px;"></i>
                        <span>Eksperimen Mingguan {{ $type->type_code }}</span>
                    </div>
                    <p class="mb-0" style="color: var(--ink);">{{ $type->weekly_experiment }}</p>
                </div>

                <div class="editorial-prose">
                    {!! $type->editorial_content !!}
                </div>

                <div class="mt-4 pt-3 border-top small text-secondary d-flex align-items-start gap-2" style="border-color: var(--border-subtle) !important;">
                    <i data-lucide="info" style="width:18px;height:18px;flex-shrink:0;" class="mt-1"></i>
                    <span>{{ $siteSettings['disclaimer_text'] ?? 'Asesmen kepribadian bersifat edukatif dan reflektif, bukan diagnosis medis atau klinis.' }}</span>
                </div>
            </div>

            <!-- Compatibility Highlight & Matrix -->
            @if(($compatibilities ?? collect())->isNotEmpty())
                <div class="paper-card p-4 p-md-5 mb-4">
                    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4">
                        <div>
                            <span class="badge-editorial mb-2">Dinamika Relasi</span>
                            <h2 class="h3 mb-1">Kecocokan {{ $type->type_code }} dengan Tipe Kepribadian Lain</h2>
                            <p class="small text-secondary mb-0">
                                Tipe yang cenderung sangat selaras dengan {{ $type->type_code }} antara lain <strong>{{ $topCompatibleNames }}</strong>. Klik tipe pasangan untuk membaca profil lengkapnya.
                            </p>
                        </div>
                    </div>

                    <div class="row g-3 mb-4">
                        @foreach($compatibilities->take(4) as $compat)
                            @php
                                $partner = $allTypesByCode->get($compat->partner_type_code);
                                $badgeStyle = match ($compat->compatibility_level) {
                                    'Sangat Selaras' => 'background-color: #D9F5F2; color: #0B5A53;',
                                    'Saling Melengkapi' => 'background-color: #EDE8FE; color: #3B2A8C;',
                                    'Dinamis & Bertumbuh' => 'background-color: #FFF1CC; color: #7A5600;',
                                    default => 'background-color: #FFE2EF; color: #8A1F52;',
                                };
                            @endphp
                            <div class="col-md-6">
                                <a href="{{ route('type.show', $compat->partner_type_code) }}" class="soft-surface p-3 h-100 d-flex flex-column text-decoration-none">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <div>
                                            <span class="fw-bold font-editorial fs-5" style="color: var(--ink);">{{ $compat->partner_type_code }}</span>
                                            @if($partner)
                                                <span class="small text-secondary ms-1">&middot; {{ $partner->nickname }}</span>
                                            @endif
                                        </div>
                                        <span class="badge rounded-pill px-3 py-1 fw-semibold" style="{{ $badgeStyle }}">{{ $compat->compatibility_level }}</span>
                                    </div>
                                    <p class="small text-secondary mb-0">{{ $compat->compatibility_note }}</p>
                                </a>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                        <span class="small text-secondary">Ingin melihat Compatibility Matrix 16 tipe lengkap khusus sesuai skor dimensimu?</span>
                        @if(auth()->user()?->isAdmin())
                            <a href="{{ route('admin.compatibility.index') }}" class="small fw-bold" style="color: var(--violet);">Kelola Compatibility Matrix &rarr;</a>
                        @else
                            <a href="{{ route('tes.start') }}" class="small fw-bold" style="color: var(--violet);">Ikuti Tes Gratis &rarr;</a>
                        @endif
                    </div>
                </div>
            @endif

            <!-- Related & All Types Navigation -->
            <div class="paper-card p-4">
                <h3 class="h5 mb-3">Jelajahi Tipe Lainnya</h3>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($allTypes as $other)
                        <a href="{{ route('type.show', $other->type_code) }}" class="btn btn-sm {{ $other->type_code === $type->type_code ? 'btn-forest' : 'btn-outline-forest' }}">
                            {{ $other->type_code }} · {{ $other->nickname }}
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
