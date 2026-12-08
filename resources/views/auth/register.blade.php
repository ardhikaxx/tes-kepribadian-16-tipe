@extends('layouts.app')

@section('title', 'Daftar Akun Gratis — ' . ($siteSettings['site_name'] ?? 'PetaDiri'))

@section('content')
    <section class="section-spacing">
        <div class="focused-container" style="max-width: 520px;">
            <div class="paper-card p-4 p-md-5">
                <div class="text-center mb-4">
                    <span class="badge-editorial mb-2">100% Gratis Selamanya</span>
                    <h1 class="h2 mb-1">Buat Akun PetaDiri</h1>
                    <p class="small text-secondary mb-0">Simpan progres tes, buka laporan lengkap 22 bagian, dan unduh PDF gratis kapan saja.</p>
                </div>

                @if(session('first_question_preview'))
                    <div class="soft-surface p-3 mb-3 small d-flex align-items-center gap-2" style="background-color: var(--forest-soft); border-color: rgba(40,91,69,0.2);">
                        <i data-lucide="check-circle" style="width:18px;height:18px;color:var(--forest);flex-shrink:0;"></i>
                        <span>Jawaban pertanyaan pertamamu sudah kami simpan dan otomatis terbawa setelah daftar.</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('register.store') }}" class="d-flex flex-column gap-3">
                    @csrf
                    <div>
                        <label for="name" class="form-label small fw-semibold">Nama Lengkap atau Nama Panggilan</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control form-control-editorial @error('name') is-invalid @enderror" placeholder="Contoh: Rania Putri" required autofocus>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label for="email" class="form-label small fw-semibold">Email Aktif</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control form-control-editorial @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div>
                        <label for="phone" class="form-label small fw-semibold">Nomor Telepon Aktif</label>
                        <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" class="form-control form-control-editorial @error('phone') is-invalid @enderror" placeholder="081234567890" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row g-3">
                        <div class="col-sm-6">
                            <label for="password" class="form-label small fw-semibold">Kata Sandi</label>
                            <input id="password" type="password" name="password" class="form-control form-control-editorial @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter" required>
                            @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-sm-6">
                            <label for="password_confirmation" class="form-label small fw-semibold">Konfirmasi Kata Sandi</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control form-control-editorial" placeholder="Ulangi kata sandi" required>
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
    </section>
@endsection
