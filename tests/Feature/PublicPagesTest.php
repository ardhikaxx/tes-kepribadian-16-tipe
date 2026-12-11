<?php

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\PersonalityCompatibility;
use App\Models\PersonalityType;
use App\Models\QuizQuestion;
use App\Models\ReportSectionTemplate;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
});

test('seeded database has exact 48 questions (12 per dimension), 16 types, 256 compatibility pairs, and 22 base report sections', function () {
    expect(QuizQuestion::query()->active()->count())->toBe(48);

    foreach (['EI', 'SN', 'TF', 'JP'] as $code) {
        expect(QuizQuestion::query()->active()->where('dimension_code', $code)->count())->toBe(12);
    }

    expect(PersonalityType::query()->count())->toBe(16);
    expect(PersonalityCompatibility::query()->count())->toBe(256);
    expect(ReportSectionTemplate::query()->where('personality_type_code', 'ALL')->count())->toBe(22);
});

test('all public editorial pages render cleanly', function () {
    $this->get('/')->assertOk()->assertSee('Kenali Pola Dirimu');
    $this->get('/16-tipe-kepribadian')->assertOk()->assertSee('Coba Pertanyaan Pertama');
    $this->get('/tipe/INTJ')->assertOk()->assertSee('Perancang Strategis');
    $this->get('/tipe/enfp')->assertOk()->assertSee('Pemantik Inspirasi');
    $this->get('/blog')->assertOk();

    $article = Article::query()->published()->first();
    $this->get('/blog/'.$article->slug)->assertOk()->assertSee($article->title);

    foreach (['/tentang', '/redaksi', '/privasi', '/ketentuan', '/bantuan'] as $url) {
        $this->get($url)->assertOk();
    }

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('P2JAPSI')
        ->assertSee('https://p2japsi.id/')
        ->assertSee('Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog')
        ->assertSee('images/p2japsi/p2japsi-logo.webp')
        ->assertSee('images/p2japsi/sitti-rahmah-marsidi.webp');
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
        ->and($sitemapResponse->getContent())->toContain(route('home'))
        ->and($sitemapResponse->getContent())->toContain(route('atlas'))
        ->and($sitemapResponse->getContent())->toContain(route('type.show', 'INTJ'))
        ->and($sitemapResponse->getContent())->toContain(route('blog.show', $article->slug))
        ->and($sitemapResponse->getContent())->toContain(route('page.tentang'));
});
