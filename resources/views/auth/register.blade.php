@extends('layouts.app')

@section('title', 'Daftar Akun Gratis — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="row g-4 align-items-stretch justify-content-center">
                <div class="col-lg-6">
                    <div class="paper-card p-4 p-md-5 h-100">
                        <div class="mb-4">
                            <span class="badge-editorial mb-2">100% Gratis Selamanya</span>
                            <h1 class="h2 mb-1">Buat Akun <span class="tk-brand-font">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span></h1>
                            <p class="small text-secondary mb-0">Simpan progres tes, buka laporan lengkap 22 bagian, dan unduh PDF gratis kapan saja.</p>
                        </div>

                        @if(session('first_question_preview'))
                            <div class="soft-surface p-3 mb-3 small d-flex align-items-center gap-2" style="background-color: var(--mint-soft); border-color: rgba(46,196,182,0.3); color: var(--mint-dark);">
                                <i data-lucide="check-circle" style="width:18px;height:18px;flex-shrink:0;"></i>
                                <span>Jawaban pertanyaan pertamamu sudah kami simpan dan otomatis terbawa setelah daftar.</span>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('register.store') }}" class="d-flex flex-column gap-3">
                            @csrf
                            <div class="mb-1">
                                <label for="name" class="form-label small fw-semibold">Nama Lengkap atau Nama Panggilan</label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control form-control-editorial @error('name') is-invalid @enderror" placeholder="Contoh: Rania Putri" required autofocus>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="email" class="form-label small fw-semibold">Email Aktif</label>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-editorial @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="phone" class="form-label small fw-semibold">Nomor Telepon Aktif</label>
                                    <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control form-control-editorial @error('phone') is-invalid @enderror" placeholder="081234567890" required>
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                                    <x-password-input id="password" name="password" placeholder="Minimal 8 karakter" :invalid="$errors->has('password')" required />
                                    @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                                    <x-password-input id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi" required />
                                </div>
                            </div>

                            <button type="submit" class="btn btn-forest w-100 mt-2">
                                <span>Daftar &amp; Mulai Tes Gratis</span>
                                <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                            </button>
                        </form>

                        <div class="text-center small text-secondary mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                            Sudah memiliki akun? <a href="{{ route('login') }}" class="fw-semibold">Masuk di sini</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 d-none d-lg-block">
                    <div class="tk-auth-showcase">
                        <div>
                            <div class="d-inline-flex align-items-center gap-2 bg-white rounded-pill px-3 py-2 mb-4">
                                <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}" width="26" height="26" style="display:block;">
                                <span class="tk-brand-font" style="color: var(--ink); font-size: 1.15rem; line-height: 1;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span>
                            </div>
                            <h2 class="h2 text-white mb-3">Mulai Perjalanan Mengenal Dirimu.</h2>
                            <p class="small mb-4" style="color: #EDE8FE;">
                                Cukup 8–10 menit untuk menjawab 48 pernyataan reflektif dan bawa pulang laporan lengkap 22 bagian serta PDF pribadi.
                            </p>
                        </div>

                        <div class="d-flex flex-column gap-2">
                            <span class="tk-auth-feature-pill"><i data-lucide="clock" style="width:14px;height:14px;"></i> Progres Tersimpan Otomatis</span>
                            <span class="tk-auth-feature-pill"><i data-lucide="git-compare" style="width:14px;height:14px;"></i> Compatibility Matrix 16 Tipe</span>
                            <span class="tk-auth-feature-pill"><i data-lucide="shield-check" style="width:14px;height:14px;"></i> Privasi Terjaga &amp; Gratis</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
