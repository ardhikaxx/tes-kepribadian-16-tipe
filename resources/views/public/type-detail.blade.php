@extends('layouts.app')

@section('title', $type->type_code . ' (' . $type->nickname . ') — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))

@section('content')
    <section class="section-spacing">
        <div class="editorial-container">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => '16 Tipe Kepribadian', 'url' => route('atlas')],
                ['label' => $type->type_code . ' — ' . $type->nickname],
            ]" />

            <div class="paper-card p-4 p-md-5 mb-4">
                <div class="row align-items-center g-4">
                    <div class="col-md-4 text-center">
                        <img src="{{ $type->illustration_url }}" alt="Ilustrasi {{ $type->type_code }}" class="img-fluid" style="max-width: 220px;">
                    </div>
                    <div class="col-md-8">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge-editorial family-badge-{{ $type->family_slug }} border-0">Keluarga {{ $type->family_name }}</span>
                            <span class="badge-editorial">Kode Tipe: {{ $type->type_code }}</span>
                        </div>
                        <h1 class="hero-title mb-2">{{ $type->type_code }} — {{ $type->nickname }}</h1>
                        <p class="lead text-secondary mb-4">{{ $type->short_summary }}</p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('tes.start') }}" class="btn btn-forest">
                                <span>Ikuti Tes 48 Pernyataan Gratis</span>
                                <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </a>
                            <a href="{{ route('atlas') }}" class="btn btn-outline-forest">Lihat Tipe Lain</a>
                        </div>
                    </div>
                </div>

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
                @endphp

                <div class="row g-3 mt-4 pt-4 border-top" style="border-color: var(--border-subtle) !important;">
                    @foreach(str_split($type->type_code) as $letter)
                        @php [$lTitle, $lDesc] = $letterMeanings[$letter] ?? [$letter, '']; @endphp
                        <div class="col-sm-6 col-lg-3">
                            <div class="soft-surface p-3 h-100">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <span class="fw-bold font-editorial fs-4" style="color: var(--forest);">{{ $letter }}</span>
                                    <span class="fw-semibold small">{{ $lTitle }}</span>
                                </div>
                                <p class="small text-secondary mb-0">{{ $lDesc }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Strengths & Blindspots -->
            <div class="row g-4 mb-4">
                <div class="col-lg-6">
                    <div class="paper-card p-4 h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i data-lucide="award" style="width:20px;height:20px;color:var(--forest);"></i>
                            <h2 class="h4 mb-0">Kekuatan Utama</h2>
                        </div>
                        <div class="d-flex flex-column gap-3">
                            @foreach(($type->strengths_json ?? []) as $item)
                                <div class="soft-surface p-3">
                                    <div class="fw-semibold mb-1">{{ $item['title'] ?? '' }}</div>
                                    <div class="small text-secondary">{{ $item['desc'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="paper-card p-4 h-100">
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <i data-lucide="alert-circle" style="width:20px;height:20px;color:var(--family-penjelajah);"></i>
                            <h2 class="h4 mb-0">Titik Buta yang Perlu Disadari</h2>
                        </div>
                        <div class="d-flex flex-column gap-3">
                            @foreach(($type->blindspots_json ?? []) as $item)
                                <div class="soft-surface p-3">
                                    <div class="fw-semibold mb-1">{{ $item['title'] ?? '' }}</div>
                                    <div class="small text-secondary">{{ $item['desc'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weekly Experiment & Editorial Content -->
            <div class="paper-card p-4 p-md-5 mb-4">
                <div class="soft-surface p-4 mb-4" style="background-color: var(--violet-soft); border-color: rgba(108,76,241,0.22);">
                    <div class="d-flex align-items-center gap-2 fw-bold mb-2" style="color: var(--forest);">
                        <i data-lucide="flask-conical" style="width:18px;height:18px;"></i>
                        <span>Eksperimen Mingguan {{ $type->type_code }}</span>
                    </div>
                    <p class="mb-0">{{ $type->weekly_experiment }}</p>
                </div>

                <div class="editorial-prose">
                    {!! $type->editorial_content !!}
                </div>

                <div class="mt-4 pt-3 border-top small text-secondary d-flex align-items-start gap-2" style="border-color: var(--border-subtle) !important;">
                    <i data-lucide="info" style="width:18px;height:18px;flex-shrink:0;" class="mt-1"></i>
                    <span>{{ $siteSettings['disclaimer_text'] ?? 'Asesmen kepribadian bersifat edukatif dan reflektif, bukan diagnosis medis atau klinis.' }}</span>
                </div>
            </div>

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
