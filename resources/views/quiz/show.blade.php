@extends('layouts.app')

@section('title', 'Kuis 48 Pernyataan — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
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
                    <span id="quizQuestionNumber" class="small fw-bold" style="color: var(--forest);">
                        Pernyataan {{ $startIndex + 1 }} dari {{ $totalQuestions }}
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <span id="quizSavingStatus" class="small text-secondary d-none">Menyimpan...</span>
                        <span id="quizProgressPercent" class="small text-secondary">0% selesai</span>
                    </div>
                </div>

                <div class="quiz-progress-track mb-4">
                    <div id="quizProgressBar" class="quiz-progress-fill" style="width: 0%;"></div>
                </div>

                <!-- Statement Stage -->
                <div id="quizStage" class="quiz-question-stage py-3 py-md-4">
                    <p id="quizStatementText" class="font-editorial text-center mb-5" style="font-size: clamp(1.3rem, 2.5vw, 1.7rem); line-height: 1.45; min-height: 92px;">
                        {{ $questions[$startIndex]->statement_text ?? '' }}
                    </p>

                    <x-likert-scale mode="js" />
                </div>

                <!-- Navigation Footer -->
                <div class="d-flex justify-content-between align-items-center pt-4 mt-3 border-top" style="border-color: var(--border-subtle) !important;">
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
    <script src="{{ asset('js/quiz.js') }}"></script>
@endpush
