@extends('layouts.app')

@php
    $currentPage = $articles->currentPage();
    $canonicalParams = array_filter([
        'category' => $activeCategory !== '' ? $activeCategory : null,
        'page' => $currentPage > 1 ? $currentPage : null,
    ]);
    $pageSuffix = $currentPage > 1 ? ' (Halaman ' . $currentPage . ')' : '';
@endphp

@section('title', ($activeCategory !== '' ? $activeCategory . ' — ' : '') . 'Artikel Kepribadian' . $pageSuffix . ' — ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('meta_description', 'Esai, panduan praktis, dan artikel mendalam tentang dinamika 16 tipe kepribadian dalam karier, relasi, keluarga, dan kebiasaan sehari-hari.')
@section('meta_keywords', 'artikel kepribadian, artikel psikologi kepribadian, karier 16 tipe, relasi kepribadian, pengembangan diri')
@section('canonical', route('blog.index', $canonicalParams))
@if($search !== '')
    @section('robots', 'noindex, follow')
@endif

@push('meta')
    @if($search === '')
        @if($articles->previousPageUrl())
            <link rel="prev" href="{{ $articles->currentPage() === 2 ? route('blog.index', array_filter(['category' => $activeCategory !== '' ? $activeCategory : null])) : $articles->previousPageUrl() }}">
        @endif
        @if($articles->nextPageUrl())
            <link rel="next" href="{{ $articles->nextPageUrl() }}">
        @endif
    @endif
@endpush

@push('schema')
    @php
        $blogSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Blog',
                    'name' => 'Artikel Kepribadian — ' . ($siteSettings['site_name'] ?? 'TipeKamu'),
                    'url' => route('blog.index', $canonicalParams),
                    'description' => 'Tulisan mendalam tentang dinamika 16 tipe kepribadian dalam karier, relasi, keluarga, dan kebiasaan sehari-hari.',
                    'inLanguage' => 'id-ID',
                    'isPartOf' => ['@id' => url('/') . '#website'],
                    'publisher' => ['@id' => url('/') . '#organization'],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Artikel Kepribadian', 'item' => route('blog.index')],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($blogSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- Full-Bleed TipeKamu Subhero -->
    <section class="tk-subhero tk-subhero-bubblegum">
        <div class="editorial-container position-relative" style="z-index: 2;">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Artikel Kepribadian'],
            ]" />
            <div class="row align-items-end g-4">
                <div class="col-lg-7">
                    <h1 class="tk-subhero-title mb-2">
                        Esai &amp; Panduan <span class="tk-highlight-inline">Mengenal Diri</span>
                    </h1>
                    <p class="text-secondary mb-0">Tulisan mendalam tentang dinamika 16 tipe kepribadian dalam karier, relasi, keluarga, dan kebiasaan sehari-hari.</p>
                </div>
                <div class="col-lg-5">
                    <form method="GET" action="{{ route('blog.index') }}" class="d-flex gap-2">
                        @if($activeCategory)
                            <input type="hidden" name="category" value="{{ $activeCategory }}">
                        @endif
                        <input type="search" name="q" value="{{ $search }}" class="form-control form-control-editorial rounded-pill px-4" placeholder="Cari topik atau kata kunci...">
                        <button type="submit" class="btn btn-hero-white px-3">
                            <i data-lucide="search" style="width:17px;height:17px;"></i>
                        </button>
                    </form>
                </div>
            </div>

            <!-- Categories -->
            <div class="d-flex flex-wrap gap-2 mt-4">
                <a href="{{ route('blog.index', array_filter(['q' => $search])) }}" class="tk-filter-pill text-decoration-none {{ $activeCategory === '' ? 'active' : '' }}">
                    Semua Topik
                </a>
                @foreach($categories as $cat)
                    <a href="{{ route('blog.index', array_filter(['category' => $cat, 'q' => $search])) }}" class="tk-filter-pill text-decoration-none {{ $activeCategory === $cat ? 'active' : '' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="editorial-container">
            <!-- Featured Article -->
            @if($featuredArticle)
                <a href="{{ route('blog.show', $featuredArticle->slug) }}" class="paper-card paper-card-hover p-4 p-md-5 d-block mb-4 text-decoration-none">
                    <div class="row align-items-center g-4">
                        <div class="col-lg-8">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="badge-editorial" style="background-color: var(--violet); color: #FFFFFF; border-color: var(--violet);">Artikel Unggulan</span>
                                <span class="badge-editorial" style="background-color: var(--bubblegum-soft); color: var(--bubblegum-dark); border-color: rgba(255, 111, 174, 0.35);">{{ $featuredArticle->category }}</span>
                            </div>
                            <h2 class="h2 mb-2">{{ $featuredArticle->title }}</h2>
                            <p class="text-secondary mb-3">{{ $featuredArticle->excerpt }}</p>
                            <div class="small text-muted d-flex flex-wrap gap-3">
                                <span>Oleh {{ $featuredArticle->author?->name ?? 'Redaksi' }}</span>
                                <span>&middot;</span>
                                <span>{{ $featuredArticle->reading_time_minutes }} menit baca</span>
                                <span>&middot;</span>
                                <span>{{ $featuredArticle->published_at?->translatedFormat('d F Y') }}</span>
                            </div>
                        </div>
                        @if($featuredArticle->cover_url)
                            <div class="col-lg-4 text-center">
                                <img src="{{ $featuredArticle->cover_url }}" alt="{{ $featuredArticle->title }}" class="img-fluid rounded-4" style="max-height: 190px;" decoding="async">
                            </div>
                        @endif
                    </div>
                </a>
            @endif

            <!-- Article Grid -->
            @if($articles->isEmpty() && !$featuredArticle)
                <div class="paper-card p-5 text-center">
                    <i data-lucide="book-open" style="width:36px;height:36px;color:var(--text-muted);" class="mb-2"></i>
                    <h3 class="h5">Belum ada artikel yang cocok</h3>
                    <p class="text-secondary small mb-3">Coba kata kunci lain atau lihat semua kategori artikel.</p>
                    <a href="{{ route('blog.index') }}" class="btn btn-outline-forest btn-sm">Reset Pencarian</a>
                </div>
            @else
                <div class="row g-4">
                    @foreach($articles as $article)
                        <div class="col-md-6 col-lg-4">
                            <a href="{{ route('blog.show', $article->slug) }}" class="paper-card paper-card-hover p-4 d-flex flex-column h-100 text-decoration-none">
                                @if($article->cover_url)
                                    <div class="text-center mb-3">
                                        <img src="{{ $article->cover_url }}" alt="{{ $article->title }}" class="img-fluid rounded-3" style="max-height: 140px;" loading="lazy" decoding="async">
                                    </div>
                                @endif
                                <span class="badge-editorial align-self-start mb-2">{{ $article->category }}</span>
                                <h3 class="h5 mb-2">{{ $article->title }}</h3>
                                <p class="small text-secondary flex-grow-1 mb-3">{{ $article->excerpt }}</p>
                                <div class="small text-muted d-flex justify-content-between pt-2 border-top" style="border-color: var(--border-subtle) !important;">
                                    <span>{{ $article->reading_time_minutes }} mnt baca</span>
                                    <span>{{ $article->published_at?->translatedFormat('d M Y') }}</span>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 d-flex justify-content-center">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </section>
@endsection
