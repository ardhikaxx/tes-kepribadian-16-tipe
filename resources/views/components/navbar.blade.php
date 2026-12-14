@php
    $siteName = $siteSettings['site_name'] ?? 'TipeKamu';
@endphp
<header class="site-navbar">
    <div class="editorial-container">
        <nav class="tk-navbar-capsule">
            <a href="{{ route('home') }}" class="brand-mark tk-brand-mark text-decoration-none">
                <img src="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}" alt="Logo {{ $siteName }}" class="brand-logo-img" width="32" height="32">
                <span class="tk-brand-wordmark">
                    @if(strtolower($siteName) === 'tipekamu')
                        <span class="tk-word-dark">Tipe</span><span class="tk-word-violet">Kamu.</span>
                    @else
                        <span class="tk-word-dark">{{ $siteName }}</span>
                    @endif
                </span>
            </a>

            <div class="d-none d-lg-flex align-items-center gap-1 tk-nav-center">
                <a href="{{ route('home') }}" class="nav-link-editorial {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('atlas') }}" class="nav-link-editorial {{ request()->routeIs('atlas', 'type.show') ? 'active' : '' }}">16 Tipe</a>
                <a href="{{ route('blog.index') }}" class="nav-link-editorial {{ request()->routeIs('blog.*') ? 'active' : '' }}">Artikel</a>
                <a href="{{ route('page.tentang') }}" class="nav-link-editorial {{ request()->routeIs('page.tentang') ? 'active' : '' }}">Tentang</a>
            </div>

            <div class="d-none d-lg-flex align-items-center gap-2 tk-nav-actions">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="tk-nav-pill-cta">
                            <i data-lucide="layout-dashboard" style="width:15px;height:15px;"></i>
                            <span>Panel Admin</span>
                        </a>
                    @else
                        <a href="{{ route('tes.start') }}" class="tk-nav-pill-cta">
                            <i data-lucide="sparkles" style="width:15px;height:15px;"></i>
                            <span>Mulai Tes</span>
                        </a>
                        <a href="{{ route('dashboard') }}" class="tk-nav-icon-btn" title="Dashboard Saya" aria-label="Dashboard Saya">
                            <i data-lucide="user" style="width:17px;height:17px;"></i>
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="d-inline" data-confirm="Apakah Anda yakin ingin keluar dari akun?" data-confirm-title="Keluar Akun" data-confirm-button="Ya, Keluar">
                        @csrf
                        <button type="submit" class="tk-nav-icon-btn tk-nav-icon-muted" title="Keluar" aria-label="Keluar">
                            <i data-lucide="log-out" style="width:16px;height:16px;"></i>
                        </button>
                    </form>
                @else
                    <a href="{{ route('tes.start') }}" class="tk-nav-pill-cta">
                        <i data-lucide="sparkles" style="width:15px;height:15px;"></i>
                        <span>Mulai Tes Gratis</span>
                    </a>
                    <a href="{{ route('login') }}" class="tk-nav-icon-btn" title="Masuk Akun" aria-label="Masuk Akun">
                        <i data-lucide="user" style="width:17px;height:17px;"></i>
                    </a>
                @endauth
            </div>

            <button class="tk-nav-icon-btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-label="Buka navigasi">
                <i data-lucide="menu" style="width:20px;height:20px;"></i>
            </button>
        </nav>
    </div>
</header>

<div class="offcanvas offcanvas-end mobile-drawer" tabindex="-1" id="mobileNavDrawer">
    <div class="offcanvas-header border-bottom">
        <span class="brand-mark fs-5">
            <img src="{{ \App\Support\PublicAsset::url('images/logo-tipekamu.svg') }}" alt="Logo {{ $siteName }}" class="brand-logo-img" width="30" height="30">
            <span class="tk-brand-font" style="font-size: 1.45rem;">{{ $siteName }}</span>
        </span>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
    </div>
    <div class="offcanvas-body d-flex flex-column justify-content-between gap-4">
        <div class="d-flex flex-column gap-2">
            <a href="{{ route('home') }}" class="nav-link-editorial {{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('atlas') }}" class="nav-link-editorial {{ request()->routeIs('atlas', 'type.show') ? 'active' : '' }}">16 Tipe Kepribadian</a>
            <a href="{{ route('blog.index') }}" class="nav-link-editorial {{ request()->routeIs('blog.*') ? 'active' : '' }}">Artikel</a>
            <a href="{{ route('page.tentang') }}" class="nav-link-editorial {{ request()->routeIs('page.tentang') ? 'active' : '' }}">Tentang</a>
            <hr class="my-2">
            @auth
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="btn btn-forest w-100 mt-2">Buka Panel Admin</a>
                @else
                    <a href="{{ route('dashboard') }}" class="nav-link-editorial">Dashboard Saya</a>
                    <a href="{{ route('tes.start') }}" class="btn btn-forest w-100 mt-2">Mulai Tes Gratis</a>
                @endif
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
