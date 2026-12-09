@extends('layouts.app')

@section('title', 'Atlas 16 Tipe Kepribadian — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))

@section('content')
    <section class="section-spacing pb-3">
        <div class="editorial-container">
            <div class="row align-items-center g-4 mb-4">
                <div class="col-lg-7">
                    <span class="badge-editorial mb-2">Atlas Kepribadian</span>
                    <h1 class="hero-title mb-3">16 Tipe Kepribadian dalam Empat Keluarga Besar</h1>
                    <p class="text-secondary mb-0" style="max-width: 620px;">
                        Setiap tipe menggambarkan kombinasi unik dari sumber energi (E/I), cara menangkap informasi (S/N), dasar keputusan (T/F), dan pola mengatur kehidupan (J/P). Jelajahi profil lengkap setiap tipe secara gratis.
                    </p>
                </div>

                @if($firstQuestion)
                    <div class="col-lg-5">
                        <div class="paper-card p-4" style="border-color: rgba(108,76,241,0.25);">
                            <div class="d-flex align-items-center justify-content-between mb-2">
                                <span class="badge-editorial">Coba Pertanyaan Pertama</span>
                                <span class="small text-secondary">1 / 48</span>
                            </div>
                            <p class="fw-medium mb-3">{{ $firstQuestion->statement_text }}</p>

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
    </section>

    <section class="pb-5">
        <div class="editorial-container">
            @php
                $familyIntros = [
                    'Analis' => 'Mengutamakan ketajaman logika, pemahaman sistemik, dan kemandirian intelektual dalam merancang visi maupun gagasan.',
                    'Diplomat' => 'Digerakkan oleh empati mendalam, nilai kemanusiaan, keaslian diri, serta pencarian makna dalam relasi dan karya.',
                    'Penjaga' => 'Menghargai keandalan nyata, pengalaman teruji, ketertiban kerja, dan tanggung jawab terhadap komunitas maupun keluarga.',
                    'Penjelajah' => 'Tangkas membaca realitas saat ini, menghargai kebebasan aksi, dan lihai beradaptasi secara praktis di lapangan.',
                ];
            @endphp

            @foreach($groupedFamilies as $familyName => $types)
                <div class="mb-5 pt-4 section-divider">
                    <div class="mb-4">
                        <span class="badge-editorial family-badge-{{ strtolower($familyName) }} border-0 mb-2">Keluarga {{ $familyName }}</span>
                        <h2 class="h2 mb-1">{{ $familyName }}</h2>
                        <p class="text-secondary mb-0">{{ $familyIntros[$familyName] ?? '' }}</p>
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
            if (!form) return;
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
        });
    </script>
@endpush
