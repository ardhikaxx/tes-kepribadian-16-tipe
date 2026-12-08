@extends('layouts.admin')

@section('title', 'Template Laporan 22 Bab')
@section('breadcrumb', 'Admin / Template Laporan')
@section('page_title', 'Manajemen Template 22 Bagian Laporan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="small text-secondary">
            Placeholder tersedia: <code>@{{preferred_name}}</code>, <code>@{{type_code}}</code>, <code>@{{nickname}}</code>, <code>@{{EI_percentage}}</code>, <code>@{{SN_percentage}}</code>, <code>@{{TF_percentage}}</code>, <code>@{{JP_percentage}}</code>, <code>@{{work_situation}}</code>, <code>@{{family_context}}</code>.
        </div>
        <button type="button" class="btn btn-forest btn-sm" data-bs-toggle="modal" data-bs-target="#createTemplateModal">
            <i data-lucide="plus" style="width:16px;height:16px;"></i>
            <span>Tambah Override Tipe</span>
        </button>
    </div>

    <div class="paper-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.report-templates.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="type" class="form-select form-select-editorial">
                    <option value="ALL" {{ $typeFilter === 'ALL' ? 'selected' : '' }}>ALL (Template Dasar)</option>
                    <option value="SEMUA" {{ $typeFilter === 'SEMUA' ? 'selected' : '' }}>Semua Template (ALL &amp; Khusus)</option>
                    @foreach($types as $tCode)
                        <option value="{{ $tCode }}" {{ $typeFilter === $tCode ? 'selected' : '' }}>Khusus {{ $tCode }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select name="section" class="form-select form-select-editorial">
                    <option value="">Semua Nomor Bab (1–22)</option>
                    @for($i = 1; $i <= 22; $i++)
                        <option value="{{ $i }}" {{ (string)$sectionFilter === (string)$i ? 'selected' : '' }}>Bagian {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-forest btn-sm flex-grow-1">Filter Template</button>
                <a href="{{ route('admin.report-templates.index') }}" class="btn btn-outline-forest btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th style="width:80px;">Bab</th>
                        <th style="width:90px;">Target</th>
                        <th>Judul Bagian &amp; Cuplikan</th>
                        <th class="text-end" style="width:180px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($templates as $tpl)
                        <tr>
                            <td class="fw-bold">#{{ $tpl->section_number }}</td>
                            <td>
                                <span class="badge-editorial {{ $tpl->personality_type_code === 'ALL' ? '' : 'family-badge-analis border-0' }}">
                                    {{ $tpl->personality_type_code }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $tpl->section_title }}</div>
                                <div class="small text-secondary">{{ \Illuminate\Support\Str::limit(strip_tags($tpl->content_body), 120) }}</div>
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-toggle="modal" data-bs-target="#editTemplateModal{{ $tpl->id }}">Edit</button>
                                    @if($tpl->personality_type_code !== 'ALL')
                                        <form method="POST" action="{{ route('admin.report-templates.destroy', $tpl) }}" data-confirm="Hapus override template Bagian {{ $tpl->section_number }} ({{ $tpl->personality_type_code }})?" data-confirm-title="Hapus Override" data-confirm-button="Ya, Hapus">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>

                        <div class="modal fade" id="editTemplateModal{{ $tpl->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <form method="POST" action="{{ route('admin.report-templates.update', $tpl) }}" class="modal-content paper-card border-0">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Bagian {{ $tpl->section_number }} ({{ $tpl->personality_type_code }})</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body d-flex flex-column gap-3">
                                        <div>
                                            <label class="form-label small fw-semibold">Judul Bagian</label>
                                            <input type="text" name="section_title" value="{{ $tpl->section_title }}" class="form-control form-control-editorial" required>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Isi Template (HTML + Placeholder)</label>
                                            <textarea name="content_body" rows="8" class="form-control form-control-editorial font-monospace small" required>{{ $tpl->content_body }}</textarea>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Catatan Konteks Pekerjaan/Studi</label>
                                            <textarea name="work_context_note" rows="2" class="form-control form-control-editorial">{{ $tpl->work_context_note }}</textarea>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Catatan Konteks Keluarga</label>
                                            <textarea name="family_context_note" rows="2" class="form-control form-control-editorial">{{ $tpl->family_context_note }}</textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-forest btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-forest btn-sm">Simpan Perubahan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $templates->links() }}</div>
    </div>

    <!-- Create Override Modal -->
    <div class="modal fade" id="createTemplateModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('admin.report-templates.store') }}" class="modal-content paper-card border-0">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Override Template Spesifik Tipe</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Nomor Bagian (1–22)</label>
                            <select name="section_number" class="form-select form-select-editorial" required>
                                @for($i = 1; $i <= 22; $i++)
                                    <option value="{{ $i }}">Bagian {{ $i }}</option>
                                @endfor
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Target Tipe</label>
                            <select name="personality_type_code" class="form-select form-select-editorial" required>
                                @foreach($types as $tCode)
                                    <option value="{{ $tCode }}">{{ $tCode }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Judul Bagian</label>
                            <input type="text" name="section_title" class="form-control form-control-editorial" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Konten HTML</label>
                        <textarea name="content_body" rows="6" class="form-control form-control-editorial font-monospace small" required></textarea>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan Konteks Pekerjaan (Opsional)</label>
                        <textarea name="work_context_note" rows="2" class="form-control form-control-editorial"></textarea>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Catatan Konteks Keluarga (Opsional)</label>
                        <textarea name="family_context_note" rows="2" class="form-control form-control-editorial"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-forest btn-sm">Simpan Override</button>
                </div>
            </form>
        </div>
    </div>
@endsection
