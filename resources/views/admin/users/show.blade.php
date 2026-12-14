@extends('layouts.admin')

@section('title', 'Detail Pengguna: ' . $user->name)
@section('breadcrumb', 'Admin / Pengguna / Detail')
@section('breadcrumb_mobile', 'Admin / Detail')
@section('page_title', $user->name)
@section('page_title_mobile', \Illuminate\Support\Str::limit($user->name, 22))

@section('content')
    <div class="paper-card p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h2 class="h4 mb-1">{{ $user->name }}</h2>
                <div class="small text-secondary">{{ $user->email }} &middot; {{ $user->phone }}</div>
                <div class="small text-muted">Bergabung: {{ $user->created_at?->translatedFormat('d F Y, H:i') }}</div>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-forest btn-sm">&larr; Kembali</a>
        </div>
    </div>

    <div class="paper-card p-3 p-md-4">
        <h3 class="h5 mb-3">Riwayat Sesi &amp; Hasil Tes</h3>
        <div class="table-responsive tk-responsive-table">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th>UUID Sesi</th>
                        <th>Status</th>
                        <th>Jawaban</th>
                        <th>Hasil Tipe</th>
                        <th>Waktu</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sessions as $s)
                        <tr>
                            <td data-label="UUID Sesi" class="tk-cell-span-4 tk-order-1 small font-monospace">{{ \Illuminate\Support\Str::limit($s->session_uuid, 16) }}</td>
                            <td data-label="Status" class="tk-cell-span-2 tk-cell-end tk-order-2">
                                <span class="badge rounded-pill {{ $s->isCompleted() ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-dark' }}">
                                    {{ $s->status }}
                                </span>
                            </td>
                            <td data-label="Jawaban" class="tk-cell-span-2 tk-order-4 small">{{ $s->answers_count }} jawaban</td>
                            <td data-label="Hasil Tipe" class="tk-cell-span-4 tk-order-3">
                                @if($s->result)
                                    <span class="badge-editorial">{{ $s->result->result_type_code }} · {{ $s->result->personalityType?->nickname }}</span>
                                @else
                                    <span class="small text-muted">-</span>
                                @endif
                            </td>
                            <td data-label="Waktu" class="tk-cell-inline tk-order-5 small text-secondary">{{ $s->created_at?->translatedFormat('d M Y, H:i') }}</td>
                            <td data-label="Aksi" class="text-end tk-cell-actions tk-order-6">
                                <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-2">
                                    <a href="{{ route('admin.test-sessions.show', $s) }}" class="btn btn-outline-forest btn-sm">Inspeksi</a>
                                    @if($s->isCompleted())
                                        <a href="{{ route('admin.test-sessions.report', $s) }}" class="btn btn-forest btn-sm">Laporan</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Pengguna ini belum memiliki sesi tes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $sessions->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>
@endsection
