@extends('layouts.app')

@section('title', 'Lupa Kata Sandi — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="row g-4 align-items-stretch justify-content-center">
                <div class="col-lg-5">
                    <div class="paper-card p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: var(--violet-soft); color: var(--violet-dark); font-weight: 700;">
                                Langkah 1 dari 2 · Verifikasi Email
                            </span>
                            <h1 class="h2 mb-1">Lupa Kata Sandi</h1>
                            <p class="small text-secondary mb-0">
                                Masukkan alamat email akun Anda (pengguna maupun admin) untuk verifikasi sebelum mengatur kata sandi baru.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('password.verify-email') }}" class="d-flex flex-column gap-3">
                            @csrf
                            <div class="mb-1">
                                <label for="email" class="form-label small fw-semibold">Email Terdaftar</label>
                                <input
                                    id="email"
                                    type="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    class="form-control form-control-editorial @error('email') is-invalid @enderror"
                                    placeholder="nama@email.com"
                                    required
                                    autofocus
                                >
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <button type="submit" class="btn btn-forest w-100 mt-1">
                                <span>Verifikasi Email</span>
                                <i data-lucide="arrow-right" style="width:17px;height:17px;"></i>
                            </button>
                        </form>

                        <div class="text-center small text-secondary mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                            Ingat kata sandi Anda? <a href="{{ route('login') }}" class="fw-semibold">Kembali ke Masuk</a>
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
                            <h2 class="h1 text-white mb-3">Pulihkan Akses Akun Anda.</h2>
                            <p class="mb-4" style="color: #EDE8FE;">
                                Sistem akan memverifikasi apakah email Anda terdaftar di basis data kami. Setelah terverifikasi, Anda dapat langsung membuat kata sandi baru.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <span class="tk-auth-feature-pill"><i data-lucide="mail-check" style="width:14px;height:14px;"></i> Verifikasi Email Akun</span>
                            <span class="tk-auth-feature-pill"><i data-lucide="key-round" style="width:14px;height:14px;"></i> Buat Kata Sandi Baru</span>
                            <span class="tk-auth-feature-pill"><i data-lucide="shield-check" style="width:14px;height:14px;"></i> Masuk Kembali Aman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
