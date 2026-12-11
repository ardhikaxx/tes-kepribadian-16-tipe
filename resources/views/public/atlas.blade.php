@extends('layouts.app')

@section('title', '16 Tipe Kepribadian: Analis, Diplomat, Penjaga & Penjelajah — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('meta_description', 'Jelajahi profil lengkap 16 tipe kepribadian (INTJ, INTP, ENTJ, ENTP, INFJ, INFP, ENFJ, ENFP, ISTJ, ISFJ, ESTJ, ESFJ, ISTP, ISFP, ESTP, ESFP) beserta kekuatan dan kecocokannya.')
@section('meta_keywords', '16 tipe kepribadian, atlas kepribadian, analis, diplomat, penjaga, penjelajah, intj, intp, entj, entp, infj, infp, enfj, enfp, istj, isfj, estj, esfj, istp, isfp, estp, esfp')
@section('canonical', route('atlas'))

@push('schema')
    @php
        $atlasItems = [];
        $pos = 1;
        foreach ($groupedFamilies as $familyTypes) {
            foreach ($familyTypes as $t) {
                $atlasItems[] = [
                    '@type' => 'ListItem',
                    'position' => $pos++,
                    'name' => $t->type_code . ' — ' . $t->nickname,
                    'url' => route('type.show', $t->type_code),
                ];
            }
        }
        $atlasSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'CollectionPage',
                    'name' => 'Atlas 16 Tipe Kepribadian — ' . ($siteSettings['site_name'] ?? 'TipeKamu'),
                    'url' => route('atlas'),
                    'description' => 'Daftar lengkap 16 tipe kepribadian dalam empat keluarga besar: Analis, Diplomat, Penjaga, dan Penjelajah.',
                    'mainEntity' => [
                        '@type' => 'ItemList',
                        'itemListElement' => $atlasItems,
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Atlas 16 Tipe Kepribadian', 'item' => route('atlas')],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($atlasSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- Full-Bleed TipeKamu Subhero -->
    <section class="tk-subhero tk-subhero-analis">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="row align-items-center g-4">
                <div class="col-lg-7">
                    <h1 class="tk-subhero-title mb-3">
                        Jelajahi <span class="tk-highlight-inline">16 Tipe</span> dalam Empat Keluarga Besar
                    </h1>
                    <p class="lead text-secondary mb-4" style="max-width: 600px; font-size: 1.04rem;">
                        Setiap tipe menggambarkan kombinasi unik dari sumber energi (E/I), cara menangkap informasi (S/N), dasar keputusan (T/F), dan pola mengatur kehidupan (J/P).
                    </p>

                    <!-- Interactive GSAP Family Filter Pills -->
                    <div class="d-flex flex-wrap gap-2" data-atlas-filters>
                        <button type="button" class="tk-filter-pill active" data-family-filter="all">Semua (16)</button>
                        <button type="button" class="tk-filter-pill" data-family-filter="analis">Analis</button>
                        <button type="button" class="tk-filter-pill" data-family-filter="diplomat">Diplomat</button>
                        <button type="button" class="tk-filter-pill" data-family-filter="penjaga">Penjaga</button>
                        <button type="button" class="tk-filter-pill" data-family-filter="penjelajah">Penjelajah</button>
                    </div>
                </div>

                @if($firstQuestion)
                    <div class="col-lg-5">
                        <div class="paper-card p-4">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge-editorial">Coba Pertanyaan Pertama</span>
                                <span class="small fw-bold" style="color: var(--violet);">1 / 48</span>
                            </div>
                            <p class="fw-semibold mb-3" style="color: var(--ink);">{{ $firstQuestion->statement_text }}</p>

                            <form method="POST" action="{{ route('atlas.preview') }}" id="atlasFirstQuestionForm">
                                @csrf
                                <input type="hidden" name="question_id" value="{{ $firstQuestion->id }}">
                                <x-likert-scale mode="form" name="answer_value" :selected="$selectedPreviewAnswer" />
                                <button type="submit" class="btn btn-forest w-100 mt-3">
                                    <span>Simpan &amp; Lanjutkan Tes Gratis</span>
                                    <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="editorial-container">
            @php
                $familyIntros = [
                    'Analis' => ['desc' => 'Mengutamakan ketajaman logika, pemahaman sistemik, dan kemandirian intelektual dalam merancang visi maupun gagasan.', 'num' => '01'],
                    'Diplomat' => ['desc' => 'Digerakkan oleh empati mendalam, nilai kemanusiaan, keaslian diri, serta pencarian makna dalam relasi dan karya.', 'num' => '02'],
                    'Penjaga' => ['desc' => 'Menghargai keandalan nyata, pengalaman teruji, ketertiban kerja, dan tanggung jawab terhadap komunitas maupun keluarga.', 'num' => '03'],
                    'Penjelajah' => ['desc' => 'Tangkas membaca realitas saat ini, menghargai kebebasan aksi, dan lihai beradaptasi secara praktis di lapangan.', 'num' => '04'],
                ];
            @endphp

            @foreach($groupedFamilies as $familyName => $types)
                @php
                    $famSlug = strtolower($familyName);
                    $famInfo = $familyIntros[$familyName] ?? ['desc' => '', 'num' => ''];
                @endphp
                <div class="mb-5 pt-3 tk-atlas-family-group" data-family-group="{{ $famSlug }}">
                    <div class="d-flex flex-column flex-md-row align-items-md-end justify-content-between gap-2 mb-4 pb-3 border-bottom" style="border-color: var(--border-subtle) !important;">
                        <div>
                            <span class="badge-editorial family-badge-{{ $famSlug }} border-0 mb-2">Keluarga {{ $familyName }} · {{ $famInfo['num'] }}</span>
                            <h2 class="h2 mb-1">{{ $familyName }}</h2>
                            <p class="text-secondary mb-0" style="max-width: 680px;">{{ $famInfo['desc'] }}</p>
                        </div>
                        <span class="small fw-semibold text-secondary">4 Tipe Kepribadian</span>
                    </div>

                    <div class="row g-4">
                        @foreach($types as $type)
                            <div class="col-sm-6 col-lg-3">
                                <x-type-card :type="$type" />
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('atlasFirstQuestionForm');
            if (form) {
                const labels = form.querySelectorAll('.likert-option-btn');
                labels.forEach(function (lbl) {
                    lbl.addEventListener('click', function () {
                        labels.forEach(l => {
                            l.classList.remove('is-selected');
                            const ic = l.querySelector('[data-lucide="check"]');
                            if (ic) ic.classList.add('d-none');
                        });
                        lbl.classList.add('is-selected');
                        const input = lbl.querySelector('input[type="radio"]');
                        if (input) input.checked = true;
                        const ic = lbl.querySelector('[data-lucide="check"]');
                        if (ic) ic.classList.remove('d-none');
                    });
                });
            }

            // Interactive GSAP Family Filter
            const filterBtns = document.querySelectorAll('[data-family-filter]');
            const groups = document.querySelectorAll('[data-family-group]');
            filterBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const target = btn.getAttribute('data-family-filter');
                    filterBtns.forEach(b => b.classList.toggle('active', b === btn));

                    groups.forEach(function (grp) {
                        const match = target === 'all' || grp.getAttribute('data-family-group') === target;
                        grp.classList.toggle('d-none', !match);
                        if (match && window.gsap) {
                            window.gsap.fromTo(
                                grp.querySelectorAll('.paper-card'),
                                { y: 24, scale: 0.95, opacity: 0 },
                                { y: 0, scale: 1, opacity: 1, duration: 0.48, stagger: 0.06, ease: 'power3.out', clearProps: 'transform,opacity' }
                            );
                        }
                    });

                    if (window.ScrollTrigger) {
                        window.ScrollTrigger.refresh();
                    }
                });
            });
        });
    </script>
@endpush
