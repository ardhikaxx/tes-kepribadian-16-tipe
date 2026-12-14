@php
    $siteName = $siteSettings['site_name'] ?? 'TipeKamu';
    $tagline = $siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian';
    $disclaimer = $siteSettings['disclaimer_text'] ?? 'Asesmen bersifat reflektif untuk pengembangan diri, bukan diagnosis medis atau klinis.';
@endphp
<footer class="site-footer">
    <div class="editorial-container">
        <div class="row g-4 pb-4 border-bottom" style="border-color: var(--border-subtle) !important;">
            <div class="col-lg-4">
                <a href="{{ route('home') }}" class="brand-mark text-decoration-none mb-2">
                    <img src="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}" alt="Logo {{ $siteName }}" class="brand-logo-img" width="36" height="36">
                    <span class="tk-brand-font" style="font-size: 1.65rem;">{{ $siteName }}</span>
                </a>
                <p class="text-secondary small mt-2 mb-3" style="max-width: 360px;">{{ $tagline }}</p>
                <p class="text-muted small mb-0" style="max-width: 380px;">{{ $disclaimer }}</p>
            </div>
            <div class="col-6 col-lg-2">
                <p class="fw-bold mb-3" style="color: var(--ink);">Jelajahi</p>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ route('atlas') }}" class="text-secondary">Atlas 16 Tipe</a></li>
                    <li><a href="{{ route('blog.index') }}" class="text-secondary">Artikel</a></li>
                    <li><a href="{{ route('page.tentang') }}" class="text-secondary">Tentang Kami</a></li>
                    @if(auth()->user()?->isAdmin())
                        <li><a href="{{ route('admin.dashboard') }}" class="text-secondary">Panel Admin</a></li>
                    @else
                        <li><a href="{{ route('tes.start') }}" class="text-secondary">Mulai Tes</a></li>
                    @endif
                </ul>
            </div>
            <div class="col-6 col-lg-3">
                <p class="fw-bold mb-3" style="color: var(--ink);">Tipe Populer</p>
                <div class="d-flex flex-wrap gap-2 small">
                    @foreach(['INTJ', 'INTP', 'INFJ', 'INFP', 'ENFP', 'ENFJ', 'ISTJ', 'ISFJ'] as $popCode)
                        <a href="{{ route('type.show', $popCode) }}" class="text-secondary fw-semibold">{{ $popCode }}</a>
                    @endforeach
                </div>
                <div class="mt-3 small">
                    <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="text-secondary">P2JAPSI &ndash; Layanan Psikologi &rarr;</a>
                </div>
            </div>
            <div class="col-12 col-lg-3">
                <p class="fw-bold mb-3" style="color: var(--ink);">Transparansi &amp; Bantuan</p>
                <ul class="list-unstyled d-flex flex-column gap-2 small mb-0">
                    <li><a href="{{ route('page.redaksi') }}" class="text-secondary">Standar Redaksi</a></li>
                    <li><a href="{{ route('page.privasi') }}" class="text-secondary">Kebijakan Privasi</a></li>
                    <li><a href="{{ route('page.ketentuan') }}" class="text-secondary">Ketentuan Penggunaan</a></li>
                    <li><a href="{{ route('page.bantuan') }}" class="text-secondary">Bantuan &amp; Kontak</a></li>
                </ul>
            </div>
        </div>
        <div class="d-flex flex-column flex-md-row justify-content-center justify-content-md-start align-items-center gap-2 pt-3 small text-secondary">
            <span>&copy; {{ date('Y') }} <span class="tk-brand-font" style="font-size: 1.05em;">{{ $siteName }}</span> &times; <a href="https://p2japsi.id/" target="_blank" rel="noopener noreferrer" class="text-secondary fw-semibold">P2JAPSI</a>.</span>
        </div>
    </div>
</footer>
