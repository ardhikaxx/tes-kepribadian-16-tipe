<!DOCTYPE html>
<html lang="id">
<head>
    @php
        $seoSiteName = $siteSettings['site_name'] ?? 'TipeKamu';
        $seoTagline = $siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian';
        $seoTitle = trim((string) $__env->yieldContent('title', $seoSiteName . ' — ' . $seoTagline));
        $seoDescription = trim((string) $__env->yieldContent('meta_description', $siteSettings['hero_subtitle'] ?? 'Platform asesmen kepribadian 16 tipe dengan laporan lengkap 22 bagian.'));
        $seoBaseKeywords = 'tes kepribadian, tes kepribadian online, tes kepribadian gratis, tes kepribadian 16 tipe, tes mbti indonesia, cek kepribadian, karakter 16 tipe, tipekamu, analisis kepribadian, p2japsi';
        $seoPageKeywords = trim((string) $__env->yieldContent('meta_keywords'));
        $seoKeywords = $seoPageKeywords !== '' ? $seoPageKeywords . ', ' . $seoBaseKeywords : $seoBaseKeywords;
        $seoCanonical = trim((string) $__env->yieldContent('canonical', url()->current()));
        $seoRobots = trim((string) $__env->yieldContent('robots', 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1'));
        $seoOgType = trim((string) $__env->yieldContent('og_type', 'website'));
        $seoOgImage = trim((string) $__env->yieldContent('og_image', asset('images/types/enfp.webp')));
        $seoOgImageWidth = trim((string) $__env->yieldContent('og_image_width', '1120'));
        $seoOgImageHeight = trim((string) $__env->yieldContent('og_image_height', '680'));
        $seoOrgId = url('/') . '#organization';
        $seoWebSiteId = url('/') . '#website';

        $seoSiteSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebSite',
                    '@id' => $seoWebSiteId,
                    'name' => $seoSiteName,
                    'alternateName' => $seoSiteName . ' — ' . $seoTagline,
                    'description' => $seoDescription,
                    'url' => url('/'),
                    'inLanguage' => 'id-ID',
                    'publisher' => ['@id' => $seoOrgId],
                    'potentialAction' => [
                        '@type' => 'SearchAction',
                        'target' => route('blog.index') . '?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
                [
                    '@type' => 'Organization',
                    '@id' => $seoOrgId,
                    'name' => $seoSiteName,
                    'description' => $seoDescription,
                    'url' => url('/'),
                    'logo' => [
                        '@type' => 'ImageObject',
                        'url' => asset('images/logo-tipekamu.svg'),
                    ],
                    'contactPoint' => [
                        '@type' => 'ContactPoint',
                        'email' => $siteSettings['contact_email'] ?? 'halo@tipekamu.id',
                        'contactType' => 'customer support',
                        'availableLanguage' => ['Indonesian'],
                    ],
                    'parentOrganization' => [
                        '@type' => 'Organization',
                        'name' => 'P2JAPSI – Layanan Jasa Psikologi',
                        'url' => 'https://p2japsi.id/',
                    ],
                    'founder' => [
                        '@type' => 'Person',
                        'name' => 'Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog',
                    ],
                    'sameAs' => [
                        'https://p2japsi.id/',
                        'https://www.instagram.com/p2japsi.id/',
                    ],
                ],
            ],
        ];
    @endphp
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">
    <meta name="keywords" content="{{ $seoKeywords }}">
    <meta name="robots" content="{{ $seoRobots }}">
    <meta name="author" content="P2JAPSI &amp; {{ $seoSiteName }}">
    <meta name="theme-color" content="#6C4CF1">
    @if(!empty($siteSettings['google_site_verification']))
        <meta name="google-site-verification" content="{{ $siteSettings['google_site_verification'] }}">
    @endif
    @if(!empty($siteSettings['bing_site_verification']))
        <meta name="msvalidate.01" content="{{ $siteSettings['bing_site_verification'] }}">
    @endif
    <link rel="canonical" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="id-ID" href="{{ $seoCanonical }}">
    <link rel="alternate" hreflang="x-default" href="{{ $seoCanonical }}">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="{{ route('sitemap') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">

    <!-- Open Graph -->
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="{{ $seoOgType }}">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ $seoCanonical }}">
    <meta property="og:site_name" content="{{ $seoSiteName }}">
    <meta property="og:image" content="{{ $seoOgImage }}">
    <meta property="og:image:width" content="{{ $seoOgImageWidth }}">
    <meta property="og:image:height" content="{{ $seoOgImageHeight }}">
    <meta property="og:image:alt" content="{{ $seoTitle }}">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $seoOgImage }}">
    <meta name="twitter:image:alt" content="{{ $seoTitle }}">
    @stack('meta')

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">

    <script type="application/ld+json">{!! json_encode($seoSiteSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    @stack('schema')

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="dns-prefetch" href="https://unpkg.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
    <script>
        if (sessionStorage.getItem('tk_page_transition') === '1') {
            document.documentElement.classList.add('tk-is-entering');
        }
    </script>
    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100">
    <div class="tk-page-progress" data-page-scroll-progress aria-hidden="true"></div>
    <div class="tk-page-curtain" data-page-curtain aria-hidden="true">
        <div class="tk-curtain-bars">
            <span class="tk-curtain-bar" style="background-color: #6C4CF1;"></span>
            <span class="tk-curtain-bar" style="background-color: #FF7A59;"></span>
            <span class="tk-curtain-bar" style="background-color: #FFC93C;"></span>
            <span class="tk-curtain-bar" style="background-color: #2EC4B6;"></span>
            <span class="tk-curtain-bar" style="background-color: #FF6FAE;"></span>
        </div>
        <div class="tk-curtain-crest" data-curtain-crest>
            <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="" width="44" height="44" style="display:block;">
        </div>
    </div>
    <div class="tk-cursor-dot d-none d-lg-block" data-cursor-dot aria-hidden="true"></div>
    <div class="tk-cursor-ring d-none d-lg-block" data-cursor-ring aria-hidden="true"></div>

    <x-navbar />

    <main class="flex-grow-1">
        @yield('content')
    </main>

    <x-footer />

    <button type="button" class="tk-back-to-top" data-back-to-top aria-label="Kembali ke atas" title="Kembali ke atas">
        <i data-lucide="arrow-up" style="width:18px;height:18px;"></i>
    </button>

    <x-flash-alert />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/lenis@1.1.18/dist/lenis.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/gsap-animations.js') }}?v={{ filemtime(public_path('js/gsap-animations.js')) }}"></script>
    @stack('scripts')
</body>
</html>
