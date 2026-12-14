@extends('layouts.admin')

@section('title', $article ? 'Edit Artikel' : 'Tulis Artikel Baru')
@section('breadcrumb', 'Admin / Artikel / ' . ($article ? 'Edit' : 'Baru'))
@section('page_title', $article ? 'Edit Artikel: ' . $article->title : 'Tulis Artikel Baru')
@section('page_title_mobile', $article ? 'Edit Artikel' : 'Artikel Baru')

@section('content')
    <div class="paper-card p-4">
        <form method="POST" action="{{ $article ? route('admin.articles.update', $article->id) : route('admin.articles.store') }}" enctype="multipart/form-data" class="d-flex flex-column gap-3">
            @csrf
            @if($article)
                @method('PUT')
            @endif

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Judul Artikel</label>
                    <input type="text" name="title" value="{{ old('title', $article?->title) }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Slug URL (Opsional)</label>
                    <input type="text" name="slug" value="{{ old('slug', $article?->slug) }}" class="form-control form-control-editorial" placeholder="otomatis-dari-judul">
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kategori</label>
                    <select name="category" class="form-select form-select-editorial" required>
                        @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ old('category', $article?->category) === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Estimasi Baca (Menit)</label>
                    <input type="number" min="1" max="60" name="reading_time_minutes" value="{{ old('reading_time_minutes', $article?->reading_time_minutes ?? 5) }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Status Publikasi</label>
                    <select name="status" class="form-select form-select-editorial" required>
                        <option value="draft" {{ old('status', $article?->status) === 'draft' ? 'selected' : '' }}>Draft</option>
                        <option value="published" {{ old('status', $article?->status) === 'published' ? 'selected' : '' }}>Terbitkan (Published)</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="form-label small fw-semibold">Ringkasan (Excerpt)</label>
                <textarea name="excerpt" rows="2" class="form-control form-control-editorial" required>{{ old('excerpt', $article?->excerpt) }}</textarea>
            </div>

            <div>
                <label class="form-label small fw-semibold">Gambar Cover (Opsional)</label>
                <input type="file" name="cover_image" class="form-control form-control-editorial" accept=".jpg,.jpeg,.png,.webp">
                @if($article?->cover_url)
                    <div class="mt-2">
                        <img src="{{ $article->cover_url }}" alt="Cover" style="max-height:110px;" class="rounded-3 border">
                    </div>
                @endif
            </div>

            <div>
                <label class="form-label small fw-semibold">Isi Artikel (HTML Editorial)</label>
                <textarea name="content" rows="12" class="form-control form-control-editorial font-monospace small" required>{{ old('content', $article?->content) }}</textarea>
            </div>

            <div class="d-flex justify-content-between pt-2">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-outline-forest">Kembali</a>
                <button type="submit" class="btn btn-forest">Simpan Artikel</button>
            </div>
        </form>
    </div>
@endsection
