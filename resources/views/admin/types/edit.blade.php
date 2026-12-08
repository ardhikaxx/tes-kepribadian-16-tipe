@extends('layouts.admin')

@section('title', 'Edit Tipe ' . $type->type_code)
@section('breadcrumb', 'Admin / 16 Tipe / ' . $type->type_code)
@section('page_title', 'Edit Tipe ' . $type->type_code . ' — ' . $type->nickname)

@section('content')
    <div class="paper-card p-4">
        <form method="POST" action="{{ route('admin.types.update', $type->type_code) }}" enctype="multipart/form-data" class="d-flex flex-column gap-4">
            @csrf
            @method('PUT')

            <div class="row g-3 align-items-center">
                <div class="col-md-2 text-center">
                    <img src="{{ $type->illustration_url }}" alt="{{ $type->type_code }}" class="img-fluid" style="max-height:110px;">
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Julukan Indonesia</label>
                    <input type="text" name="nickname" value="{{ old('nickname', $type->nickname) }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Keluarga Besar</label>
                    <select name="family_name" class="form-select form-select-editorial" required>
                        @foreach(['Analis', 'Diplomat', 'Penjaga', 'Penjelajah'] as $fam)
                            <option value="{{ $fam }}" {{ old('family_name', $type->family_name) === $fam ? 'selected' : '' }}>{{ $fam }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Urutan dalam Keluarga</label>
                    <input type="number" min="1" max="4" name="family_order" value="{{ old('family_order', $type->family_order) }}" class="form-control form-control-editorial" required>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label small fw-semibold">Ringkasan Singkat</label>
                    <textarea name="short_summary" rows="2" class="form-control form-control-editorial" required>{{ old('short_summary', $type->short_summary) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Unggah Ilustrasi Baru (Opsional)</label>
                    <input type="file" name="illustration" class="form-control form-control-editorial" accept=".jpg,.jpeg,.png,.webp,.svg">
                    <div class="form-text small">JPG, PNG, WEBP, atau SVG maks 2MB.</div>
                </div>
            </div>

            <div class="row g-4">
                <div class="col-lg-6">
                    <h3 class="h6 fw-bold mb-2">Kekuatan Utama</h3>
                    @foreach(($type->strengths_json ?? []) as $idx => $item)
                        <div class="soft-surface p-3 mb-2">
                            <input type="text" name="strength_titles[]" value="{{ $item['title'] ?? '' }}" class="form-control form-control-editorial mb-2" placeholder="Judul kekuatan" required>
                            <textarea name="strength_descs[]" rows="2" class="form-control form-control-editorial" placeholder="Penjelasan" required>{{ $item['desc'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>

                <div class="col-lg-6">
                    <h3 class="h6 fw-bold mb-2">Titik Buta</h3>
                    @foreach(($type->blindspots_json ?? []) as $idx => $item)
                        <div class="soft-surface p-3 mb-2">
                            <input type="text" name="blindspot_titles[]" value="{{ $item['title'] ?? '' }}" class="form-control form-control-editorial mb-2" placeholder="Judul titik buta" required>
                            <textarea name="blindspot_descs[]" rows="2" class="form-control form-control-editorial" placeholder="Penjelasan" required>{{ $item['desc'] ?? '' }}</textarea>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <label class="form-label small fw-semibold">Eksperimen Mingguan</label>
                <textarea name="weekly_experiment" rows="3" class="form-control form-control-editorial" required>{{ old('weekly_experiment', $type->weekly_experiment) }}</textarea>
            </div>

            <div>
                <label class="form-label small fw-semibold">Konten Editorial Mendalam (HTML diperbolehkan)</label>
                <textarea name="editorial_content" rows="9" class="form-control form-control-editorial font-monospace small" required>{{ old('editorial_content', $type->editorial_content) }}</textarea>
            </div>

            <div class="d-flex justify-content-between">
                <a href="{{ route('admin.types.index') }}" class="btn btn-outline-forest">Kembali</a>
                <button type="submit" class="btn btn-forest">Simpan Perubahan Tipe</button>
            </div>
        </form>
    </div>
@endsection
