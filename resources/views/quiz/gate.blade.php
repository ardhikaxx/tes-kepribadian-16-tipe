@extends('layouts.app')

@section('title', 'Gerbang Tes Kepribadian — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div class="paper-card p-4 p-md-5 text-center">
                @php
                    $answered = $activeSession->answers_count ?? 0;
                    $pct = $totalQuestions > 0 ? round(($answered / $totalQuestions) * 100) : 0;
                @endphp

                <span class="badge-editorial mb-3">Sesi Tes Aktif Ditemukan</span>
                <h1 class="tk-subhero-title mb-2" style="font-size: clamp(1.7rem, 3.2vw, 2.35rem);">
                    Lanjutkan <span class="tk-highlight-inline">Perjalanan</span> Tesmu?
                </h1>
                <p class="text-secondary mb-4">
                    Anda memiliki sesi tes yang sudah terisi <strong>{{ $answered }} dari {{ $totalQuestions }} pernyataan</strong> ({{ $pct }}%). Pilih untuk melanjutkan dari titik terakhir atau memulai sesi baru dari awal.
                </p>

                <div class="quiz-progress-track mx-auto mb-4" style="max-width: 420px;">
                    <div class="quiz-progress-fill" style="width: {{ $pct }}%;"></div>
                </div>

                <div class="d-flex flex-column flex-sm-row justify-content-center gap-3">
                    <a href="{{ route('tes.quiz', $activeSession) }}" class="btn btn-forest">
                        <span>Lanjutkan Kuis ({{ $answered }}/{{ $totalQuestions }})</span>
                        <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                    </a>

                    <form method="POST" action="{{ route('tes.restart') }}" data-confirm="Apakah Anda yakin ingin memulai ulang? Sesi yang sedang berlangsung akan diganti dengan sesi baru, sedangkan riwayat tes yang sudah selesai tetap terjaga." data-confirm-title="Mulai Ulang Kuis?" data-confirm-button="Ya, Mulai Baru">
                        @csrf
                        <button type="submit" class="btn btn-outline-forest w-100">
                            <i data-lucide="rotate-ccw" style="width:16px;height:16px;"></i>
                            <span>Mulai Ulang</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
