@extends('layouts.app')

@section('title', 'Reset Kata Sandi — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <div class="row g-4 align-items-stretch justify-content-center">
                <div class="col-lg-5">
                    <div class="paper-card p-4 p-md-5 h-100 d-flex flex-column justify-content-center">
                        <div class="mb-4">
                            <span class="badge rounded-pill px-3 py-2 mb-2" style="background-color: var(--mint-soft); color: var(--mint-dark); font-weight: 700;">
                                Langkah 2 dari 2 · Kata Sandi Baru
                            </span>
                            <h1 class="h2 mb-1">Ubah Kata Sandi Baru</h1>
                            <p class="small text-secondary mb-0">
                                Email <strong>{{ $email }}</strong> telah terverifikasi. Silakan masukkan kata sandi baru Anda.
                            </p>
                        </div>

                        <form method="POST" action="{{ route('password.update') }}" class="d-flex flex-column gap-3">
                            @csrf
                            <input type="hidden" name="reset_token" value="{{ $resetToken }}">

                            <div class="mb-1">
                                <label for="password" class="form-label small fw-semibold">Kata Sandi Baru</label>
                                <x-password-input id="password" name="password" placeholder="Minimal 8 karakter" :invalid="$errors->has('password')" required autofocus />
                                @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-1">
                                <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi Baru</label>
                                <x-password-input id="password_confirmation" name="password_confirmation" placeholder="Ulangi kata sandi baru" :invalid="$errors->has('password_confirmation')" required />
                                @error('password_confirmation')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </div>

                            <button type="submit" class="btn btn-forest w-100 mt-1">
                                <span>Simpan Kata Sandi Baru</span>
                                <i data-lucide="check" style="width:17px;height:17px;"></i>
                            </button>
                        </form>

                        <div class="text-center small text-secondary mt-4 pt-3 border-top" style="border-color: var(--border-subtle) !important;">
                            Ingin ganti email? <a href="{{ route('password.request') }}" class="fw-semibold">Verifikasi Ulang</a>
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
                            <h2 class="h1 text-white mb-3">Satu Langkah Lagi Menuju Akun Anda.</h2>
                            <p class="mb-4" style="color: #EDE8FE;">
                                Gunakan kombinasi kata sandi baru minimal 8 karakter yang mudah Anda ingat namun aman. Setelah disimpan, Anda akan diarahkan kembali ke halaman masuk.
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <span class="tk-auth-feature-pill"><i data-lucide="lock" style="width:14px;height:14px;"></i> Minimal 8 Karakter</span>
                            <span class="tk-auth-feature-pill"><i data-lucide="shield-check" style="width:14px;height:14px;"></i> Terenkripsi Aman</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
