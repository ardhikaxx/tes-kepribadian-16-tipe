@extends('layouts.app')

@section('title', 'Akses Ditolak (403) — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div class="paper-card p-4 p-md-5 text-center">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: var(--coral-soft); color: var(--coral-dark); font-weight: 700;">
                    Kode 403 &middot; Akses Dibatasi
                </span>
                <h1 class="tk-subhero-title mb-3">
                    Kamu Tidak Memiliki Akses ke <span class="tk-highlight-inline">Halaman Ini</span>
                </h1>
                <p class="text-secondary mx-auto mb-4" style="max-width: 520px;">
                    Halaman atau laporan ini hanya dapat diakses oleh pemilik akun yang bersangkutan. Silakan masuk dengan akun yang sesuai atau kembali ke beranda.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-forest">
                        <i data-lucide="home" style="width:16px;height:16px;"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn btn-outline-forest">Ke Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-forest">Masuk Akun</a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
