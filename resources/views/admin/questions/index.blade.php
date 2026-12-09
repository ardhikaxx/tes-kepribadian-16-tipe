@extends('layouts.admin')

@section('title', 'Kelola Soal Tes')
@section('breadcrumb', 'Admin / Soal Tes')
@section('page_title', 'Manajemen Pertanyaan Kuis')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div class="d-flex flex-wrap gap-2">
            @foreach($dimensions as $dim)
                <span class="badge-editorial">
                    {{ $dim->code }}: {{ $dimensionCounts[$dim->code] ?? 0 }} aktif
                </span>
            @endforeach
        </div>
        <button type="button" class="btn btn-forest btn-sm" data-bs-toggle="modal" data-bs-target="#createQuestionModal">
            <i data-lucide="plus" style="width:16px;height:16px;"></i>
            <span>Tambah Soal</span>
        </button>
    </div>

    <div class="paper-card p-3 mb-3">
        <form method="GET" action="{{ route('admin.questions.index') }}" class="row g-2 align-items-center">
            <div class="col-md-4">
                <select name="dimension" class="form-select form-select-editorial">
                    <option value="">Semua Dimensi</option>
                    @foreach($dimensions as $dim)
                        <option value="{{ $dim->code }}" {{ $activeDimension === $dim->code ? 'selected' : '' }}>
                            {{ $dim->code }} — {{ $dim->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <input type="search" name="q" value="{{ $search }}" class="form-control form-control-editorial" placeholder="Cari kode soal atau isi pernyataan...">
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-forest btn-sm flex-grow-1">Filter</button>
                <a href="{{ route('admin.questions.index') }}" class="btn btn-outline-forest btn-sm">Reset</a>
            </div>
        </form>
    </div>

    <div class="paper-card p-3 p-md-4">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th style="width:70px;">Urut</th>
                        <th style="width:100px;">Kode</th>
                        <th style="width:90px;">Dimensi</th>
                        <th>Pernyataan</th>
                        <th style="width:100px;">Skoring</th>
                        <th style="width:90px;">Status</th>
                        <th class="text-end" style="width:200px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($questions as $q)
                        <tr>
                            <td class="fw-bold">{{ $q->sort_order }}</td>
                            <td class="small font-monospace">{{ $q->question_code }}</td>
                            <td><span class="badge-editorial">{{ $q->dimension_code }}</span></td>
                            <td class="small">{{ $q->statement_text }}</td>
                            <td class="small">
                                @if($q->is_reversed)
                                    <span class="badge rounded-pill" style="background-color:var(--sunshine-soft);color:var(--sunshine-dark);">Reversed</span>
                                @else
                                    <span class="badge rounded-pill bg-light text-dark border">Normal</span>
                                @endif
                            </td>
                            <td>
                                @if($q->is_active)
                                    <span class="badge rounded-pill" style="background-color:#D9F5F2;color:#0B5A53;">Aktif</span>
                                @else
                                    <span class="badge rounded-pill bg-secondary-subtle text-secondary">Nonaktif</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-toggle="modal" data-bs-target="#editQuestionModal{{ $q->id }}">Edit</button>
                                    <form method="POST" action="{{ route('admin.questions.toggle', $q) }}" data-confirm="Ubah status aktif soal {{ $q->question_code }}?" data-confirm-title="Status Soal">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-forest btn-sm">{{ $q->is_active ? 'Off' : 'On' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.questions.destroy', $q) }}" data-confirm="Hapus soal {{ $q->question_code }}?" data-confirm-title="Hapus Soal" data-confirm-button="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>

                        <!-- Edit Modal -->
                        <div class="modal fade" id="editQuestionModal{{ $q->id }}" tabindex="-1">
                            <div class="modal-dialog modal-lg">
                                <form method="POST" action="{{ route('admin.questions.update', $q) }}" class="modal-content paper-card border-0">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Soal {{ $q->question_code }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body d-flex flex-column gap-3">
                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label small fw-semibold">Kode Soal</label>
                                                <input type="text" name="question_code" value="{{ $q->question_code }}" class="form-control form-control-editorial" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small fw-semibold">Dimensi</label>
                                                <select name="dimension_code" class="form-select form-select-editorial" required>
                                                    @foreach($dimensions as $dim)
                                                        <option value="{{ $dim->code }}" {{ $q->dimension_code === $dim->code ? 'selected' : '' }}>{{ $dim->code }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label small fw-semibold">Urutan Tampil</label>
                                                <input type="number" name="sort_order" value="{{ $q->sort_order }}" class="form-control form-control-editorial" required>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Teks Pernyataan</label>
                                            <textarea name="statement_text" rows="3" class="form-control form-control-editorial" required>{{ $q->statement_text }}</textarea>
                                        </div>
                                        <div class="d-flex gap-4">
                                            <div class="form-check">
                                                <input type="hidden" name="is_reversed" value="0">
                                                <input class="form-check-input" type="checkbox" name="is_reversed" value="1" id="rev{{ $q->id }}" {{ $q->is_reversed ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="rev{{ $q->id }}">Reverse-scored (6 - jawaban)</label>
                                            </div>
                                            <div class="form-check">
                                                <input type="hidden" name="is_active" value="0">
                                                <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act{{ $q->id }}" {{ $q->is_active ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="act{{ $q->id }}">Aktif</label>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-outline-forest btn-sm" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-forest btn-sm">Simpan</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $questions->links() }}</div>
    </div>

    <!-- Create Question Modal -->
    <div class="modal fade" id="createQuestionModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <form method="POST" action="{{ route('admin.questions.store') }}" class="modal-content paper-card border-0">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Pertanyaan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body d-flex flex-column gap-3">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Kode Soal</label>
                            <input type="text" name="question_code" class="form-control form-control-editorial" placeholder="EI13" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Dimensi</label>
                            <select name="dimension_code" class="form-select form-select-editorial" required>
                                @foreach($dimensions as $dim)
                                    <option value="{{ $dim->code }}">{{ $dim->code }} — {{ $dim->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label small fw-semibold">Urutan Tampil</label>
                            <input type="number" name="sort_order" value="49" class="form-control form-control-editorial" required>
                        </div>
                    </div>
                    <div>
                        <label class="form-label small fw-semibold">Teks Pernyataan</label>
                        <textarea name="statement_text" rows="3" class="form-control form-control-editorial" required></textarea>
                    </div>
                    <div class="d-flex gap-4">
                        <div class="form-check">
                            <input type="hidden" name="is_reversed" value="0">
                            <input class="form-check-input" type="checkbox" name="is_reversed" value="1" id="newRev">
                            <label class="form-check-label small" for="newRev">Reverse-scored</label>
                        </div>
                        <div class="form-check">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="newAct" checked>
                            <label class="form-check-label small" for="newAct">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-forest btn-sm">Tambah Soal</button>
                </div>
            </form>
        </div>
    </div>
@endsection
