@php
    $navItems = [
        ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
        ['route' => 'admin.admins.index', 'active' => 'admin.admins.*', 'icon' => 'shield-check', 'label' => 'Admin'],
        ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'users', 'label' => 'Pengguna'],
        ['route' => 'admin.questions.index', 'active' => 'admin.questions.*', 'icon' => 'list-checks', 'label' => 'Soal Tes (48)'],
        ['route' => 'admin.types.index', 'active' => 'admin.types.*', 'icon' => 'sparkles', 'label' => '16 Tipe Kepribadian'],
        ['route' => 'admin.compatibility.index', 'active' => 'admin.compatibility.*', 'icon' => 'git-compare', 'label' => 'Compatibility Matrix'],
        ['route' => 'admin.report-templates.index', 'active' => 'admin.report-templates.*', 'icon' => 'book-open', 'label' => 'Template 22 Bab'],
        ['route' => 'admin.articles.index', 'active' => 'admin.articles.*', 'icon' => 'newspaper', 'label' => 'Artikel Jurnal'],
        ['route' => 'admin.test-sessions.index', 'active' => 'admin.test-sessions.*', 'icon' => 'activity', 'label' => 'Sesi & Hasil Tes'],
        ['route' => 'admin.pages.index', 'active' => 'admin.pages.*', 'icon' => 'file-text', 'label' => 'Halaman & Pesan'],
        ['route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'icon' => 'settings', 'label' => 'Pengaturan & Skoring'],
    ];
@endphp

<div class="d-flex flex-column w-100 h-100">
    <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none text-white mb-4 px-2">
        <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-white p-1" style="width:36px;height:36px;">
            <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}" width="28" height="28" style="display:block;">
        </span>
        <div>
            <div class="tk-brand-font" style="line-height:1.1; font-size: 1.35rem;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</div>
            <div style="font-size:0.72rem;opacity:0.75;">Admin Panel</div>
        </div>
    </a>

    <nav class="flex-grow-1">
        @foreach($navItems as $item)
            <a href="{{ route($item['route']) }}" class="admin-nav-link {{ request()->routeIs($item['active']) ? 'active' : '' }}">
                <i data-lucide="{{ $item['icon'] }}" style="width:17px;height:17px;"></i>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach
    </nav>

    <div class="pt-3 mt-3 border-top border-white border-opacity-10 px-2 small" style="color: rgba(237,232,254,0.72);">
        <div>Login sebagai:</div>
        <div class="fw-semibold text-white text-truncate">{{ auth()->user()->email }}</div>
    </div>
</div>
