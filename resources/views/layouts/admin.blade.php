<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Admin') — {{ $siteSettings['site_name'] ?? 'TipeKamu' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar admin-sidebar-floating d-none d-lg-flex">
            <x-admin-sidebar />
        </aside>

        <!-- Mobile Admin Offcanvas -->
        <div class="offcanvas offcanvas-start admin-sidebar admin-sidebar-mobile p-3" tabindex="-1" id="adminMobileSidebar">
            <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom border-white border-opacity-10">
                <span class="small fw-bold text-uppercase" style="letter-spacing: 0.06em; color: #EDE8FE;">Menu Admin</span>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <x-admin-sidebar />
        </div>

        <div class="admin-main">
            <header class="admin-topbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3 min-w-0">
                    <button class="btn btn-outline-forest btn-sm d-lg-none px-2 py-1 flex-shrink-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-label="Buka menu">
                        <i data-lucide="menu" style="width:18px;height:18px;"></i>
                    </button>
                    <div class="min-w-0">
                        <div class="admin-topbar-breadcrumb text-truncate">@yield('breadcrumb', 'Panel Administrator')</div>
                        <h1 class="h5 mb-0 fw-bold text-truncate">@yield('page_title', 'Dashboard')</h1>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="{{ route('home') }}" class="btn btn-outline-forest btn-sm d-none d-md-inline-flex" target="_blank" rel="noopener noreferrer">
                        <i data-lucide="external-link" style="width:15px;height:15px;"></i>
                        <span>Lihat Situs</span>
                    </a>
                    <span class="admin-topbar-user d-none d-sm-inline-flex">
                        <span>{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" data-confirm="Apakah Anda yakin ingin keluar dari panel admin?" data-confirm-title="Keluar dari Akun" data-confirm-button="Ya, Keluar">
                        @csrf
                        <button type="submit" class="btn btn-outline-forest btn-sm">
                            <i data-lucide="log-out" style="width:15px;height:15px;"></i>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            </header>

            <main class="admin-content-body flex-grow-1">
                @yield('content')
            </main>
        </div>
    </div>

    <x-flash-alert />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/gsap-animations.js') }}?v={{ filemtime(public_path('js/gsap-animations.js')) }}"></script>
    @stack('scripts')
</body>
</html>
