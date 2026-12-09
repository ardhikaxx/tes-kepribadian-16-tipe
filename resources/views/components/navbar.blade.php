@php
    $siteName = $siteSettings['site_name'] ?? 'TipeKamu';
@endphp
<header class="site-navbar">
    <nav class="editorial-container py-2 py-md-3 d-flex align-items-center justify-content-between gap-3">
        <a href="{{ route('home') }}" class="brand-mark text-decoration-none">
            <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteName }}" class="brand-logo-img" width="36" height="36">
            <span>{{ $siteName }}</span>
        </a>

        <div class="d-none d-lg-flex align-items-center gap-1">
            <a href="{{ route('home') }}" class="nav-link-editorial {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('atlas') }}" class="nav-link-editorial {{ request()->routeIs('atlas', 'type.show') ? 'active' : '' }}">16 Tipe Kepribadian</a>
            <a href="{{ route('blog.index') }}" class="nav-link-editorial {{ request()->routeIs('blog.*') ? 'active' : '' }}">Jurnal</a>
            <a href="{{ route('page.tentang') }}" class="nav-link-editorial {{ request()->routeIs('page.tentang') ? 'active' : '' }}">Tentang</a>
        </div>

        <div class="d-none d-lg-flex align-items-center gap-2">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-forest btn-sm">
                        <i data-lucide="layout-dashboard" style="width:16px;height:16px;"></i>
                        <span>Panel Admin</span>
                    </a>
                @else
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-forest btn-sm">
                        <i data-lucide="user" style="width:16px;height:16px;"></i>
                        <span>Dashboard</span>
                    </a>
                @endif
                <a href="{{ route('tes.start') }}" class="btn btn-forest btn-sm">
                    <i data-lucide="sparkles" style="width:16px;height:16px;"></i>
                    <span>Mulai Tes</span>
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline" data-confirm="Apakah Anda yakin ingin keluar dari akun?" data-confirm-title="Keluar Akun" data-confirm-button="Ya, Keluar">
                    @csrf
                    <button type="submit" class="btn btn-link text-secondary text-decoration-none small px-2" title="Keluar">
                        <i data-lucide="log-out" style="width:17px;height:17px;"></i>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-link-editorial">Masuk</a>
                <a href="{{ route('tes.start') }}" class="btn btn-forest btn-sm">
                    <i data-lucide="arrow-right" style="width:16px;height:16px;"></i>
                    <span>Mulai Tes</span>
                </a>
            @endauth
        </div>

        <button class="btn btn-outline-forest btn-sm d-lg-none px-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-label="Buka navigasi">
            <i data-lucide="menu" style="width:20px;height:20px;"></i>
        </button>
    </nav>
</header>

<div class="offcanvas offcanvas-end mobile-drawer" tabindex="-1" id="mobileNavDrawer">
    <div class="offcanvas-header border-bottom">
        <span class="brand-mark fs-5">
            <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteName }}" class="brand-logo-img" width="30" height="30">
            <span>{{ $siteName }}</span>
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between gap-4">
        <div class="d-flex flex-column gap-2">
            <a href="{{ route('home') }}" class="nav-link-editorial {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('atlas') }}" class="nav-link-editorial {{ request()->routeIs('atlas', 'type.show') ? 'active' : '' }}">16 Tipe Kepribadian</a>
            <a href="{{ route('blog.index') }}" class="nav-link-editorial {{ request()->routeIs('blog.*') ? 'active' : '' }}">Jurnal</a>
            <a href="{{ route('page.tentang') }}" class="nav-link-editorial {{ request()->routeIs('page.tentang') ? 'active' : '' }}">Tentang</a>
            <hr class="my-2">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="nav-link-editorial">
                    Dashboard Saya
                </a>
                <a href="{{ route('tes.start') }}" class="btn btn-forest w-100 mt-2">Mulai Tes Gratis</a>
            @else
                <a href="{{ route('login') }}" class="nav-link-editorial">Masuk Akun</a>
                <a href="{{ route('register') }}" class="nav-link-editorial">Daftar Gratis</a>
                <a href="{{ route('tes.start') }}" class="btn btn-forest w-100 mt-2">Mulai Tes Gratis</a>
            @endauth
        </div>

        @auth
            <form method="POST" action="{{ route('logout') }}" data-confirm="Apakah Anda yakin ingin keluar dari akun?" data-confirm-title="Keluar Akun" data-confirm-button="Ya, Keluar">
                @csrf
                <button type="submit" class="btn btn-outline-forest w-100">
                    <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                    <span>Keluar</span>
                </button>
            </form>
        @endauth
    </div>
</div>
