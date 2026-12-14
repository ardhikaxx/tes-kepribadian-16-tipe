@extends('layouts.admin')

@section('title', 'Compatibility Matrix 16x16')
@section('breadcrumb', 'Admin / Compatibility Matrix')
@section('breadcrumb_mobile', 'Admin / Matrix')
@section('page_title', 'Manajemen Compatibility Matrix (256 Kombinasi)')
@section('page_title_mobile', 'Kecocokan 16×16')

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
        <div class="table-responsive tk-responsive-table">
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
                            <td data-label="Pasangan" class="tk-cell-span-3 tk-order-1">
                                <div class="fw-bold">{{ $item->partner_type_code }}</div>
                                <div class="small text-secondary">{{ $item->partnerType?->nickname }}</div>
                            </td>
                            <td data-label="Tingkat Kecocokan" class="tk-cell-span-3 tk-cell-end tk-order-2">
                                <span class="badge-editorial border-0">{{ $item->compatibility_level }}</span>
                            </td>
                            <td data-label="Catatan Hubungan" class="tk-cell-boxed tk-order-3 small text-secondary">{{ $item->compatibility_note }}</td>
                            <td data-label="Aksi" class="text-end tk-cell-actions tk-order-4">
                                <div class="d-inline-flex flex-wrap align-items-center justify-content-end gap-2">
                                    <button type="button" class="btn btn-outline-forest btn-sm" data-bs-toggle="modal" data-bs-target="#compatModal{{ $item->id }}">
                                        Edit
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $compatibilities->onEachSide(1)->links('components.pagination-numbers') }}</div>
    </div>

    <!-- Edit Compatibility Modals -->
    @foreach($compatibilities as $item)
        <x-admin-modal
            id="compatModal{{ $item->id }}"
            title="Edit Kecocokan {{ $item->type_code }} × {{ $item->partner_type_code }}"
            subtitle="Pasangan: {{ $item->partner_type_code }}{{ $item->partnerType?->nickname ? ' (' . $item->partnerType->nickname . ')' : '' }}"
            badge="{{ $item->type_code }} × {{ $item->partner_type_code }}"
            icon="git-compare"
            tone="sunshine"
            :action="route('admin.compatibility.update', $item)"
            method="PUT"
            submitLabel="Simpan Perubahan"
            submitIcon="save"
        >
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
                <textarea name="compatibility_note" rows="5" minlength="15" maxlength="2000" class="form-control form-control-editorial" required>{{ $item->compatibility_note }}</textarea>
                <div class="form-text small text-secondary">Minimal 15 karakter. Jelaskan kekuatan bersama dan tantangan yang perlu disadari pasangan tipe ini.</div>
            </div>
        </x-admin-modal>
    @endforeach
@endsection
