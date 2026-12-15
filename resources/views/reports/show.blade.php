@extends('layouts.app')

@section('title', 'Laporan 30 Bagian: ' . $result->result_type_code . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <div id="reportProtectionRoot" class="tk-report-protected-zone" data-report-protection="active">
        <!-- Family-Colored Full-Bleed Report Header -->
        <section class="tk-subhero tk-subhero-{{ $type->family_slug }}">
            <div class="editorial-container position-relative" style="z-index: 2;">
                <div class="row align-items-center g-3">
                    <div class="col-lg-8 d-flex align-items-center gap-3">
                        <img src="{{ $type->illustration_url }}" alt="{{ $type->type_code }}" width="688" height="757" class="rounded-3 flex-shrink-0" style="width: 108px; height: auto;" data-no-float draggable="false">
                        <div>
                            <h1 class="h2 mb-1">{{ $preferredName }} — <span class="tk-highlight-inline" style="font-size: 0.9em;">{{ $result->result_type_code }}</span></h1>
                            <div class="fw-semibold" style="color: var(--violet-dark);">{{ $type->nickname }} &middot; {{ $type->family_name }}</div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1">
                                <span class="small text-secondary">Arsip Laporan Lengkap 30 Bagian</span>
                                <span class="badge rounded-pill px-2 py-1 d-inline-flex align-items-center gap-1" style="background-color: var(--violet-soft); color: var(--violet-dark); font-size: 0.72rem; font-weight: 700;">
                                    <i data-lucide="shield-check" style="width:12px;height:12px;"></i>
                                    <span>Mode Baca Terlindungi</span>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 d-flex flex-wrap gap-2 justify-content-lg-end">
                        @php $storyVer = \App\Support\PublicAsset::mtime(app_path('Services/StoryCardService.php')); @endphp
                        <a href="{{ route('hasil.show', $session) }}" class="btn btn-outline-forest btn-sm">Ringkasan Hasil</a>
                        <a href="{{ route('hasil.story', ['testSession' => $session, 'format' => '9x16', 'v' => $storyVer]) }}" class="btn btn-forest btn-sm" title="Unduh Kartu Story 9:16">
                            <i data-lucide="smartphone" style="width:15px;height:15px;"></i>
                            <span>Card 9:16</span>
                        </a>
                        <a href="{{ route('hasil.story', ['testSession' => $session, 'format' => '4x5', 'v' => $storyVer]) }}" class="btn btn-outline-forest btn-sm" title="Unduh Kartu Feed 4:5">
                            <i data-lucide="image" style="width:15px;height:15px;"></i>
                            <span>Card 4:5</span>
                        </a>
                        @if($hasPaidPdfAccess)
                            <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-hero-white btn-sm">
                                <i data-lucide="download" style="width:16px;height:16px;"></i>
                                <span>Unduh Laporan PDF</span>
                            </a>
                        @else
                            <a href="{{ route('laporan.pembayaran.show', $session) }}" class="btn btn-hero-white btn-sm">
                                <i data-lucide="lock" style="width:16px;height:16px;"></i>
                                <span>Unduh Laporan PDF &middot; Rp {{ number_format($pdfPrice, 0, ',', '.') }}</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>
            <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
        </section>

        <section class="section-spacing pt-4">
            <div class="editorial-container">

                <!-- Mobile Dropdown / Scrollable Pills -->
                <div class="d-lg-none mb-3">
                    <label for="reportMobileSelect" class="form-label small fw-semibold text-secondary mb-1">Pilih Bab Pratinjau (Bagian 1–{{ count($sections) }})</label>
                    <select id="reportMobileSelect" class="form-select form-select-editorial mb-2">
                        @foreach($sections as $sec)
                            <option value="{{ $sec['section_number'] }}">
                                {{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }}. {{ $sec['section_title'] }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="row g-4 align-items-start">
                    <!-- Desktop Sidebar TOC -->
                    <aside class="col-lg-4 d-none d-lg-block">
                        <div class="paper-card p-3 report-sidebar">
                            <div class="small fw-bold text-secondary px-2 mb-2">PRATINJAU (BAGIAN 1–{{ count($sections) }})</div>
                            <div class="d-flex flex-column gap-1">
                                @foreach($sections as $sec)
                                    <button type="button" class="report-nav-item" data-jump-section="{{ $sec['section_number'] }}">
                                        <span class="fw-bold" style="color: var(--forest); min-width: 24px;">{{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }}</span>
                                        <span>{{ $sec['section_title'] }}</span>
                                    </button>
                                @endforeach
                            </div>
                            @if(($totalSectionsCount ?? count($sections)) > count($sections))
                                <div class="mt-3 pt-3 border-top px-2" style="border-color: var(--border-subtle) !important;">
                                    <div class="small fw-bold mb-1" style="color: var(--ink);">
                                        <i data-lucide="lock" style="width:13px;height:13px;"></i>
                                        <span>Bagian 6–{{ $totalSectionsCount }} Terkunci</span>
                                    </div>
                                    <p class="small text-secondary mb-2">Unduh laporan PDF lengkap ({{ $totalSectionsCount }} bagian) untuk membaca seluruh analisis.</p>
                                    @if($hasPaidPdfAccess)
                                        <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach btn-sm w-100">
                                            <i data-lucide="download" style="width:14px;height:14px;"></i>
                                            <span>Unduh PDF Lengkap</span>
                                        </a>
                                    @else
                                        <a href="{{ route('laporan.pembayaran.show', $session) }}" class="btn btn-peach btn-sm w-100">
                                            <i data-lucide="lock" style="width:14px;height:14px;"></i>
                                            <span>Buka Semua &middot; Rp {{ number_format($pdfPrice, 0, ',', '.') }}</span>
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </div>
                    </aside>

                    <!-- Main Section Reader -->
                    <div class="col-lg-8">
                        <div id="reportReader" class="paper-card p-4 p-md-5 tk-report-reader-surface">
                            @php
                                $watermarkLabel = strtoupper($preferredName) . ' • ' . $result->result_type_code . ' • ' . strtoupper(substr($session->session_uuid, 0, 8));
                            @endphp
                            <div class="tk-report-watermark-layer" aria-hidden="true">
                                @for($wm = 0; $wm < 10; $wm++)
                                    <span class="tk-report-watermark-item">{{ $watermarkLabel }}</span>
                                @endfor
                            </div>

                            <div class="tk-report-reader-content">
                                <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom" style="border-color: var(--border-subtle) !important;">
                                    <span id="reportCurrentSectionLabel" class="small fw-bold" style="color: var(--forest);">Bagian 1 dari {{ count($sections) }}</span>
                                    <span class="small text-secondary">{{ $session->completed_at?->translatedFormat('d M Y') }}</span>
                                </div>

                                @foreach($sections as $sec)
                                    <article data-report-section="{{ $sec['section_number'] }}" class="{{ $sec['section_number'] === 1 ? '' : 'd-none' }}">
                                        <div class="small fw-bold text-secondary mb-1">
                                            @if(!empty($sec['bab_number']))
                                                BAB {{ $sec['bab_number'] }}: {{ strtoupper((string) ($sec['bab_title'] ?? '')) }} &middot;
                                            @endif
                                            BAGIAN {{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }}
                                        </div>
                                        <h2 class="h2 mb-4">{{ $sec['section_title'] }}</h2>

                                        <div class="editorial-prose">
                                            {!! $sec['content_html'] !!}
                                        </div>

                                        @if(!empty($sec['work_context_note']) || !empty($sec['family_context_note']))
                                            <div class="row g-3 mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                                                @if(!empty($sec['work_context_note']))
                                                    <div class="col-md-6">
                                                        <div class="soft-surface p-3 h-100">
                                                            <div class="small fw-bold mb-1" style="color: var(--forest);">Catatan Pekerjaan / Studi</div>
                                                            <p class="small text-secondary mb-0">{{ $sec['work_context_note'] }}</p>
                                                        </div>
                                                    </div>
                                                @endif
                                                @if(!empty($sec['family_context_note']))
                                                    <div class="col-md-6">
                                                        <div class="soft-surface p-3 h-100">
                                                            <div class="small fw-bold mb-1" style="color: var(--family-penjaga);">Catatan Konteks Keluarga</div>
                                                            <p class="small text-secondary mb-0">{{ $sec['family_context_note'] }}</p>
                                                        </div>
                                                    </div>
                                                @endif
                                            </div>
                                        @endif
                                    </article>
                                @endforeach

                                <!-- Bottom Navigation -->
                                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-4 mt-5 border-top" style="border-color: var(--border-subtle) !important;">
                                    <button type="button" id="reportPrevBtn" class="btn btn-outline-forest btn-sm">
                                        <i data-lucide="arrow-left" style="width:16px;height:16px;"></i>
                                        <span>Bab Sebelumnya</span>
                                    </button>

                                    @if($hasPaidPdfAccess)
                                        <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach btn-sm">
                                            <i data-lucide="download" style="width:15px;height:15px;"></i>
                                            <span>Unduh PDF 30 Bagian</span>
                                        </a>
                                    @else
                                        <a href="{{ route('laporan.pembayaran.show', $session) }}" class="btn btn-peach btn-sm">
                                            <i data-lucide="lock" style="width:15px;height:15px;"></i>
                                            <span>Unduh PDF 30 Bagian &middot; Rp {{ number_format($pdfPrice, 0, ',', '.') }}</span>
                                        </a>
                                    @endif

                                    <button type="button" id="reportNextBtn" class="btn btn-forest btn-sm">
                                        <span>Bab Berikutnya</span>
                                        <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <!-- Silent Privacy Shield Overlay (obscures screen cleanly on screenshot, share-screen, or blur without alerts) -->
    <div id="reportPrivacyShield" class="tk-report-privacy-shield" aria-hidden="true"></div>

    <!-- Silent Print Protection Layer (hides report in @media print without showing a warning box) -->
    <div id="reportPrintBlockedNotice" class="tk-report-print-notice" aria-hidden="true"></div>
@endsection

@push('scripts')
    <script src="{{ \App\Support\PublicAsset::url('js/report.js') }}"></script>
    <script src="{{ \App\Support\PublicAsset::url('js/report-protection.js') }}"></script>
@endpush
