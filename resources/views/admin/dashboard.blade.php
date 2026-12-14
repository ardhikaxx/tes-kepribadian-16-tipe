@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Admin / Ringkasan')
@section('page_title', 'Dashboard Analitik & Statistik')
@section('page_title_mobile', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3">
            <div class="paper-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-secondary">Total Pengguna</span>
                    <span class="tk-kpi-icon" style="width:36px;height:36px;border-radius:11px;background-color:var(--violet-soft);color:var(--violet-dark);">
                        <i data-lucide="users" style="width:17px;height:17px;"></i>
                    </span>
                </div>
                <div class="h2 font-editorial mb-0">{{ number_format($stats['total_users']) }}</div>
                <div class="small text-muted mt-1">Akun peserta terdaftar</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="paper-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-secondary">Total Sesi Tes</span>
                    <span class="tk-kpi-icon" style="width:36px;height:36px;border-radius:11px;background-color:var(--sunshine-soft);color:var(--sunshine-dark);">
                        <i data-lucide="clipboard-list" style="width:17px;height:17px;"></i>
                    </span>
                </div>
                <div class="h2 font-editorial mb-0">{{ number_format($stats['total_sessions']) }}</div>
                <div class="small text-muted mt-1">{{ $stats['in_progress_sessions'] }} sedang berlangsung</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="paper-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-secondary">Tes Selesai</span>
                    <span class="tk-kpi-icon" style="width:36px;height:36px;border-radius:11px;background-color:var(--mint-soft);color:var(--mint-dark);">
                        <i data-lucide="check-circle-2" style="width:17px;height:17px;"></i>
                    </span>
                </div>
                <div class="h2 font-editorial mb-0">{{ number_format($stats['completed_sessions']) }}</div>
                <div class="small text-muted mt-1">{{ $stats['active_questions'] }} soal aktif</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="paper-card p-3 p-md-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-semibold text-secondary">Artikel &amp; Pesan</span>
                    <span class="tk-kpi-icon" style="width:36px;height:36px;border-radius:11px;background-color:var(--coral-soft);color:var(--coral-dark);">
                        <i data-lucide="mail" style="width:17px;height:17px;"></i>
                    </span>
                </div>
                <div class="h2 font-editorial mb-0">{{ number_format($stats['published_articles']) }}</div>
                <div class="small text-muted mt-1">{{ $stats['unread_messages'] }} pesan belum dibaca</div>
            </div>
        </div>
    </div>

    <!-- Charts -->
    <div class="row g-4 mb-4">
        <div class="col-lg-7">
            <div class="paper-card p-4 h-100">
                <h2 class="h5 mb-3">Distribusi 16 Tipe Kepribadian</h2>
                <div style="height: 280px;">
                    <canvas id="typeDistributionChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="paper-card p-4 h-100">
                <h2 class="h5 mb-3">Aktivitas Tes 7 Hari Terakhir</h2>
                <div style="height: 280px;">
                    <canvas id="activityTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Latest Results Table -->
    <div class="paper-card p-3 p-md-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0">Hasil Tes Terbaru</h2>
            <a href="{{ route('admin.test-sessions.index') }}" class="btn btn-outline-forest btn-sm">Semua Sesi Tes</a>
        </div>

        @if($latestResults->isEmpty())
            <p class="text-secondary small mb-0">Belum ada hasil tes yang diselesaikan.</p>
        @else
            <div class="table-responsive tk-responsive-table">
                <table class="table align-middle mb-0">
                    <thead class="small text-secondary">
                        <tr>
                            <th>Peserta</th>
                            <th>Hasil Tipe</th>
                            <th>Selesai</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestResults as $res)
                            <tr>
                                <td data-label="Peserta" class="tk-cell-span-4 tk-order-1">
                                    <div class="fw-semibold">{{ $res->user?->name ?? '-' }}</div>
                                    <div class="small text-secondary">{{ $res->user?->email ?? '' }}</div>
                                </td>
                                <td data-label="Hasil Tipe" class="tk-cell-span-2 tk-cell-end tk-order-2">
                                    <span class="badge-editorial">{{ $res->result_type_code }} · {{ $res->personalityType?->nickname }}</span>
                                </td>
                                <td data-label="Selesai" class="tk-cell-inline tk-order-3 small text-secondary">{{ ($res->testSession?->completed_at ?? $res->created_at)?->translatedFormat('d M Y, H:i') }}</td>
                                <td data-label="Aksi" class="text-end tk-cell-actions tk-order-4">
                                    @if($res->testSession)
                                        <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-2">
                                            <a href="{{ route('admin.test-sessions.show', $res->testSession) }}" class="btn btn-outline-forest btn-sm">Detail</a>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $latestResults->onEachSide(1)->links('components.pagination-numbers') }}</div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (!window.Chart) return;

            const distLabels = @json($typeDistribution->keys()->values());
            const distValues = @json($typeDistribution->values()->values());

            const distCtx = document.getElementById('typeDistributionChart');
            if (distCtx) {
                new Chart(distCtx, {
                    type: 'bar',
                    data: {
                        labels: distLabels,
                        datasets: [{
                            label: 'Jumlah Hasil',
                            data: distValues,
                            backgroundColor: '#6C4CF1',
                            borderRadius: 6
                        }]
                    },
                    options: {
                        animation: false,
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: { legend: { display: false } },
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }

            const actLabels = @json($activityLabels);
            const actStarted = @json($activityStarted);
            const actCompleted = @json($activityCompleted);

            const actCtx = document.getElementById('activityTrendChart');
            if (actCtx) {
                new Chart(actCtx, {
                    type: 'line',
                    data: {
                        labels: actLabels,
                        datasets: [
                            {
                                label: 'Dimulai',
                                data: actStarted,
                                borderColor: '#2EC4B6',
                                backgroundColor: 'rgba(46,196,182,0.16)',
                                tension: 0.35,
                                fill: true
                            },
                            {
                                label: 'Selesai',
                                data: actCompleted,
                                borderColor: '#6C4CF1',
                                backgroundColor: 'rgba(108,76,241,0.18)',
                                tension: 0.35,
                                fill: true
                            }
                        ]
                    },
                    options: {
                        animation: false,
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: { beginAtZero: true, ticks: { precision: 0 } }
                        }
                    }
                });
            }
        });
    </script>
@endpush
