@extends('layouts.app')

@section('title', 'Menyusun Analisis Kepribadian — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div class="paper-card p-4 p-md-5 text-center"
                 id="analysisStage"
                 data-process-url="{{ $processUrl }}"
                 data-result-url="{{ $resultUrl }}">

                <div class="brand-dot mx-auto mb-3" style="width:52px;height:52px;">
                    <i data-lucide="cpu" style="width:24px;height:24px;"></i>
                </div>

                <h1 class="h2 mb-2">Menyusun Peta Kepribadianmu</h1>
                <p class="small text-secondary mb-4">
                    Server kami sedang menghitung skor 60 pasang pernyataan, menentukan proporsi empat dimensi, serta merangkai arsip 30 bagian laporan pribadimu.
                </p>

                <div class="row g-3 text-start mb-4">
                    @foreach([
                        'EI' => 'Energi & Interaksi (E / I)',
                        'SN' => 'Cara Memproses Informasi (S / N)',
                        'TF' => 'Dasar Pengambilan Keputusan (T / F)',
                        'JP' => 'Pola Struktur & Waktu (J / P)',
                    ] as $code => $label)
                        <div class="col-sm-6">
                            <div class="dimension-pulse-card" data-dim-card="{{ $code }}">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <span class="fw-bold small">{{ $code }}</span>
                                    <span class="small text-secondary" data-dim-status>Menghitung...</span>
                                </div>
                                <div class="small text-secondary">{{ $label }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="analysisFallbackBox" class="d-none">
                    <form method="POST" action="{{ $processUrl }}">
                        @csrf
                        <button type="submit" class="btn btn-forest">Tampilkan Hasil Sekarang</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stage = document.getElementById('analysisStage');
            if (!stage) return;

            const processUrl = stage.dataset.processUrl;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const cards = ['EI', 'SN', 'TF', 'JP'];

            cards.forEach(function (code, idx) {
                setTimeout(function () {
                    const card = stage.querySelector('[data-dim-card="' + code + '"]');
                    if (card) {
                        card.classList.add('is-ready');
                        const st = card.querySelector('[data-dim-status]');
                        if (st) st.textContent = 'Selesai';
                    }
                }, 380 * (idx + 1));
            });

            const minDelay = new Promise(resolve => setTimeout(resolve, 1800));
            const serverCall = fetch(processUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                },
                body: JSON.stringify({})
            }).then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            });

            Promise.all([minDelay, serverCall])
                .then(function ([, data]) {
                    if (data.ok && data.redirect_url) {
                        window.location.href = data.redirect_url;
                    } else {
                        throw new Error('Invalid response');
                    }
                })
                .catch(function () {
                    const fallback = document.getElementById('analysisFallbackBox');
                    if (fallback) fallback.classList.remove('d-none');
                });
        });
    </script>
@endpush
