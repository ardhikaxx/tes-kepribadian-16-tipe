@extends('layouts.app')

@section('title', 'Halaman Tidak Ditemukan (404) — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('robots', 'noindex, nofollow')

@section('content')
    <section class="tk-subhero tk-subhero-analis pb-5">
        <div class="focused-container position-relative" style="z-index: 2;">
            <div class="paper-card p-4 p-md-5 text-center">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: var(--sunshine-soft); color: var(--sunshine-dark); font-weight: 700;">
                    Kode 404 &middot; Halaman Tidak Ditemukan
                </span>
                <h1 class="tk-subhero-title mb-3">
                    Halaman yang Kamu Cari <span class="tk-highlight-inline">Tidak Tersedia</span>
                </h1>
                <p class="text-secondary mx-auto mb-4" style="max-width: 520px;">
                    Tautan mungkin sudah dipindahkan, salah ketik, atau halaman tersebut sudah tidak aktif. Kamu bisa kembali ke beranda atau menjelajahi 16 tipe kepribadian.
                </p>
                <div class="d-flex flex-wrap justify-content-center gap-2">
                    <a href="{{ route('home') }}" class="btn btn-forest">
                        <i data-lucide="home" style="width:16px;height:16px;"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                    <a href="{{ route('atlas') }}" class="btn btn-outline-forest">Lihat 16 Tipe</a>
                    <a href="{{ route('blog.index') }}" class="btn btn-outline-forest">Baca Artikel</a>
                </div>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>
@endsection
