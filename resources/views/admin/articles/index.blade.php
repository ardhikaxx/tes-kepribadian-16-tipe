@extends('layouts.admin')

@section('title', 'Artikel Jurnal')
@section('breadcrumb', 'Admin / Artikel Jurnal')
@section('page_title', 'Manajemen Artikel Jurnal')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <form method="GET" action="{{ route('admin.articles.index') }}" class="d-flex flex-wrap gap-2">
            <input type="search" name="q" value="{{ $search }}" class="form-control form-control-editorial" style="width:240px;" placeholder="Cari judul atau kategori...">
            <select name="status" class="form-select form-select-editorial" style="width:160px;">
                <option value="">Semua Status</option>
                <option value="published" {{ $status === 'published' ? 'selected' : '' }}>Terbit</option>
                <option value="draft" {{ $status === 'draft' ? 'selected' : '' }}>Draft</option>
            </select>
            <button type="submit" class="btn btn-outline-forest btn-sm">Filter</button>
        </form>

        <a href="{{ route('admin.articles.create') }}" class="btn btn-forest btn-sm">
            <i data-lucide="plus" style="width:16px;height:16px;"></i>
            <span>Tulis Artikel Baru</span>
        </a>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th>Judul &amp; Kategori</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Terbit</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($articles as $art)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $art->title }}</div>
                                <div class="small text-secondary">{{ $art->category }} · {{ $art->reading_time_minutes }} mnt</div>
                            </td>
                            <td class="small">{{ $art->author?->name ?? '-' }}</td>
                            <td>
                                @if($art->status === 'published')
                                    <span class="badge rounded-pill" style="background-color:#D9F5F2;color:#0B5A53;">Published</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Draft</span>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ $art->published_at?->translatedFormat('d M Y') ?? '-' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <a href="{{ route('blog.show', $art->slug) }}" target="_blank" class="btn btn-outline-forest btn-sm">Lihat</a>
                                    <a href="{{ route('admin.articles.edit', $art->id) }}" class="btn btn-outline-forest btn-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.articles.toggle', $art->id) }}" class="d-inline-flex m-0" data-confirm="Ubah status publikasi artikel '{{ $art->title }}'?" data-confirm-title="Status Publikasi">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-forest btn-sm">
                                            {{ $art->status === 'published' ? 'Unpublish' : 'Terbitkan' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.articles.destroy', $art->id) }}" class="d-inline-flex m-0" data-confirm="Hapus permanen artikel '{{ $art->title }}'?" data-confirm-title="Hapus Artikel" data-confirm-button="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-secondary py-4">Belum ada artikel.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $articles->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>
@endsection
