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
                                <div class="d-inline-flex align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-toggle="modal" data-bs-target="#editQuestionModal{{ $q->id }}">Edit</button>
                                    <form method="POST" action="{{ route('admin.questions.toggle', $q) }}" class="d-inline-flex m-0" data-confirm="Ubah status aktif soal {{ $q->question_code }}?" data-confirm-title="Status Soal">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-outline-forest btn-sm">{{ $q->is_active ? 'Off' : 'On' }}</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.questions.destroy', $q) }}" class="d-inline-flex m-0" data-confirm="Hapus soal {{ $q->question_code }}?" data-confirm-title="Hapus Soal" data-confirm-button="Ya, Hapus">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $questions->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>

    <!-- Edit Question Modals -->
    @foreach($questions as $q)
        <x-admin-modal
            id="editQuestionModal{{ $q->id }}"
            title="Edit Soal {{ $q->question_code }}"
            subtitle="Sesuaikan teks pernyataan, dimensi, urutan tampil, atau arah skoring."
            badge="Dimensi {{ $q->dimension_code }} · #{{ $q->sort_order }}"
            icon="file-pen-line"
            tone="mint"
            size="lg"
            :action="route('admin.questions.update', $q)"
            method="PUT"
            submitLabel="Simpan Perubahan"
            submitIcon="save"
        >
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Kode Soal</label>
                    <input type="text" name="question_code" value="{{ $q->question_code }}" class="form-control form-control-editorial font-monospace" maxlength="20" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Dimensi</label>
                    <select name="dimension_code" class="form-select form-select-editorial" required>
                        @foreach($dimensions as $dim)
                            <option value="{{ $dim->code }}" {{ $q->dimension_code === $dim->code ? 'selected' : '' }}>{{ $dim->code }} — {{ $dim->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="{{ $q->sort_order }}" min="1" max="999" class="form-control form-control-editorial" required>
                </div>
            </div>

            <div>
                <label class="form-label small fw-semibold">Teks Pernyataan</label>
                <textarea name="statement_text" rows="3" minlength="10" maxlength="1000" class="form-control form-control-editorial" required>{{ $q->statement_text }}</textarea>
                <div class="form-text small text-secondary">Minimal 10 karakter; gunakan kalimat reflektif yang netral dan mudah dipahami.</div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <div class="tk-modal-option-card h-100">
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="is_reversed" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_reversed" value="1" id="rev{{ $q->id }}" {{ $q->is_reversed ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="rev{{ $q->id }}">Reverse-scored (6 − jawaban)</label>
                        </div>
                        <div class="small text-secondary mt-1">Aktifkan jika pernyataan mengarah ke kutub berlawanan pada dimensi.</div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="tk-modal-option-card h-100">
                        <div class="form-check form-switch mb-0">
                            <input type="hidden" name="is_active" value="0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="act{{ $q->id }}" {{ $q->is_active ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold" for="act{{ $q->id }}">Soal Aktif di Kuis</label>
                        </div>
                        <div class="small text-secondary mt-1">Hanya soal aktif yang ditampilkan kepada peserta tes baru.</div>
                    </div>
                </div>
            </div>
        </x-admin-modal>
    @endforeach

    <!-- Create Question Modal -->
    <x-admin-modal
        id="createQuestionModal"
        title="Tambah Pertanyaan Baru"
        subtitle="Tambahkan item pernyataan reflektif ke dalam bank soal kuis kepribadian."
        badge="Bank Soal"
        icon="list-plus"
        tone="violet"
        size="lg"
        :action="route('admin.questions.store')"
        method="POST"
        submitLabel="Tambah Soal"
        submitIcon="plus"
    >
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kode Soal</label>
                <input type="text" name="question_code" class="form-control form-control-editorial font-monospace" placeholder="EI13" maxlength="20" required>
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
                <input type="number" name="sort_order" value="49" min="1" max="999" class="form-control form-control-editorial" required>
            </div>
        </div>

        <div>
            <label class="form-label small fw-semibold">Teks Pernyataan</label>
            <textarea name="statement_text" rows="3" minlength="10" maxlength="1000" class="form-control form-control-editorial" placeholder="Contoh: Saya merasa berenergi setelah berdiskusi ide dengan banyak orang." required></textarea>
            <div class="form-text small text-secondary">Minimal 10 karakter; skala pilihan peserta adalah 1 (Sangat Tidak Setuju) hingga 5 (Sangat Setuju).</div>
        </div>

        <div class="row g-3">
            <div class="col-md-6">
                <div class="tk-modal-option-card h-100">
                    <div class="form-check form-switch mb-0">
                        <input type="hidden" name="is_reversed" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_reversed" value="1" id="newRev">
                        <label class="form-check-label small fw-semibold" for="newRev">Reverse-scored (6 − jawaban)</label>
                    </div>
                    <div class="small text-secondary mt-1">Gunakan untuk pernyataan dengan arah makna kebalikan dari kutub utama.</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="tk-modal-option-card h-100">
                    <div class="form-check form-switch mb-0">
                        <input type="hidden" name="is_active" value="0">
                        <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="newAct" checked>
                        <label class="form-check-label small fw-semibold" for="newAct">Aktifkan Soal Sekarang</label>
                    </div>
                    <div class="small text-secondary mt-1">Jika aktif, soal langsung masuk ke alur kuis sesuai nomor urutnya.</div>
                </div>
            </div>
        </div>
    </x-admin-modal>
@endsection
