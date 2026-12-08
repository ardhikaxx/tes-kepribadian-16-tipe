@extends('layouts.admin')

@section('title', 'Compatibility Matrix 16x16')
@section('breadcrumb', 'Admin / Compatibility Matrix')
@section('page_title', 'Manajemen Compatibility Matrix (256 Kombinasi)')

@section('content')
    <div class="paper-card p-3 p-md-4 mb-3">
        <div class="small fw-semibold text-secondary mb-2">Pilih Tipe Utama:</div>
        <div class="d-flex flex-wrap gap-2">
            @foreach($types as $t)
                <a href="{{ route('admin.compatibility.index', ['type' => $t->type_code]) }}" class="btn btn-sm {{ $selectedType === $t->type_code ? 'btn-forest' : 'btn-outline-forest' }}">
                    {{ $t->type_code }}
                </a>
            @endforeach
        </div>
    </div>

    <div class="paper-card p-3 p-md-4">
        <h2 class="h5 mb-3">Dinamika Kecocokan untuk {{ $selectedType }}</h2>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="small text-secondary">
                    <tr>
                        <th style="width:140px;">Pasangan</th>
                        <th style="width:190px;">Tingkat Kecocokan</th>
                        <th>Catatan Hubungan</th>
                        <th class="text-end" style="width:110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($compatibilities as $item)
                        <tr>
                            <td>
                                <div class="fw-bold">{{ $item->partner_type_code }}</div>
                                <div class="small text-secondary">{{ $item->partnerType?->nickname }}</div>
                            </td>
                            <td>
                                <span class="badge-editorial border-0">{{ $item->compatibility_level }}</span>
                            </td>
                            <td class="small text-secondary">{{ $item->compatibility_note }}</td>
                            <td class="text-end">
                                <button type="button" class="btn btn-outline-forest btn-sm" data-bs-toggle="modal" data-bs-target="#compatModal{{ $item->id }}">
                                    Edit
                                </button>
                            </td>
                        </tr>

                        <div class="modal fade" id="compatModal{{ $item->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <form method="POST" action="{{ route('admin.compatibility.update', $item) }}" class="modal-content paper-card border-0">
                                    @csrf
                                    @method('PUT')
                                    <div class="modal-header">
                                        <h5 class="modal-title">{{ $item->type_code }} × {{ $item->partner_type_code }}</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body d-flex flex-column gap-3">
                                        <div>
                                            <label class="form-label small fw-semibold">Tingkat Kecocokan</label>
                                            <select name="compatibility_level" class="form-select form-select-editorial" required>
                                                @foreach($levels as $lvl)
                                                    <option value="{{ $lvl }}" {{ $item->compatibility_level === $lvl ? 'selected' : '' }}>{{ $lvl }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div>
                                            <label class="form-label small fw-semibold">Catatan Dinamika Hubungan</label>
                                            <textarea name="compatibility_note" rows="4" class="form-control form-control-editorial" required>{{ $item->compatibility_note }}</textarea>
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
    </div>
@endsection
