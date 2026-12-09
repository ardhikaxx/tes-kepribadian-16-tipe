@extends('layouts.app')

@section('title', 'Dashboard Saya — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))

@section('content')
    <section class="section-spacing">
        <div class="editorial-container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <span class="badge-editorial mb-2">Ruang Pribadi</span>
                    <h1 class="h2 mb-1">Halo, {{ $user->name }}</h1>
                    <p class="text-secondary mb-0">Kelola sesi tes yang sedang berjalan serta arsip laporan lengkap 22 bagianmu.</p>
                </div>
                <a href="{{ route('tes.start') }}" class="btn btn-forest">
                    <i data-lucide="plus-circle" style="width:17px;height:17px;"></i>
                    <span>{{ $activeSession ? 'Kelola Sesi Tes' : 'Mulai Tes Baru' }}</span>
                </a>
            </div>

            @if($activeSession)
                @php
                    $answered = $activeSession->answers_count ?? 0;
                    $pct = $totalQuestions > 0 ? round(($answered / $totalQuestions) * 100) : 0;
                @endphp
                <div class="paper-card p-4 mb-4" style="border-color: rgba(108,76,241,0.28); background-color: var(--violet-soft);">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-8">
                            <span class="badge-editorial mb-2">Tes Sedang Berlangsung</span>
                            <h2 class="h4 mb-1">Kamu memiliki sesi kuis yang belum selesai</h2>
                            <p class="small text-secondary mb-2">Progres tersimpan: <strong>{{ $answered }} dari {{ $totalQuestions }} pernyataan</strong> ({{ $pct }}%). Dimulai {{ $activeSession->started_at?->diffForHumans() }}.</p>
                            <div class="quiz-progress-track" style="max-width: 420px;">
                                <div class="quiz-progress-fill" style="width: {{ $pct }}%;"></div>
                            </div>
                        </div>
                        <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                            <a href="{{ route('tes.quiz', $activeSession) }}" class="btn btn-forest btn-sm">
                                <span>Lanjutkan Kuis</span>
                                <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </a>
                            <form method="POST" action="{{ route('tes.restart') }}" data-confirm="Memulai ulang hanya akan mengganti sesi yang belum selesai ini. Riwayat tes yang sudah selesai tetap aman. Lanjutkan?" data-confirm-title="Mulai Tes Baru?" data-confirm-button="Ya, Mulai Ulang">
                                @csrf
                                <button type="submit" class="btn btn-outline-forest btn-sm">Mulai Ulang</button>
                            </form>
                        </div>
                    </div>
                </div>
            @endif

            <div class="paper-card p-4">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <h2 class="h4 mb-0">Riwayat Hasil Tes</h2>
                    <span class="small text-secondary">{{ $results->total() }} riwayat tersimpan</span>
                </div>

                @if($results->isEmpty())
                    <div class="soft-surface p-5 text-center">
                        <i data-lucide="compass" style="width:36px;height:36px;color:var(--forest);" class="mb-2"></i>
                        <h3 class="h5 mb-1">Belum ada hasil tes selesai</h3>
                        <p class="small text-secondary mb-3">Selesaikan 48 pernyataan untuk membuka profil kepribadian, laporan 22 bagian, dan unduhan PDF gratis.</p>
                        <a href="{{ route('tes.start') }}" class="btn btn-forest btn-sm">Mulai Tes Pertama</a>
                    </div>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($results as $res)
                            @php
                                $type = $res->personalityType;
                                $session = $res->testSession;
                            @endphp
                            <div class="soft-surface p-3 p-md-4">
                                <div class="row align-items-center g-3">
                                    <div class="col-md-6 d-flex align-items-center gap-3">
                                        @if($type)
                                            <img src="{{ $type->illustration_url }}" alt="{{ $res->result_type_code }}" style="width:64px;height:64px;" class="flex-shrink-0">
                                        @endif
                                        <div>
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <span class="fw-bold font-editorial fs-4" style="color: var(--forest);">{{ $res->result_type_code }}</span>
                                                <span class="badge-editorial border-0">{{ $type?->nickname }}</span>
                                            </div>
                                            <div class="small text-secondary">
                                                Selesai pada {{ ($session?->completed_at ?? $res->created_at)?->translatedFormat('d F Y, H:i') }}
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6 d-flex flex-wrap gap-2 justify-content-md-end">
                                        <a href="{{ route('hasil.show', $session) }}" class="btn btn-outline-forest btn-sm">
                                            <i data-lucide="eye" style="width:15px;height:15px;"></i>
                                            <span>Lihat Hasil</span>
                                        </a>
                                        <a href="{{ route('laporan.show', $session) }}" class="btn btn-forest btn-sm">
                                            <i data-lucide="book-open" style="width:15px;height:15px;"></i>
                                            <span>Laporan 22 Bagian</span>
                                        </a>
                                        <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach btn-sm">
                                            <i data-lucide="download" style="width:15px;height:15px;"></i>
                                            <span>PDF Gratis</span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-flex justify-content-center">
                        {{ $results->links() }}
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
