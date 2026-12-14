@extends('layouts.app')

@section('title', 'Dashboard Saya — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <!-- Full-Bleed Greeting Subhero -->
    <section class="tk-subhero tk-subhero-analis">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
                <div>
                    <h1 class="tk-subhero-title mb-1">Halo, <span class="tk-highlight-inline">{{ $user->name }}</span></h1>
                    <p class="text-secondary mb-0">Kelola sesi tes yang sedang berjalan serta arsip laporan lengkap 30 bagianmu.</p>
                </div>
                <a href="{{ route('tes.start') }}" class="btn btn-hero-white flex-shrink-0">
                    <i data-lucide="plus-circle" style="width:17px;height:17px;"></i>
                    <span>{{ $activeSession ? 'Kelola Sesi Tes' : 'Mulai Tes Baru' }}</span>
                </a>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="editorial-container">
            <!-- Quick KPI Accent Row -->
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <div class="tk-kpi-tile d-flex align-items-center gap-3">
                        <span class="tk-kpi-icon" style="background-color: var(--violet-soft); color: var(--violet-dark);">
                            <i data-lucide="award" style="width:20px;height:20px;"></i>
                        </span>
                        <div>
                            <div class="small text-secondary">Total Riwayat Tes</div>
                            <div class="h3 mb-0 fw-bold">{{ $results->total() }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tk-kpi-tile d-flex align-items-center gap-3">
                        <span class="tk-kpi-icon" style="background-color: var(--mint-soft); color: var(--mint-dark);">
                            <i data-lucide="activity" style="width:20px;height:20px;"></i>
                        </span>
                        <div>
                            <div class="small text-secondary">Status Sesi Aktif</div>
                            <div class="h5 mb-0 fw-bold">{{ $activeSession ? 'Sedang Berjalan' : 'Siap Mulai Baru' }}</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="tk-kpi-tile d-flex align-items-center gap-3">
                        <span class="tk-kpi-icon" style="background-color: var(--sunshine-soft); color: var(--sunshine-dark);">
                            <i data-lucide="book-open" style="width:20px;height:20px;"></i>
                        </span>
                        <div>
                            <div class="small text-secondary">Laporan 30 Bagian &amp; PDF</div>
                            <div class="h5 mb-0 fw-bold">Tersedia di Arsip</div>
                        </div>
                    </div>
                </div>
            </div>

            @if($activeSession)
                @php
                    $answered = $activeSession->answers_count ?? 0;
                    $pct = $totalQuestions > 0 ? round(($answered / $totalQuestions) * 100) : 0;
                @endphp
                <div class="paper-card p-4 mb-4" style="border-color: rgba(108,76,241,0.28); background-color: var(--violet-soft);">
                    <div class="row align-items-center g-3">
                        <div class="col-lg-8">
                            <span class="badge-editorial bg-white mb-2">Tes Sedang Berlangsung</span>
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
                        <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo TipeKamu" width="56" height="56" class="mb-3">
                        <h3 class="h5 mb-1">Belum ada hasil tes selesai</h3>
                        <p class="small text-secondary mb-3">Selesaikan 60 pasang pernyataan untuk membuka profil kepribadian, laporan 30 bagian, dan dokumen PDF pribadimu.</p>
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
                                            <img src="{{ $type->illustration_url }}" alt="{{ $res->result_type_code }}" style="width: 112px; height: auto;" class="rounded-3 shadow-sm flex-shrink-0" data-no-float>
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
                                        @php $storyVer = filemtime(app_path('Services/StoryCardService.php')); @endphp
                                        <a href="{{ route('hasil.story', ['testSession' => $session, 'format' => '9x16', 'v' => $storyVer]) }}" class="btn btn-outline-forest btn-sm" title="Unduh Kartu Story 9:16 untuk WhatsApp & Instagram Story">
                                            <i data-lucide="smartphone" style="width:15px;height:15px;"></i>
                                            <span>Card 9:16</span>
                                        </a>
                                        <a href="{{ route('hasil.story', ['testSession' => $session, 'format' => '4x5', 'v' => $storyVer]) }}" class="btn btn-outline-forest btn-sm" title="Unduh Kartu Feed 4:5 untuk Postingan Instagram & WhatsApp">
                                            <i data-lucide="image" style="width:15px;height:15px;"></i>
                                            <span>Card 4:5</span>
                                        </a>
                                        @if($session?->hasPaidPdfAccess())
                                            <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach btn-sm">
                                                <i data-lucide="download" style="width:15px;height:15px;"></i>
                                                <span>Unduh PDF</span>
                                            </a>
                                        @else
                                            <a href="{{ route('laporan.pembayaran.show', $session) }}" class="btn btn-peach btn-sm">
                                                <i data-lucide="lock" style="width:15px;height:15px;"></i>
                                                <span>Unduh PDF &middot; Rp {{ number_format($pdfPrice, 0, ',', '.') }}</span>
                                            </a>
                                        @endif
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
