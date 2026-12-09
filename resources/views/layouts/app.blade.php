<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', ($siteSettings['site_name'] ?? 'TipeKamu') . ' — ' . ($siteSettings['site_tagline'] ?? 'Kenali dirimu dengan 16 tipe kepribadian'))</title>
    <meta name="description" content="@yield('meta_description', $siteSettings['hero_subtitle'] ?? 'Platform asesmen kepribadian 16 tipe dengan laporan lengkap 22 bagian gratis.')">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
    @if(request()->routeIs('home'))
        <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js"></script>
    @endif
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/gsap-animations.js') }}?v={{ filemtime(public_path('js/gsap-animations.js')) }}"></script>
    @stack('scripts')
</body>
</html>
