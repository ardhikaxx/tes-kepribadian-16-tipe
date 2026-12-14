@extends('layouts.app')

@section('title', $article->title . ' — Artikel ' . ($siteSettings['site_name'] ?? 'TipeKamu'))
@section('meta_description', $article->excerpt)
@section('meta_keywords', strtolower($article->category) . ', artikel kepribadian, artikel tipekamu, ' . strtolower($article->title))
@section('canonical', route('blog.show', $article->slug))
@section('og_type', 'article')
@if($article->cover_url)
    @section('og_image', $article->cover_url)
@endif

@push('meta')
    <meta property="article:author" content="{{ $article->author?->name ?? 'Redaksi ' . ($siteSettings['site_name'] ?? 'TipeKamu') }}">
    @if($article->published_at)
        <meta property="article:published_time" content="{{ $article->published_at->toIso8601String() }}">
    @endif
    @if($article->updated_at)
        <meta property="article:modified_time" content="{{ $article->updated_at->toIso8601String() }}">
    @endif
    <meta property="article:section" content="{{ $article->category }}">
@endpush

@push('schema')
    @php
        $articleAuthorName = $article->author?->name ?? 'Redaksi ' . ($siteSettings['site_name'] ?? 'TipeKamu');
        $articleWordCount = str_word_count(strip_tags((string) $article->content));
        $blogPostSchema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'BlogPosting',
                    'headline' => $article->title,
                    'description' => $article->excerpt,
                    'url' => route('blog.show', $article->slug),
                    'image' => [
                        '@type' => 'ImageObject',
                        'url' => $article->cover_url ?: asset('images/types/enfp.webp'),
                    ],
                    'articleSection' => $article->category,
                    'keywords' => $article->category . ', tes kepribadian, 16 tipe kepribadian, tipekamu',
                    'wordCount' => $articleWordCount,
                    'timeRequired' => 'PT' . max(1, (int) $article->reading_time_minutes) . 'M',
                    'inLanguage' => 'id-ID',
                    'datePublished' => $article->published_at?->toIso8601String(),
                    'dateModified' => ($article->updated_at ?? $article->published_at)?->toIso8601String(),
                    'author' => [
                        '@type' => 'Person',
                        'name' => $articleAuthorName,
                    ],
                    'publisher' => ['@id' => url('/') . '#organization'],
                    'isPartOf' => ['@id' => url('/') . '#website'],
                    'mainEntityOfPage' => [
                        '@type' => 'WebPage',
                        '@id' => route('blog.show', $article->slug),
                    ],
                ],
                [
                    '@type' => 'BreadcrumbList',
                    'itemListElement' => [
                        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => route('home')],
                        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Artikel', 'item' => route('blog.index')],
                        ['@type' => 'ListItem', 'position' => 3, 'name' => $article->title, 'item' => route('blog.show', $article->slug)],
                    ],
                ],
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($blogPostSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush

@section('content')
    <!-- Full-Bleed Reading Header -->
    <section class="tk-subhero tk-subhero-bubblegum">
        <div class="focused-container position-relative" style="z-index: 2;">
            <x-breadcrumb :items="[
                ['label' => 'Beranda', 'url' => route('home')],
                ['label' => 'Artikel', 'url' => route('blog.index')],
                ['label' => $article->category],
            ]" />

            <h1 class="tk-subhero-title mb-3">{{ $article->title }}</h1>

            <div class="d-flex flex-wrap align-items-center gap-3 small text-secondary">
                <span>Kategori <strong class="text-dark">{{ $article->category }}</strong></span>
                <span>&middot;</span>
                <span>Ditulis oleh <strong class="text-dark">{{ $article->author?->name ?? 'Redaksi ' . ($siteSettings['site_name'] ?? 'TipeKamu') }}</strong></span>
                <span>&middot;</span>
                <span>{{ $article->published_at?->translatedFormat('d F Y') }}</span>
                <span>&middot;</span>
                <span>{{ $article->reading_time_minutes }} menit baca</span>
            </div>
        </div>
        <div class="tk-hero-bottom-overlay" aria-hidden="true"></div>
    </section>

    <section class="section-spacing pt-4">
        <div class="focused-container">
            <article class="paper-card p-4 p-md-5 mb-5">
                @if($article->cover_url)
                    <div class="text-center mb-4">
                        <img src="{{ $article->cover_url }}" alt="{{ $article->title }}" class="img-fluid rounded-4" style="max-height: 280px;" fetchpriority="high" decoding="async">
                    </div>
                @endif

                <p class="lead text-secondary mb-4">{{ $article->excerpt }}</p>

                <div class="editorial-prose">
                    {!! $article->content !!}
                </div>

                <div class="p-4 rounded-4 mt-5 d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3" style="background-color: var(--violet); color: #FFFFFF;">
                    <div>
                        <div class="fw-bold mb-1">Ingin tahu tipe kepribadianmu?</div>
                        <div class="small" style="color: #EDE8FE;">Ikuti tes 60 pasang pernyataan reflektif untuk mengetahui tipe kepribadian dan laporan lengkap 30 bagianmu.</div>
                    </div>
                    @if(auth()->user()?->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-peach btn-sm flex-shrink-0">Buka Panel Admin</a>
                    @else
                        <a href="{{ route('tes.start') }}" class="btn btn-peach btn-sm flex-shrink-0">Mulai Tes Gratis</a>
                    @endif
                </div>
            </article>

            @if($relatedArticles->isNotEmpty())
                <div>
                    <h2 class="h4 mb-3">Artikel Terkait</h2>
                    <div class="row g-3">
                        @foreach($relatedArticles as $rel)
                            <div class="col-md-4">
                                <a href="{{ route('blog.show', $rel->slug) }}" class="paper-card paper-card-hover p-3 d-flex flex-column h-100 text-decoration-none">
                                    <span class="badge-editorial align-self-start mb-2">{{ $rel->category }}</span>
                                    <h3 class="h6 mb-2">{{ $rel->title }}</h3>
                                    <span class="small text-muted mt-auto">{{ $rel->reading_time_minutes }} menit baca</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>
@endsection
