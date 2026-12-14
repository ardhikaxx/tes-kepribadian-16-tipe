<?php

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\PersonalityCompatibility;
use App\Models\PersonalityType;
use App\Models\QuizQuestion;
use App\Models\ReportSectionTemplate;
use App\Models\SiteSetting;
use App\Models\User;
use App\Support\PublicAsset;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('seeded database has exact 60 questions (15 per dimension), 16 types, 256 compatibility pairs, and 30 base report sections', function () {
    expect(QuizQuestion::query()->active()->count())->toBe(60);

    foreach (['EI', 'SN', 'TF', 'JP'] as $code) {
        expect(QuizQuestion::query()->active()->where('dimension_code', $code)->count())->toBe(15);
    }

    expect(PersonalityType::query()->count())->toBe(16);
    expect(PersonalityCompatibility::query()->count())->toBe(256);
    expect(ReportSectionTemplate::query()->where('personality_type_code', 'ALL')->count())->toBe(30);
});

test('all public editorial pages render cleanly', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Kenali Pola Dirimu')
        ->assertSee('Gambaran 30 Bagian Laporan Pribadimu')
        ->assertSee('Mengenal Diri, Kekuatan &amp; Tantangan', false)
        ->assertSee('Kerja, Karier &amp; Belajar', false)
        ->assertSee('Relasi &amp; Dinamika 16 Tipe', false)
        ->assertSee('Bertumbuh &amp; Rencana 30 Hari', false)
        ->assertSee('Ringkasan tipemu')
        ->assertSee('Rencana 30 hari')
        ->assertDontSee('PDF Gratis')
        ->assertDontSee('100% Gratis')
        ->assertDontSee('100% gratis selamanya')
        ->assertDontSee('Disusun dengan pendekatan editorial berbahasa Indonesia.');
    $this->get('/16-tipe-kepribadian')->assertOk()->assertSee('Coba Pertanyaan Pertama');
    $this->get('/tipe/INTJ')->assertOk()->assertSee('Perancang Strategis');
    $this->get('/tipe/enfp')->assertOk()->assertSee('Pemantik Inspirasi');
    $this->get('/blog')->assertOk();

    $article = Article::query()->published()->first();
    $this->get('/blog/'.$article->slug)
        ->assertOk()
        ->assertSee($article->title)
        ->assertDontSee('unduh laporan 22 bagian gratis');

    foreach (['/tentang', '/redaksi', '/privasi', '/ketentuan', '/bantuan'] as $url) {
        $this->get($url)->assertOk();
    }

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('P2JAPSI')
        ->assertSee('https://p2japsi.id/')
        ->assertSee('Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog')
        ->assertSee('images/p2japsi/p2japsi-logo.webp')
        ->assertSee('images/p2japsi/sitti-rahmah-marsidi.webp')
        ->assertDontSee('Bab Laporan Gratis');
});

test('contact form on help page saves message to database', function () {
    $response = $this->post('/bantuan/kontak', [
        'name' => 'Budi Santoso',
        'email' => 'budi@example.com',
        'subject' => 'Pertanyaan tentang PDF',
        'message' => 'Apakah laporan PDF ini bisa diunduh ulang kapan saja dari dashboard?',
    ]);

    $response->assertRedirect();
    expect(ContactMessage::query()->where('email', 'budi@example.com')->exists())->toBeTrue();
});

