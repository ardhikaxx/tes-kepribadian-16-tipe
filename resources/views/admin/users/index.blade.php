@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')
@section('breadcrumb', 'Admin / Pengguna')
@section('page_title', 'Daftar Pengguna Terdaftar')
@section('page_title_mobile', 'Pengguna')

@section('content')
    <div class="paper-card p-3 p-md-4 mb-3">
        <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
            <div class="col-md-6">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-editorial" placeholder="Cari nama, email, atau nomor telepon...">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-editorial">
                    <option value="">Semua Status</option>
                    <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-forest btn-sm flex-grow-1">Cari &amp; Filter</button>
                <a href="{{ route('admin.users.index') }}" class="btn btn-outline-forest btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive tk-responsive-table">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th>Nama &amp; Terdaftar</th>
                        <th>Kontak</th>
                        <th>Aktivitas Tes</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td data-label="Nama & Terdaftar" class="tk-cell-span-4 tk-order-1">
                                <div class="fw-semibold">{{ $u->name }}</div>
                                <div class="small text-muted">{{ $u->created_at?->translatedFormat('d M Y') }}</div>
                            </td>
                            <td data-label="Kontak" class="tk-cell-span-3 tk-order-3 small">
                                <div>{{ $u->email }}</div>
                                <div class="text-secondary">{{ $u->phone }}</div>
                            </td>
                            <td data-label="Aktivitas Tes" class="tk-cell-span-3 tk-order-4 small">
                                <div>{{ $u->test_results_count }} tes selesai</div>
                                <div class="text-secondary">{{ $u->test_sessions_count }} total sesi</div>
                            </td>
                            <td data-label="Status" class="tk-cell-span-2 tk-cell-end tk-order-2">
                                @if($u->is_active)
                                    <span class="badge rounded-pill" style="background-color:#D9F5F2;color:#0B5A53;">Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td data-label="Aksi" class="text-end tk-cell-actions tk-order-5">
                                <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-2">
                                    <a href="{{ route('admin.users.show', $u) }}" class="btn btn-outline-forest btn-sm">Detail Riwayat</a>
                                    <form method="POST" action="{{ route('admin.users.toggle', $u) }}" class="d-inline-flex m-0" data-confirm="Ubah status aktif akun {{ $u->name }}?" data-confirm-title="Status Akun Pengguna">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-forest btn-sm">
                                            {{ $u->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Tidak ada pengguna ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $users->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>
@endsection
