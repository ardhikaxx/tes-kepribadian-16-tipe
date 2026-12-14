@extends('layouts.app')

@section('title', 'Sesi Halaman Berakhir (419) — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div class="paper-card p-4 p-md-5 text-center">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: var(--violet-soft); color: var(--violet-dark); font-weight: 700;">
                    Kode 419 &middot; Sesi Kedaluwarsa
                </span>
                <h1 class="tk-subhero-title mb-3">
                    Sesi Formulir Telah <span class="tk-highlight-inline">Berakhir</span>
                </h1>
                <p class="text-secondary mx-auto mb-4" style="max-width: 520px;">
                    Demi keamanan, token sesi halaman telah kedaluwarsa karena terlalu lama dibuka. Muat ulang halaman sebelumnya atau kembali ke beranda untuk melanjutkan.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn btn-forest">
                        <i data-lucide="rotate-ccw" style="width:16px;height:16px;"></i>
                        <span>Kembali &amp; Muat Ulang</span>
                    </a>
                    <a href="{{ route('home') }}" class="btn btn-outline-forest">Ke Beranda</a>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
