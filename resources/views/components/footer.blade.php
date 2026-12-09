@php
    $siteName = $siteSettings['site_name'] ?? 'TipeKamu';
    $tagline = $siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian';
    $disclaimer = $siteSettings['disclaimer_text'] ?? 'Asesmen bersifat reflektif untuk pengembangan diri, bukan diagnosis medis atau klinis.';
@endphp
<footer class="site-footer">
    <div class="editorial-container">
        <div class="row g-4 pb-4 border-bottom" style="border-color: var(--border-subtle) !important;">
            <div class="col-lg-5">
                <a href="{{ route('home') }}" class="brand-mark text-decoration-none mb-2">
                    <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteName }}" class="brand-logo-img" width="36" height="36">
                    <span class="tk-brand-font" style="font-size: 1.65rem;">{{ $siteName }}</span>
                </a>
                <p class="text-secondary small mt-2 mb-3" style="max-width: 380px;">{{ $tagline }}</p>
                <p class="text-muted small mb-0" style="max-width: 400px;">{{ $disclaimer }}</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6 class="fw-bold mb-3">Jelajahi</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ route('atlas') }}" class="text-secondary">Atlas 16 Tipe</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-secondary">Jurnal &amp; Artikel</a></li>
                    <li><a href="{{ route('page.tentang') }}" class="text-secondary">Tentang Kami</a></li>
                    <li><a href="{{ route('tes.start') }}" class="text-secondary">Mulai Tes Gratis</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h6 class="fw-bold mb-3">Transparansi &amp; Bantuan</h6>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ route('page.redaksi') }}" class="text-secondary">Standar Redaksi</a></li>
                    <li><a href="{{ route('page.privasi') }}" class="text-secondary">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('page.ketentuan') }}" class="text-secondary">Ketentuan Penggunaan</a></li>
                    <li><a href="{{ route('page.bantuan') }}" class="text-secondary">Bantuan &amp; Kontak</a></li>
                </ul>
            </div>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 pt-3 small text-secondary">
            <span>&copy; {{ date('Y') }} <span class="tk-brand-font" style="font-size: 1.05em;">{{ $siteName }}</span>. 100% Gratis untuk semua pengguna.</span>
            <span>Disusun dengan pendekatan editorial berbahasa Indonesia.</span>
        </div>
    </div>
</footer>