test('seo metadata, structured data, robots directives, and xml sitemap are properly configured', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<link rel="canonical"', false)
        ->assertSee('hreflang="id-ID"', false)
        ->assertSee('property="og:title"', false)
        ->assertSee('name="twitter:card"', false)
        ->assertSee('application/ld+json', false)
        ->assertSee('"@type":"WebApplication"', false)
        ->assertSee('"@type":"FAQPage"', false)
        ->assertSee('https://p2japsi.id/', false);

    $this->get('/16-tipe-kepribadian')
        ->assertOk()
        ->assertSee('"@type":"CollectionPage"', false);

    $this->get('/tipe/enfp')
        ->assertOk()
        ->assertSee(route('type.show', 'ENFP'), false)
        ->assertSee('Kecocokan ENFP dengan Tipe Kepribadian Lain')
        ->assertSee('"@type":"Article"', false)
        ->assertSee('"@type":"FAQPage"', false);

    $article = Article::query()->published()->first();
    $this->get('/blog/'.$article->slug)
        ->assertOk()
        ->assertSee('property="og:type" content="article"', false)
        ->assertSee('"@type":"BlogPosting"', false);

    $this->get('/blog?q=kepribadian')
        ->assertOk()
        ->assertSee('content="noindex, follow"', false);

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('"@type":"AboutPage"', false);

    $this->get('/bantuan')
        ->assertOk()
        ->assertSee('"@type":"ContactPage"', false)
        ->assertSee('"@type":"FAQPage"', false);

    $this->get('/masuk')
        ->assertOk()
        ->assertSee('content="noindex, nofollow"', false);

    $robotsResponse = $this->get('/robots.txt')
        ->assertOk();
    expect((string) $robotsResponse->headers->get('Content-Type'))->toContain('text/plain')
        ->and($robotsResponse->getContent())->toContain('Disallow: /admin')
        ->and($robotsResponse->getContent())->toContain('Sitemap: '.url('/sitemap.xml'));

    $sitemapResponse = $this->get('/sitemap.xml')
        ->assertOk();

    expect((string) $sitemapResponse->headers->get('Content-Type'))->toContain('application/xml')
        ->and($sitemapResponse->getContent())->toContain('xmlns:image="http://www.google.com/schemas/sitemap-image/1.1"')
        ->and($sitemapResponse->getContent())->toContain('<image:image>')
        ->and($sitemapResponse->getContent())->toContain('<image:loc>')
        ->and($sitemapResponse->getContent())->toContain(route('home'))
        ->and($sitemapResponse->getContent())->toContain(route('atlas'))
        ->and($sitemapResponse->getContent())->toContain(route('type.show', 'INTJ'))
        ->and($sitemapResponse->getContent())->toContain(route('blog.show', $article->slug))
        ->and($sitemapResponse->getContent())->toContain(route('page.tentang'));
});

test('search engine verification meta tags and blog pagination canonicals render properly', function () {
    SiteSetting::setValue('google_site_verification', 'google-verify-token-123');
    SiteSetting::setValue('bing_site_verification', 'bing-verify-token-456');

    $this->get('/')
        ->assertOk()
        ->assertSee('<meta name="google-site-verification" content="google-verify-token-123">', false)
        ->assertSee('<meta name="msvalidate.01" content="bing-verify-token-456">', false)
        ->assertSee('rel="manifest"', false);

    $author = User::query()->first();
    for ($i = 1; $i <= 6; $i++) {
        Article::query()->create([
            'author_id' => $author?->id,
            'title' => "Artikel Tambahan SEO {$i}",
            'slug' => "artikel-tambahan-seo-{$i}",
            'category' => 'Metodologi',
            'excerpt' => "Ringkasan artikel SEO ke-{$i}.",
            'content' => '<p>Konten artikel untuk menguji paginasi.</p>',
            'reading_time_minutes' => 4,
            'status' => Article::STATUS_PUBLISHED,
            'published_at' => now()->subDays(20 + $i),
        ]);
    }

    $this->get('/blog')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.route('blog.index').'">', false)
        ->assertSee('<link rel="next"', false);

    $this->get('/blog?page=2')
        ->assertOk()
        ->assertSee('<link rel="canonical" href="'.route('blog.index', ['page' => 2]).'">', false)
        ->assertSee('<link rel="prev" href="'.route('blog.index').'">', false);
});

test('public asset helper resolves document root fallback and never crashes when file is absent', function () {
    $originalPublic = public_path();
    $tempEmptyPublic = storage_path('framework/testing/empty-public');
    if (! is_dir($tempEmptyPublic)) {
        mkdir($tempEmptyPublic, 0755, true);
    }

    app()->usePublicPath($tempEmptyPublic);
    $_SERVER['DOCUMENT_ROOT'] = $originalPublic;

    try {
        expect(PublicAsset::path('images/types/intj.webp'))
            ->toBe($originalPublic.DIRECTORY_SEPARATOR.'images'.DIRECTORY_SEPARATOR.'types'.DIRECTORY_SEPARATOR.'intj.webp');
        expect(PublicAsset::url('images/does-not-exist.webp'))
            ->toBe(asset('images/does-not-exist.webp'));

        $this->get('/')->assertOk();
    } finally {
        app()->usePublicPath($originalPublic);
        @rmdir($tempEmptyPublic);
    }
});
