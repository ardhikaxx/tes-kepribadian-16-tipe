@extends('layouts.app')

@section('title', 'Checkpoint Refleksi — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div class="paper-card p-4 p-md-5">
                @php
                    $checkpointNumber = match($step) { 15 => 1, 30 => 2, default => 3 };
                    $dims = $partial['dimensions'] ?? [];
                    $partialCode = $partial['partial_code'] ?? '????';
                @endphp

                <div class="text-center mb-4">
                    <h1 class="h2 mb-2">
                        @if($step === 15)
                            Pembacaan Awal Energi Sosialmu (E / I)
                        @elseif($step === 30)
                            Dua Dimensi Awal Mulai Terbaca
                        @else
                            Tiga per Empat Pola Sudah Terbentuk
                        @endif
                    </h1>
                    <div class="small fw-semibold text-secondary mb-1">Checkpoint {{ $checkpointNumber }} &middot; {{ $step }}/60 Pasang Pernyataan</div>
                    <p class="small text-secondary mb-0">{{ $instruction }}</p>
                </div>

                <!-- Partial Code Display -->
                <div class="soft-surface p-4 text-center mb-4">
                    <div class="small text-secondary mb-1">Kombinasi Huruf Sementara</div>
                    <div class="font-editorial fw-bold" style="font-size: 2.6rem; letter-spacing: 0.22em; color: var(--forest);">
                        {{ $partialCode }}
                    </div>
                    <div class="small text-muted mt-1">Bukan hasil diagnosis final — masih dapat berubah di sisa pernyataan.</div>
                </div>

                @if($step === 15 && isset($dims['EI']))
                    @php $ei = $dims['EI']; @endphp
                    <div class="mb-4">
                        <x-spectrum-bars :axes="['EI' => $ei]" />
                        <p class="small text-secondary mt-3">
                            Saat ini kecenderungan energimu mengarah ke <strong>{{ $ei['dominant_label'] }} ({{ $ei['dominant_letter'] }}) sebesar {{ $ei['dominant_percentage'] }}%</strong>.
                        </p>
                    </div>

                    <div class="soft-surface p-4 mb-4">
                        <label for="reflectionSlider" class="form-label fw-semibold mb-2">
                            Refleksi Cepat: Seberapa ini kamu banget? (<span id="reflectionSliderVal">4</span>/5)
                        </label>
                        <input type="range" class="form-range" min="1" max="5" step="1" value="4" id="reflectionSlider">
                        <div class="d-flex justify-content-between small text-muted mt-1">
                            <span>Kurang cocok</span>
                            <span>Cukup sesuai</span>
                            <span>Ini aku banget!</span>
                        </div>
                    </div>
                @elseif($step === 30)
                    <div class="mb-4">
                        <x-spectrum-bars :axes="collect($dims)->only(['EI', 'SN'])->toArray()" />
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="soft-surface p-3 h-100">
                                <div class="fw-bold small mb-1" style="color: var(--forest);">Preview Karier</div>
                                <p class="small text-secondary mb-0">Dua dimensi awalmu memberi petunjuk jenis lingkungan kerja dan gaya belajar yang paling hemat energi.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="soft-surface p-3 h-100">
                                <div class="fw-bold small mb-1" style="color: var(--forest);">Preview Hubungan</div>
                                <p class="small text-secondary mb-0">Memetakan seberapa banyak ruang obrolan vs keheningan serta diskusi ide vs detail praktis.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="soft-surface p-3 h-100">
                                <div class="fw-bold small mb-1" style="color: var(--forest);">Preview Keluarga</div>
                                <p class="small text-secondary mb-0">Membantu menjelaskan kebiasaan istirahat dan cara menyerap informasi bersama keluarga.</p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="mb-4">
                        <x-spectrum-bars :axes="collect($dims)->only(['EI', 'SN', 'TF'])->toArray()" />
                        <div class="soft-surface p-3 mt-3 small text-secondary d-flex align-items-center gap-2">
                            <i data-lucide="help-circle" style="width:18px;height:18px;color:var(--forest);flex-shrink:0;"></i>
                            <span>Satu huruf terakhir (<strong>J / P</strong>) masih bertanda tanya dan akan ditentukan oleh 15 pasang pernyataan penutup berikutnya!</span>
                        </div>
                    </div>
                @endif

                <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-stretch align-items-sm-center gap-2">
                    <a href="{{ route('tes.quiz', ['testSession' => $session, 'q' => $step]) }}" class="btn btn-outline-forest btn-sm">
                        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i>
                        <span>Ubah Jawaban</span>
                    </a>
                    <a href="{{ $continueUrl }}" class="btn btn-forest">
                        <span>Lanjut ke Pernyataan {{ $step + 1 }}</span>
                        <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const slider = document.getElementById('reflectionSlider');
            const valEl = document.getElementById('reflectionSliderVal');
            if (slider && valEl) {
                slider.addEventListener('input', function () {
                    valEl.textContent = slider.value;
                });
            }
        });
    </script>
@endpush
