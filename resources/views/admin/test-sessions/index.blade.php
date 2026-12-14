@extends('layouts.admin')

@section('title', 'Monitoring Sesi & Hasil Tes')
@section('breadcrumb', 'Admin / Sesi Tes')
@section('page_title', 'Monitoring Sesi & Hasil Tes')
@section('page_title_mobile', 'Sesi Tes')

@section('content')
    <div class="paper-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.test-sessions.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-editorial" placeholder="Cari UUID, nama, email, telepon...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-editorial">
                    <option value="">Semua Status</option>
                    <option value="completed" {{ $status === 'completed' ? 'selected' : '' }}>Selesai (completed)</option>
                    <option value="in_progress" {{ $status === 'in_progress' ? 'selected' : '' }}>Berlangsung (in_progress)</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="text" name="type" value="{{ $type }}" class="form-control form-control-editorial" placeholder="Tipe (mis. INTJ)">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-forest btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.test-sessions.index') }}" class="btn btn-outline-forest btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive tk-responsive-table">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th>Peserta</th>
                        <th>UUID Sesi</th>
                        <th>Status &amp; Progres</th>
                        <th>Hasil</th>
                        <th>Waktu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $s)
                        <tr>
                            <td data-label="Peserta" class="tk-cell-span-4 tk-order-1">
                                <div class="fw-semibold">{{ $s->user?->name ?? '-' }}</div>
                                <div class="small text-secondary">{{ $s->user?->email ?? '' }}</div>
                            </td>
                            <td data-label="UUID Sesi" class="tk-cell-span-3 tk-order-4 small font-monospace">{{ \Illuminate\Support\Str::limit($s->session_uuid, 16) }}</td>
                            <td data-label="Status & Progres" class="tk-cell-span-3 tk-order-3 small">
                                <div>
                                    <span class="badge rounded-pill {{ $s->isCompleted() ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">
                                        {{ $s->status }}
                                    </span>
                                    <span class="text-secondary ms-1">{{ $s->answers_count }}/{{ $totalQuestions ?? 60 }}</span>
                                </div>
                            </td>
                            <td data-label="Hasil" class="tk-cell-span-2 tk-cell-end tk-order-2">
                                @if($s->result)
                                    <span class="badge-editorial">{{ $s->result->result_type_code }}</span>
                                @else
                                    <span class="small text-muted">-</span>
                                @endif
                            </td>
                            <td data-label="Waktu" class="tk-cell-inline tk-order-5 small text-secondary">{{ $s->created_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td data-label="Aksi" class="text-end tk-cell-actions tk-order-6">
                                <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-2">
                                    <a href="{{ route('admin.test-sessions.show', $s) }}" class="btn btn-outline-forest btn-sm">Detail</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada sesi tes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $sessions->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>
@endsection
