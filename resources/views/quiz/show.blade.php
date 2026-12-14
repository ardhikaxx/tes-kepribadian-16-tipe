@extends('layouts.app')

@section('title', 'Kuis ' . $totalQuestions . ' Pasang Pernyataan — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div id="quizApp"
                 class="paper-card p-4 p-md-5"
                 data-questions='@json($questions)'
                 data-answers='@json($existingAnswers)'
                 data-start-index="{{ $startIndex }}"
                 data-session-uuid="{{ $session->session_uuid }}"
                 data-answer-url="{{ route('tes.answer', $session) }}"
                 data-context-url="{{ route('tes.konteks', $session) }}">

                <!-- Top Progress -->
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span id="quizQuestionNumber" class="small fw-bold" style="color: var(--forest);">
                            Soal {{ $startIndex + 1 }} dari {{ $totalQuestions }}
                        </span>
                        <span id="quizGroupBadge" class="badge rounded-pill px-2 py-1" style="background-color: var(--violet-soft); color: var(--violet-dark); font-size: 0.72rem; font-weight: 700;">
                            Kelompok 1 · E / I
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span id="quizSavingStatus" class="small text-secondary d-none">Menyimpan...</span>
                        <span id="quizProgressPercent" class="small text-secondary">0% selesai</span>
                    </div>
                </div>

                <div class="quiz-progress-track mb-4">
                    <div id="quizProgressBar" class="quiz-progress-fill" style="width: 0%;"></div>
                </div>

                <!-- Statement Pair Stage -->
                <div id="quizStage" class="quiz-question-stage py-2 py-md-3">
                    <p class="text-center small text-secondary mb-3">
                        Pilih salah satu pernyataan (<strong>A</strong> atau <strong>B</strong>) yang paling sesuai menggambarkan dirimu saat ini:
                    </p>

                    @php
                        $currentQ = $questions[$startIndex] ?? null;
                    @endphp

                    <x-ab-choice
                        mode="js"
                        :statementA="$currentQ?->statement_a ?? ''"
                        :statementB="$currentQ?->statement_b ?? ''"
                    />
                </div>

                <!-- Navigation Footer -->
                <div class="d-flex justify-content-between align-items-center pt-4 mt-4 border-top" style="border-color: var(--border-subtle) !important;">
                    <button type="button" id="quizPrevBtn" class="btn btn-outline-forest btn-sm">
                        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i>
                        <span>Sebelumnya</span>
                    </button>

                    <span class="small text-muted d-none d-sm-inline">Progres tersimpan otomatis</span>

                    <button type="button" id="quizNextBtn" class="btn btn-forest btn-sm">
                        <span>Berikutnya</span>
                        <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                    </button>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ \App\Support\PublicAsset::url('js/tipekamu-mbti.js') }}"></script>
    <script src="{{ \App\Support\PublicAsset::url('js/quiz.js') }}"></script>
@endpush
