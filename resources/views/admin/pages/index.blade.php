@extends('layouts.admin')

@section('title', 'Halaman Statis & Pesan Kontak')
@section('breadcrumb', 'Admin / Halaman & Pesan')
@section('breadcrumb_mobile', 'Admin / Halaman')
@section('page_title', 'Kelola Halaman Redaksi, Legal, Bantuan & Pesan Masuk')
@section('page_title_mobile', 'Halaman & Pesan')

@section('content')
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="paper-card p-4">
                <h2 class="h5 mb-3">Konten Halaman Informasi</h2>
                <div class="accordion" id="adminPagesAccordion">
                    @foreach($pages as $idx => $p)
                        <div class="soft-surface mb-3 overflow-hidden">
                            <div class="p-3 d-flex justify-content-between align-items-center bg-white border-bottom" style="border-color: var(--border-subtle) !important;">
                                <div>
                                    <span class="badge-editorial me-2">/{{ $p->page_key }}</span>
                                    <strong>{{ $p->title }}</strong>
                                </div>
                                <button class="btn btn-outline-forest btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#pageCollapse{{ $p->id }}">
                                    Edit Konten
                                </button>
                            </div>
                            <div id="pageCollapse{{ $p->id }}" class="collapse {{ $idx === 0 ? 'show' : '' }}" data-bs-parent="#adminPagesAccordion">
                                <form method="POST" action="{{ route('admin.pages.update', $p->page_key) }}" class="p-3 d-flex flex-column gap-3">
                                    @csrf
                                    @method('PUT')
                                    <div>
                                        <label class="form-label small fw-semibold">Judul Halaman</label>
                                        <input type="text" name="title" value="{{ $p->title }}" class="form-control form-control-editorial" required>
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Meta Description</label>
                                        <input type="text" name="meta_description" value="{{ $p->meta_description }}" class="form-control form-control-editorial">
                                    </div>
                                    <div>
                                        <label class="form-label small fw-semibold">Konten HTML</label>
                                        <textarea name="content" rows="7" class="form-control form-control-editorial font-monospace small" required>{{ $p->content }}</textarea>
                                    </div>
                                    <div>
                                        <button type="submit" class="btn btn-forest btn-sm">Simpan Halaman /{{ $p->page_key }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="paper-card p-4">
                <h2 class="h5 mb-3">Pesan Masuk dari Halaman Bantuan</h2>
                @if($messages->isEmpty())
                    <p class="small text-secondary mb-0">Belum ada pesan masuk dari pengunjung.</p>
                @else
                    <div class="d-flex flex-column gap-3">
                        @foreach($messages as $msg)
                            <div class="soft-surface p-3">
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <div>
                                        <div class="fw-bold small">{{ $msg->subject }}</div>
                                        <div class="small text-secondary">{{ $msg->name }} ({{ $msg->email }})</div>
                                    </div>
                                    <span class="badge rounded-pill {{ $msg->status === 'unread' ? 'bg-warning-subtle text-dark' : 'bg-success-subtle text-success' }}">
                                        {{ $msg->status }}
                                    </span>
                                </div>
                                <p class="small text-dark mb-2">{{ $msg->message }}</p>
                                <form method="POST" action="{{ route('admin.pages.messages.status', $msg) }}" class="d-flex gap-2 align-items-center">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" class="form-select form-select-sm" style="width:auto;">
                                        <option value="unread" {{ $msg->status === 'unread' ? 'selected' : '' }}>unread</option>
                                        <option value="read" {{ $msg->status === 'read' ? 'selected' : '' }}>read</option>
                                        <option value="replied" {{ $msg->status === 'replied' ? 'selected' : '' }}>replied</option>
                                    </select>
                                    <button type="submit" class="btn btn-outline-forest btn-sm">Perbarui</button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">{{ $messages->onEachSide(1)->links('components.pagination-numbers') }}</div>
                @endif
            </div>
        </div>
    </div>
@endsection
