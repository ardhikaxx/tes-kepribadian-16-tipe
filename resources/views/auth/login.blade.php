@extends('layouts.app')

@section('title', 'Masuk Akun — ' . ($siteSettings['site_name'] ?? 'PetaDiri'))

@section('content')
    <section class="section-spacing">
        <div class="focused-container" style="max-width: 480px;">
            <div class="paper-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge-editorial mb-2">Selamat Datang Kembali</span>
                    <h1 class="h2 mb-1">Masuk ke {{ $siteSettings['site_name'] ?? 'PetaDiri' }}</h1>
                    <p class="small text-secondary mb-0">Gunakan email atau nomor telepon aktif yang telah Anda daftarkan.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div>
                        <label for="identifier" class="form-label small fw-semibold">Email atau Nomor Telepon</label>
                        <input id="identifier" type="text" name="identifier" value="{{ old('identifier') }}" class="form-control form-control-editorial @error('identifier') is-invalid @enderror" placeholder="nama@email.com atau 081234567890" required autofocus>
                        @error('identifier')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                        <input id="password" type="password" name="password" class="form-control form-control-editorial @error('password') is-invalid @enderror" placeholder="Masukkan kata sandi" required>
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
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
    </section>
@endsection
