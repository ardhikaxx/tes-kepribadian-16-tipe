@extends('layouts.admin')

@section('title', 'Pengaturan Situs & Skoring')
@section('breadcrumb', 'Admin / Pengaturan')
@section('page_title', 'Pengaturan Situs & Konfigurasi Skoring')
@section('page_title_mobile', 'Pengaturan')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" class="d-flex flex-column gap-4">
        @csrf
        @method('PUT')

        <div class="paper-card p-4">
            <h2 class="h5 mb-3">Identitas Situs &amp; Konten Beranda</h2>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Nama Situs</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? 'TipeKamu') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Tagline</label>
                    <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Headline Hero Beranda</label>
                    <input type="text" name="hero_headline" value="{{ old('hero_headline', $settings['hero_headline'] ?? '') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Deskripsi Hero Beranda</label>
                    <textarea name="hero_subtitle" rows="2" class="form-control form-control-editorial" required>{{ old('hero_subtitle', $settings['hero_subtitle'] ?? '') }}</textarea>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Estimasi Waktu Tes</label>
                    <input type="text" name="estimated_duration" value="{{ old('estimated_duration', $settings['estimated_duration'] ?? '8–12 menit') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Statistik Peserta</label>
                    <input type="text" name="participant_count" value="{{ old('participant_count', $settings['participant_count'] ?? '48.200+') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Statistik PDF Diunduh</label>
                    <input type="text" name="reports_downloaded" value="{{ old('reports_downloaded', $settings['reports_downloaded'] ?? '31.500+') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label small fw-semibold">Tingkat Kepuasan</label>
                    <input type="text" name="satisfaction_rate" value="{{ old('satisfaction_rate', $settings['satisfaction_rate'] ?? '96%') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-12">
                    <label class="form-label small fw-semibold">Disclaimer Non-Klinis</label>
                    <textarea name="disclaimer_text" rows="2" class="form-control form-control-editorial" required>{{ old('disclaimer_text', $settings['disclaimer_text'] ?? '') }}</textarea>
                </div>
            </div>
        </div>

        <div class="paper-card p-4">
            <h2 class="h5 mb-3">Instruksi Checkpoint &amp; Kontak Resmi</h2>
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Instruksi Checkpoint 1 (Soal 15)</label>
                    <textarea name="checkpoint_1_instruction" rows="3" class="form-control form-control-editorial" required>{{ old('checkpoint_1_instruction', $settings['checkpoint_1_instruction'] ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Instruksi Checkpoint 2 (Soal 30)</label>
                    <textarea name="checkpoint_2_instruction" rows="3" class="form-control form-control-editorial" required>{{ old('checkpoint_2_instruction', $settings['checkpoint_2_instruction'] ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Instruksi Checkpoint 3 (Soal 45)</label>
                    <textarea name="checkpoint_3_instruction" rows="3" class="form-control form-control-editorial" required>{{ old('checkpoint_3_instruction', $settings['checkpoint_3_instruction'] ?? '') }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Email Resmi</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Telepon / WhatsApp</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label small fw-semibold">Alamat Redaksi</label>
                    <input type="text" name="contact_address" value="{{ old('contact_address', $settings['contact_address'] ?? '') }}" class="form-control form-control-editorial" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Google Search Console Verification Code (Opsional)</label>
                    <input type="text" name="google_site_verification" value="{{ old('google_site_verification', $settings['google_site_verification'] ?? '') }}" class="form-control form-control-editorial" placeholder="Contoh: abc123xyz... (isi nilai content saja)">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold">Bing Webmaster Verification Code (Opsional)</label>
                    <input type="text" name="bing_site_verification" value="{{ old('bing_site_verification', $settings['bing_site_verification'] ?? '') }}" class="form-control form-control-editorial" placeholder="Isi nilai content msvalidate.01 (opsional)">
                </div>
            </div>
        </div>

        <div class="paper-card p-3 p-md-4">
            <h2 class="h5 mb-3">Parameter Algoritma Skoring per Dimensi</h2>
            <div class="table-responsive tk-responsive-table">
                <table class="table align-middle mb-0">
                    <thead class="small text-secondary">
                        <tr>
                            <th>Dimensi</th>
                            <th>Kutub Negatif / Positif</th>
                            <th style="width:200px;">Midpoint Threshold (0–50)</th>
                            <th style="width:180px;">Tie-Breaker (Jika h = 0)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dimensions as $dim)
                            <tr>
                                <td data-label="Dimensi" class="tk-cell-full tk-order-1 fw-bold">{{ $dim->code }} · {{ $dim->name }}</td>
                                <td data-label="Kutub Negatif / Positif" class="tk-cell-boxed tk-order-2 small text-secondary">{{ $dim->low_letter }} ({{ $dim->low_label }}) / {{ $dim->high_letter }} ({{ $dim->high_label }})</td>
                                <td data-label="Midpoint (0–50)" class="tk-cell-span-3 tk-order-3">
                                    <input type="number" min="0" max="50" name="dimensions[{{ $dim->code }}][midpoint_threshold]" value="{{ $dim->midpoint_threshold }}" class="form-control form-control-editorial" required>
                                </td>
                                <td data-label="Tie-Breaker" class="tk-cell-span-3 tk-order-4">
                                    <select name="dimensions[{{ $dim->code }}][tie_break_letter]" class="form-select form-select-editorial" required>
                                        <option value="{{ $dim->high_letter }}" {{ $dim->tie_break_letter === $dim->high_letter ? 'selected' : '' }}>{{ $dim->high_letter }} ({{ $dim->high_label }})</option>
                                        <option value="{{ $dim->low_letter }}" {{ $dim->tie_break_letter === $dim->low_letter ? 'selected' : '' }}>{{ $dim->low_letter }} ({{ $dim->low_label }})</option>
                                    </select>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="d-flex justify-content-end">
            <button type="submit" class="btn btn-forest">Simpan Semua Pengaturan</button>
        </div>
    </form>
@endsection
