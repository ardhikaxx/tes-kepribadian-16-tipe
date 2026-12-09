@extends('layouts.app')

@section('title', 'Personalisasi Konteks Laporan — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div class="paper-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge-editorial mb-2">Langkah Terakhir · Personalisasi Gratis</span>
                    <h1 class="h2 mb-2">Sesuaikan Konteks Laporanmu</h1>
                    <p class="small text-secondary mb-0">
                        Seluruh 48 pernyataan telah selesai. Informasi di bawah ini <strong>tidak mengubah kode tipe kepribadianmu</strong>, melainkan membuat contoh rekomendasi karier, studi, dan keluarga di laporan 22 bagian terasa lebih relevan. Anda boleh melewati pertanyaan yang tidak ingin dijawab.
                    </p>
                </div>

                <form method="POST" action="{{ route('tes.konteks.store', $session) }}" id="contextStepForm">
                    @csrf

                    <!-- Step Indicators -->
                    <div class="d-flex justify-content-center gap-2 mb-4">
                        <span class="badge-editorial context-pill active" data-step-pill="1">1. Nama &amp; Visual</span>
                        <span class="badge-editorial context-pill" data-step-pill="2" style="opacity:0.55;">2. Pekerjaan/Studi</span>
                        <span class="badge-editorial context-pill" data-step-pill="3" style="opacity:0.55;">3. Konteks Keluarga</span>
                    </div>

                    <!-- Step 1 -->
                    <div class="context-step" data-step="1">
                        <div class="mb-3">
                            <label for="preferred_name" class="form-label fw-semibold">Nama Panggilan di Sampul Laporan</label>
                            <input type="text" id="preferred_name" name="preferred_name" value="{{ old('preferred_name', $session->preferred_name ?: $user->name) }}" class="form-control form-control-editorial" placeholder="Nama panggilan Anda">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block mb-1">Pilihan Visual Sampul Laporan</label>
                            <p class="small text-secondary mb-2">Data ini hanya digunakan untuk menyesuaikan tampilan sampul laporan dan PDF Anda.</p>
                            <div class="row g-2">
                                @foreach(['Perempuan', 'Laki-laki', 'Lewati'] as $genderOpt)
                                    <div class="col-4">
                                        <label class="soft-surface p-3 d-block text-center cursor-pointer" style="cursor:pointer;">
                                            <input type="radio" name="gender" value="{{ $genderOpt }}" class="form-check-input me-1" {{ old('gender', $session->gender ?: 'Lewati') === $genderOpt ? 'checked' : '' }}>
                                            <span class="small fw-semibold">{{ $genderOpt }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button type="button" class="btn btn-forest" data-next-step="2">
                                <span>Lanjut ke Langkah 2</span>
                                <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 2 -->
                    <div class="context-step d-none" data-step="2">
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block mb-2">Situasi Pekerjaan atau Studi Saat Ini</label>
                            @php
                                $workOptions = [
                                    'Pelajar/Mahasiswa',
                                    'Bekerja penuh waktu',
                                    'Bekerja paruh waktu',
                                    'Freelancer',
                                    'Wirausaha',
                                    'Sedang mencari pekerjaan',
                                    'Lainnya',
                                    'Lewati',
                                ];
                            @endphp
                            <div class="row g-2">
                                @foreach($workOptions as $opt)
                                    <div class="col-sm-6">
                                        <label class="soft-surface p-3 d-flex align-items-center gap-2" style="cursor:pointer;">
                                            <input type="radio" name="work_situation" value="{{ $opt }}" class="form-check-input mt-0" {{ old('work_situation', $session->work_situation ?: 'Lewati') === $opt ? 'checked' : '' }}>
                                            <span class="small fw-medium">{{ $opt }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-forest" data-prev-step="1">Kembali</button>
                            <button type="button" class="btn btn-forest" data-next-step="3">
                                <span>Lanjut ke Langkah 3</span>
                                <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Step 3 -->
                    <div class="context-step d-none" data-step="3">
                        <div class="mb-4">
                            <label class="form-label fw-semibold d-block mb-2">Konteks Keluarga &amp; Tempat Tinggal Saat Ini</label>
                            @php
                                $familyOptions = [
                                    'Tinggal bersama orang tua',
                                    'Tinggal bersama pasangan',
                                    'Tinggal sendiri',
                                    'Tinggal bersama keluarga',
                                    'Lainnya',
                                    'Lewati',
                                ];
                            @endphp
                            <div class="row g-2">
                                @foreach($familyOptions as $opt)
                                    <div class="col-sm-6">
                                        <label class="soft-surface p-3 d-flex align-items-center gap-2" style="cursor:pointer;">
                                            <input type="radio" name="family_context" value="{{ $opt }}" class="form-check-input mt-0" {{ old('family_context', $session->family_context ?: 'Lewati') === $opt ? 'checked' : '' }}>
                                            <span class="small fw-medium">{{ $opt }}</span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <div class="d-flex flex-wrap justify-content-between gap-2">
                            <button type="button" class="btn btn-outline-forest" data-prev-step="2">Kembali</button>
                            <button type="submit" class="btn btn-forest">
                                <span>Susun Hasil &amp; Laporan 22 Bagian</span>
                                <i data-lucide="sparkles" style="width:17px;height:17px;"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const steps = document.querySelectorAll('.context-step');
            const pills = document.querySelectorAll('.context-pill');

            function goToStep(stepNum) {
                steps.forEach(s => s.classList.toggle('d-none', Number(s.dataset.step) !== stepNum));
                pills.forEach(p => {
                    const active = Number(p.dataset.stepPill) === stepNum;
                    p.style.opacity = active ? '1' : '0.55';
                });
            }

            document.querySelectorAll('[data-next-step], [data-prev-step]').forEach(btn => {
                btn.addEventListener('click', function () {
                    const target = Number(btn.dataset.nextStep || btn.dataset.prevStep);
                    goToStep(target);
                });
            });
        });
    </script>
@endpush
