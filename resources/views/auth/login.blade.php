@extends('layouts.app')

@section('title', 'Masuk Akun — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="row g-4 align-items-stretch justify-content-center">
                <div class="col-lg-5">
                    <div class="paper-card p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <h1 class="h2 mb-1">Masuk ke <span class="tk-brand-font">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span></h1>
                            <p class="small text-secondary mb-0">Gunakan email atau nomor telepon aktif yang telah Anda daftarkan.</p>
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" class="d-flex flex-column gap-3">
                            @csrf
                            <div class="mb-1">
                                <label for="identifier" class="form-label small fw-semibold">Email atau Nomor Telepon</label>
                                <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}" class="form-control form-control-editorial @error('identifier') is-invalid @enderror" placeholder="nama@email.com atau 081234567890" required autofocus>
                                @error('identifier')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-1">
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <label for="password" class="form-label small fw-semibold mb-0">Kata Sandi</label>
                                    <a href="{{ route('password.request') }}" class="small fw-semibold">Lupa kata sandi?</a>
                                </div>
                                <x-password-input id="password" name="password" placeholder="Masukkan kata sandi" :invalid="$errors->has('password')" required />
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="rememberMe" {{ old('remember') ? 'checked' : '' }}>
                                <label class="form-check-label small text-secondary" for="rememberMe">
                                    Ingat sesi saya di perangkat ini
                                </label>
                            </div>

                            <button type="submit" class="btn btn-forest w-100 mt-1">
                                <span>Masuk Sekarang</span>
                                <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                            </button>
                        </form>

                        <div class="text-center small text-secondary mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                            Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold">Daftar Gratis</a>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5 d-none d-lg-block">
                    <div class="tk-auth-showcase">
                        <div>
                            <div class="d-inline-flex align-items-center gap-2 bg-white rounded-pill px-3 py-2 mb-4">
                                <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}" width="26" height="26" style="display:block;">
                                <span class="tk-brand-font" style="color: var(--ink); font-size: 1.15rem; line-height: 1;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</span>
                            </div>
                            <h2 class="h1 text-white mb-3">{{ $siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian' }}</h2>
                            <p class="mb-4" style="color: #EDE8FE;">
                                Lanjutkan sesi tes kepribadianmu, baca ulang laporan lengkap 22 bagian, atau unduh arsip PDF pribadimu kapan saja.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <span class="tk-auth-feature-pill"><i data-lucide="sparkles" style="width:14px;height:14px;"></i> 48 Pernyataan Reflektif</span>
                            <span class="tk-auth-feature-pill"><i data-lucide="book-open" style="width:14px;height:14px;"></i> 22 Bab Lengkap</span>
                            <span class="tk-auth-feature-pill"><i data-lucide="file-down" style="width:14px;height:14px;"></i> PDF Siap Unduh</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
