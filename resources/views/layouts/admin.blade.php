<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Panel Admin') — {{ $siteSettings['site_name'] ?? 'TipeKamu' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}">
    <link rel="shortcut icon" type="image/svg+xml" href="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}">
    <link rel="apple-touch-icon" href="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ \App\Support\PublicAsset::url('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>
    <div class="admin-shell">
        <aside class="admin-sidebar admin-sidebar-floating d-none d-lg-flex" aria-label="Sidebar Admin">
            <x-admin-sidebar />
        </aside>

        <!-- Mobile Floating Admin Offcanvas -->
        <div class="offcanvas offcanvas-start admin-sidebar admin-sidebar-mobile" tabindex="-1" id="adminMobileSidebar" aria-labelledby="adminMobileSidebarLabel">
            <div class="admin-mobile-drawer-header">
                <span id="adminMobileSidebarLabel" class="admin-mobile-drawer-title">Menu Admin</span>
                <button type="button" class="admin-mobile-close-btn" data-bs-dismiss="offcanvas" aria-label="Tutup menu">
                    <i data-lucide="x" style="width:18px;height:18px;"></i>
                </button>
            </div>
            <x-admin-sidebar />
        </div>

        <div class="admin-main">
            <header class="admin-topbar d-flex align-items-center justify-content-between gap-2 gap-md-3">
                <div class="admin-topbar-leading d-flex align-items-center gap-2 gap-md-3 min-w-0 flex-grow-1">
                    <button class="btn btn-outline-forest admin-topbar-toggle d-lg-none flex-shrink-0" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminMobileSidebar" aria-controls="adminMobileSidebar" aria-label="Buka menu navigasi">
                        <i data-lucide="menu" style="width:19px;height:19px;"></i>
                    </button>
                    <div class="admin-topbar-heading min-w-0 flex-grow-1">
                        <div class="admin-topbar-breadcrumb text-truncate">
                            @hasSection('breadcrumb_mobile')
                                <span class="d-sm-none">@yield('breadcrumb_mobile')</span>
                                <span class="d-none d-sm-inline">@yield('breadcrumb', 'Panel Administrator')</span>
                            @else
                                @yield('breadcrumb', 'Panel Administrator')
                            @endif
                        </div>
                        <h1 class="admin-topbar-title h5 mb-0 fw-bold text-truncate">
                            @hasSection('page_title_mobile')
                                <span class="d-sm-none">@yield('page_title_mobile')</span>
                                <span class="d-none d-sm-inline">@yield('page_title', 'Dashboard')</span>
                            @else
                                @yield('page_title', 'Dashboard')
                            @endif
                        </h1>
                    </div>
                </div>

                <div class="admin-topbar-actions d-flex align-items-center gap-2 flex-shrink-0">
                    <a href="{{ route('home') }}" class="btn btn-outline-forest btn-sm admin-topbar-site-btn d-none d-md-inline-flex" target="_blank" rel="noopener noreferrer">
                        <i data-lucide="external-link" style="width:15px;height:15px;"></i>
                        <span>Lihat Situs</span>
                    </a>
                    <span class="admin-topbar-user d-none d-sm-inline-flex" title="{{ auth()->user()->name }}">
                        <span class="text-truncate">{{ auth()->user()->name }}</span>
                    </span>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline-flex m-0" data-confirm="Apakah Anda yakin ingin keluar dari panel admin?" data-confirm-title="Keluar dari Akun" data-confirm-button="Ya, Keluar">
                        @csrf
                        <button type="submit" class="btn btn-outline-forest btn-sm admin-topbar-logout-btn" aria-label="Keluar" title="Keluar">
                            <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                            <span class="d-none d-sm-inline">Keluar</span>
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
    <script src="{{ asset('js/app.js') }}"></script>
    @stack('scripts')
</body>
</html>
