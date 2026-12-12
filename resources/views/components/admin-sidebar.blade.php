@php
    $navGroups = [
        [
            'label' => 'Ringkasan',
            'items' => [
                ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
            ],
        ],
        [
            'label' => 'Pengguna & Aktivitas',
            'items' => [
                ['route' => 'admin.admins.index', 'active' => 'admin.admins.*', 'icon' => 'shield-check', 'label' => 'Admin'],
                ['route' => 'admin.users.index', 'active' => 'admin.users.*', 'icon' => 'users', 'label' => 'Pengguna'],
                ['route' => 'admin.test-sessions.index', 'active' => 'admin.test-sessions.*', 'icon' => 'activity', 'label' => 'Sesi & Hasil Tes'],
                ['route' => 'admin.payments.index', 'active' => 'admin.payments.*', 'icon' => 'credit-card', 'label' => 'Pembayaran PDF'],
            ],
        ],
        [
            'label' => 'Asesmen & Konten',
            'items' => [
                ['route' => 'admin.questions.index', 'active' => 'admin.questions.*', 'icon' => 'list-checks', 'label' => 'Soal Tes (48)'],
                ['route' => 'admin.types.index', 'active' => 'admin.types.*', 'icon' => 'sparkles', 'label' => '16 Tipe Kepribadian'],
                ['route' => 'admin.compatibility.index', 'active' => 'admin.compatibility.*', 'icon' => 'git-compare', 'label' => 'Compatibility Matrix'],
                ['route' => 'admin.report-templates.index', 'active' => 'admin.report-templates.*', 'icon' => 'book-open', 'label' => 'Template 22 Bab'],
                ['route' => 'admin.articles.index', 'active' => 'admin.articles.*', 'icon' => 'newspaper', 'label' => 'Artikel Jurnal'],
            ],
        ],
        [
            'label' => 'Situs & Pengaturan',
            'items' => [
                ['route' => 'admin.pages.index', 'active' => 'admin.pages.*', 'icon' => 'file-text', 'label' => 'Halaman & Pesan'],
                ['route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'icon' => 'settings', 'label' => 'Pengaturan & Skoring'],
            ],
        ],
    ];
    $currentUser = auth()->user();
    $adminInitial = strtoupper(mb_substr(trim((string) ($currentUser?->name ?? 'A')), 0, 1));
@endphp

<div class="d-flex flex-column w-100 h-100 min-h-0">
    <a href="{{ route('admin.dashboard') }}" class="admin-brand-header text-decoration-none text-white mb-3">
        <span class="admin-brand-logo-wrap">
            <img src="{{ asset('images/logo-tipekamu.svg') }}?v={{ filemtime(public_path('images/logo-tipekamu.svg')) }}" alt="Logo {{ $siteSettings['site_name'] ?? 'TipeKamu' }}" width="28" height="28" style="display:block;">
        </span>
        <div class="min-w-0 flex-grow-1">
            <div class="tk-brand-font text-white" style="line-height:1.1; font-size: 1.32rem;">{{ $siteSettings['site_name'] ?? 'TipeKamu' }}</div>
            <span class="admin-brand-pill">Admin Panel</span>
        </div>
    </a>

    <nav class="admin-sidebar-scroll flex-grow-1" aria-label="Navigasi Administrator">
        @foreach($navGroups as $group)
            <div class="admin-nav-group">
                <div class="admin-nav-group-label">{{ $group['label'] }}</div>
                @foreach($group['items'] as $item)
                    @php $isActive = request()->routeIs($item['active']); @endphp
                    <a href="{{ route($item['route']) }}" class="admin-nav-link {{ $isActive ? 'active' : '' }}" @if($isActive) aria-current="page" @endif>
                        <span class="admin-nav-icon-wrap" aria-hidden="true">
                            <i data-lucide="{{ $item['icon'] }}" style="width:16px;height:16px;"></i>
                        </span>
                        <span class="text-truncate">{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </div>
        @endforeach
    </nav>

    <div class="admin-sidebar-profile mt-3">
        <div class="admin-profile-avatar" aria-hidden="true">{{ $adminInitial }}</div>
        <div class="min-w-0 flex-grow-1">
            <div class="fw-semibold text-white small text-truncate">{{ $currentUser?->name ?? 'Admin' }}</div>
            <div class="text-truncate" style="font-size: 0.72rem; color: rgba(237, 232, 254, 0.72);">{{ $currentUser?->email }}</div>
        </div>
    </div>
</div>
