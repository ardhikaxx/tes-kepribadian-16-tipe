@extends('layouts.admin')

@section('title', 'Detail Sesi Tes')
@section('breadcrumb', 'Admin / Sesi Tes / Detail')
@section('breadcrumb_mobile', 'Admin / Sesi')
@section('page_title', 'Inspeksi Sesi Tes')
@section('page_title_mobile', 'Detail Sesi')

@section('content')
    <div class="paper-card p-4 mb-4">
        <div class="row g-3 align-items-center">
            <div class="col-md-8">
                <div class="small text-secondary font-monospace mb-1">{{ $session->session_uuid }}</div>
                <h2 class="h4 mb-1">{{ $session->user?->name }} ({{ $session->user?->email }})</h2>
                <div class="small text-secondary">
                    Panggilan: <strong>{{ $session->preferred_name ?: '-' }}</strong> &middot;
                    Gender: <strong>{{ $session->gender ?: '-' }}</strong> &middot;
                    Kerja/Studi: <strong>{{ $session->work_situation ?: '-' }}</strong> &middot;
                    Keluarga: <strong>{{ $session->family_context ?: '-' }}</strong>
                </div>
                <div class="small text-muted mt-1">
                    Total durasi jawab tercatat: {{ round($totalTimeMs / 1000, 1) }} detik
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                @if($session->result)
                    <div class="mb-2 d-flex flex-wrap align-items-center justify-content-md-end gap-2">
                        <span class="badge-editorial fs-6">{{ $session->result->result_type_code }} · {{ $session->result->personalityType?->nickname }}</span>
                        @if($session->hasPaidPdfAccess())
                            <span class="badge-editorial" style="background-color: var(--mint-soft); color: var(--ink); border-color: rgba(46, 196, 182, 0.45);">PDF Lunas</span>
                        @else
                            <span class="badge-editorial" style="background-color: var(--sunshine-soft); color: var(--ink); border-color: rgba(255, 201, 60, 0.55);">PDF Belum Dibayar</span>
                        @endif
                    </div>
                    <div class="d-inline-flex flex-wrap align-items-center justify-content-md-end gap-2">
                        <a href="{{ route('admin.test-sessions.report', $session) }}" class="btn btn-forest btn-sm">Buka Laporan</a>
                        <a href="{{ route('laporan.pdf', $session) }}" class="btn btn-peach btn-sm">Unduh PDF</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if($session->result)
        <div class="paper-card p-4 mb-4">
            <h3 class="h5 mb-3">Skor Dimensi &amp; Nilai Sumbu</h3>
            <x-spectrum-bars :axes="$session->result->axis_percentages_json ?? []" />
        </div>
    @endif

    <div class="paper-card p-3 p-md-4">
        <h3 class="h5 mb-3">Rincian Jawaban ({{ $totalAnswers ?? $answers->total() }})</h3>
        <div class="table-responsive tk-responsive-table">
            <table class="table table-sm align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Dimensi</th>
                        <th>Pasangan Pernyataan</th>
                        <th>Pilihan (A/B)</th>
                        <th>Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($answers as $ans)
                        <tr>
                            <td data-label="Urutan" class="tk-cell-span-2 tk-order-1 small fw-semibold">#{{ $ans->question?->sort_order }}</td>
                            <td data-label="Kode" class="tk-cell-span-2 tk-order-2 small font-monospace">{{ $ans->question?->question_code }}</td>
                            <td data-label="Dimensi" class="tk-cell-span-2 tk-cell-end tk-order-3"><span class="badge-editorial">{{ $ans->question?->dimension_code }}</span></td>
                            <td data-label="Pasangan Pernyataan" class="tk-cell-boxed tk-order-4 small">{{ $ans->question?->statement_text }}</td>
                            <td data-label="Pilihan (A/B)" class="tk-cell-span-3 tk-order-5 fw-bold">{{ $ans->resolvedChoice() }}</td>
                            <td data-label="Waktu" class="tk-cell-span-3 tk-cell-end tk-order-6 small text-secondary">{{ round($ans->time_spent_ms / 1000, 1) }} dtk</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $answers->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>
@endsection
