@extends('layouts.admin')

@section('title', 'Inspeksi Laporan ' . $result->result_type_code . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('breadcrumb', 'Admin / Sesi Tes / Detail / Laporan 22 Bagian')
@section('page_title', 'Inspeksi Laporan 22 Bagian')

@section('content')
    <div class="paper-card p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-lg-7 d-flex align-items-center gap-3">
                @if($type)
                    <img src="{{ $type->illustration_url }}" alt="{{ $type->type_code }}" class="rounded-3 shadow-sm flex-shrink-0" style="width: 72px; height: auto;" data-no-float>
                @endif
                <div class="min-w-0">
                    <div class="small text-secondary font-monospace text-truncate mb-1">{{ $session->session_uuid }}</div>
                    <h2 class="h4 mb-1">{{ $preferredName }} — <span style="color: var(--violet);">{{ $result->result_type_code }}</span> ({{ $type?->nickname }})</h2>
                    <div class="small text-secondary">
                        Akun: <strong>{{ $session->user?->name ?? '-' }}</strong> ({{ $session->user?->email ?? '-' }}) &middot;
                        Selesai: <strong>{{ $session->completed_at?->translatedFormat('d M Y, H:i') ?? '-' }}</strong>
                    </div>
                </div>
            </div>
            <div class="col-lg-5 text-lg-end">
                <div class="mb-2 d-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                    <span class="badge-editorial">{{ $type?->family_name }}</span>
                    @if($session->hasPaidPdfAccess())
                        <span class="badge-editorial" style="background-color: var(--mint-soft); color: var(--ink); border-color: rgba(46, 196, 182, 0.45);">PDF Lunas</span>
                    @else
                        <span class="badge-editorial" style="background-color: var(--sunshine-soft); color: var(--ink); border-color: rgba(255, 201, 60, 0.55);">PDF Belum Dibayar</span>
                    @endif
                </div>
                <div class="d-inline-flex flex-wrap align-items-center justify-content-lg-end gap-2">
                    <a href="{{ route('admin.test-sessions.show', $session) }}" class="btn btn-outline-forest btn-sm">
                        <i data-lucide="arrow-left" style="width:15px;height:15px;"></i>
                        <span>Kembali ke Detail Sesi</span>
                    </a>
                    <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach btn-sm">
                        <i data-lucide="download" style="width:15px;height:15px;"></i>
                        <span>Unduh PDF</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Dropdown -->
    <div class="d-lg-none mb-3">
        <label for="reportMobileSelect" class="form-label small fw-semibold text-secondary mb-1">Pilih Bab Laporan (22 Bagian)</label>
        <select id="reportMobileSelect" class="form-select form-select-editorial mb-2">
            @foreach($sections as $sec)
                <option value="{{ $sec['section_number'] }}">
                    {{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }}. {{ $sec['section_title'] }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="row g-4 align-items-start">
        <!-- Desktop TOC -->
        <aside class="col-lg-4 d-none d-lg-block">
            <div class="paper-card p-3 report-sidebar" style="top: 100px; max-height: calc(100vh - 130px);">
                <div class="small fw-bold text-secondary px-2 mb-2">DAFTAR ISI (22 BAGIAN)</div>
                <div class="d-flex flex-column gap-1">
                    @foreach($sections as $sec)
                        <button type="button" class="report-nav-item" data-jump-section="{{ $sec['section_number'] }}">
                            <span class="fw-bold" style="color: var(--forest); min-width: 24px;">{{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }}</span>
                            <span>{{ $sec['section_title'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>
        </aside>

        <!-- Section Reader -->
        <div class="col-lg-8">
            <div id="reportReader" class="paper-card p-4 p-md-5" style="scroll-margin-top: 6.25rem;">
                <div class="d-flex justify-content-between align-items-center pb-3 mb-4 border-bottom" style="border-color: var(--border-subtle) !important;">
                    <span id="reportCurrentSectionLabel" class="small fw-bold" style="color: var(--forest);">Bagian 1 dari {{ count($sections) }}</span>
                    <span class="small text-secondary">{{ $session->completed_at?->translatedFormat('d M Y') }}</span>
                </div>

                @foreach($sections as $sec)
                    <article data-report-section="{{ $sec['section_number'] }}" class="{{ $sec['section_number'] === 1 ? '' : 'd-none' }}">
                        <div class="small fw-bold text-secondary mb-1">BAGIAN {{ str_pad((string)$sec['section_number'], 2, '0', STR_PAD_LEFT) }}</div>
                        <h3 class="h2 mb-4">{{ $sec['section_title'] }}</h3>

                        @if($sec['section_number'] === 3)
                            <div class="soft-surface p-3 p-md-4 mb-4">
                                <x-spectrum-bars :axes="$axes" />
                            </div>
                        @endif

                        <div class="editorial-prose">
                            {!! $sec['content_html'] !!}
                        </div>

                        @if($sec['section_number'] === 11)
                            <x-report-compatibility-table :matrix="$compatibilityMatrix" />
                        @endif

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

                    <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach btn-sm">
                        <i data-lucide="download" style="width:15px;height:15px;"></i>
                        <span>Unduh PDF 22 Halaman</span>
                    </a>

                    <button type="button" id="reportNextBtn" class="btn btn-forest btn-sm">
                        <span>Bab Berikutnya</span>
                        <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/report.js') }}"></script>
@endpush
