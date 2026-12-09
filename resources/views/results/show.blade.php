@extends('layouts.app')

@section('title', 'Hasil Tes: ' . $result->result_type_code . ' (' . $type->nickname . ') — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))

@section('content')
    <!-- Celebratory Family-Colored Full-Bleed Result Subhero -->
    <section class="tk-subhero tk-subhero-{{ $type->family_slug }}">
        <div class="focused-container text-center position-relative" style="z-index: 2;">
            <span class="badge-editorial bg-white border-0 mb-2">
                Keluarga {{ $type->family_name }}
            </span>
            <div class="small text-secondary mb-3">Hasil Asesmen Pribadi untuk <strong>{{ $preferredName }}</strong></div>

            <div class="my-3">
                <div class="paper-card p-3 d-inline-block">
                    <img src="{{ $type->illustration_url }}" alt="Ilustrasi {{ $type->type_code }}" class="img-fluid" style="max-width: 185px;">
                </div>
            </div>

            <h1 class="tk-subhero-title mt-3 mb-2">
                <span class="tk-highlight-inline">{{ $type->type_code }}</span> {{ $type->nickname }}
            </h1>
            <p class="text-secondary mb-4" style="max-width: 580px; margin: 0 auto;">{{ $type->short_summary }}</p>

            <!-- Primary Free CTAs -->
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                <a href="{{ route('laporan.show', $session) }}" class="btn btn-hero-white">
                    <i data-lucide="book-open" style="width:17px;height:17px;"></i>
                    <span>Baca Laporan Lengkap 22 Bagian</span>
                </a>
                <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach">
                    <i data-lucide="download" style="width:17px;height:17px;"></i>
                    <span>Unduh PDF Gratis</span>
                </a>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="focused-container">
            <div class="paper-card p-4 p-md-5 mb-4">
                <!-- Four Dimension Spectrum Bars -->
                <div class="mb-4">
                    <h2 class="h4 mb-3">Spektrum Empat Dimensimu</h2>
                    <x-spectrum-bars :axes="$axes" />

                    @if(count($flexibleAxes) > 0)
                        <div class="soft-surface p-3 mt-3 small" style="background-color: var(--sunshine-soft); border-color: rgba(255, 201, 60, 0.5); color: var(--sunshine-dark);">
                            <strong>Catatan Zona Fleksibel ({{ implode(', ', $flexibleAxes) }}):</strong>
                            Dimensi ini berada dekat titik tengah (selisih di bawah atau sama dengan ambang fleksibel), sehingga kecenderungannya dapat berubah menyesuaikan konteks pekerjaan, keluarga, atau energi harianmu.
                        </div>
                    @endif
                </div>

                <!-- Highlight 2 Strengths + 1 Blindspot -->
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="soft-surface p-3 h-100">
                            <div class="small fw-bold mb-2 d-flex align-items-center gap-2" style="color: var(--mint-dark);">
                                <i data-lucide="award" style="width:16px;height:16px;"></i>
                                <span>Dua Kekuatan Utama</span>
                            </div>
                            @foreach(array_slice($type->strengths_json ?? [], 0, 2) as $strength)
                                <div class="mb-2 last-mb-0">
                                    <div class="fw-semibold small">{{ $strength['title'] ?? '' }}</div>
                                    <div class="small text-secondary">{{ $strength['desc'] ?? '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="soft-surface p-3 h-100">
                            <div class="small fw-bold mb-2 d-flex align-items-center gap-2" style="color: var(--coral-dark);">
                                <i data-lucide="lightbulb" style="width:16px;height:16px;"></i>
                                <span>Satu Hal yang Perlu Diperhatikan</span>
                            </div>
                            @php $firstBlindspot = ($type->blindspots_json ?? [])[0] ?? null; @endphp
                            @if($firstBlindspot)
                                <div class="fw-semibold small">{{ $firstBlindspot['title'] ?? '' }}</div>
                                <div class="small text-secondary">{{ $firstBlindspot['desc'] ?? '' }}</div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center small text-secondary">
                <a href="{{ route('dashboard') }}" class="text-secondary">&larr; Kembali ke Dashboard</a>
                <span class="mx-2">&middot;</span>
                <span>{{ $siteSettings['disclaimer_text'] ?? 'Hasil bersifat reflektif dan non-klinis.' }}</span>
            </div>
        </div>
    </section>
@endsection
