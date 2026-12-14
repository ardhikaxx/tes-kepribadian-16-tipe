<?php

use App\Models\Article;
use App\Models\ContactMessage;
use App\Models\PersonalityCompatibility;
use App\Models\PersonalityType;
use App\Models\QuizQuestion;
use App\Models\ReportSectionTemplate;
use App\Models\SiteSetting;
use App\Models\TestResult;
use App\Models\TestSession;
use App\Models\User;
use App\Services\PersonalityReportService;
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
        ->assertSee('Bagimu, "kenapa tidak dibuat lebih baik?" adalah pertanyaan sehari-hari.')
        ->assertSee('Visioner, mandiri, tajam.')
        ->assertSee('Catatan: J tidak berarti "suka menghakimi", dan F tidak berarti "baper". Keduanya hanya nama untuk gaya.')
        ->assertSee('Selamat bertumbuh!')
        ->assertDontSee('CATATAN HARI KE-7')
        ->assertDontSee('&amp;quot;', false)
        ->assertDontSee('&amp;amp;', false)
        ->assertDontSee('kutub.Catatan:')
        ->assertDontSee('48 Pernyataan Reflektif')
        ->assertDontSee('48 pernyataan')
        ->assertDontSee('22 bagian')
        ->assertDontSee('Jurnal')
        ->assertSee('Artikel')
        ->assertDontSee('PDF Gratis')
        ->assertDontSee('100% Gratis')
        ->assertDontSee('100% gratis selamanya')
        ->assertDontSee('Disusun dengan pendekatan editorial berbahasa Indonesia.');
    $this->get('/16-tipe-kepribadian')->assertOk()->assertSee('Coba Pertanyaan Pertama')->assertDontSee('&amp;amp;', false);
    $this->get('/tipe/INTJ')->assertOk()->assertSee('Perancang Strategis')->assertDontSee('&amp;quot;', false)->assertDontSee('&amp;amp;', false);
    $this->get('/tipe/enfp')->assertOk()->assertSee('Pemantik Inspirasi');
    $this->get('/blog')->assertOk()->assertSee('Artikel Kepribadian')->assertDontSee('Jurnal');

    $article = Article::query()->published()->first();
    $this->get('/blog/'.$article->slug)
        ->assertOk()
        ->assertSee($article->title)
        ->assertSee('60 pasang pernyataan reflektif')
        ->assertSee('30 bagianmu')
        ->assertDontSee('Jurnal')
        ->assertDontSee('unduh laporan 22 bagian gratis');

    foreach (['/tentang', '/redaksi', '/privasi', '/ketentuan', '/bantuan'] as $url) {
        $this->get($url)->assertOk()->assertDontSee('&amp;amp;', false);
    }

    $this->get('/masuk')
        ->assertOk()
        ->assertSee('60 Pernyataan Reflektif')
        ->assertSee('30 Bagian Lengkap')
        ->assertDontSee('48 Pernyataan Reflektif')
        ->assertDontSee('22 Bab Lengkap');

    $this->get('/daftar')
        ->assertOk()
        ->assertSee('60 pernyataan reflektif')
        ->assertSee('laporan lengkap 30 bagian')
        ->assertDontSee('48 pernyataan reflektif')
        ->assertDontSee('22 bagian');

    $this->get('/tentang')
        ->assertOk()
        ->assertSee('P2JAPSI')
        ->assertSee('https://p2japsi.id/')
        ->assertSee('Sitti Rahmah Marsidi, S.Psi., M.Psi., Psikolog')
        ->assertSee('images/p2japsi/p2japsi-logo.webp')
        ->assertSee('images/p2japsi/sitti-rahmah-marsidi.webp')
        ->assertSee('60 pasang pernyataan reflektif')
        ->assertDontSee('48 pernyataan')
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

test('all public, auth, user flow, admin, and error pages render cleanly without double-escaped entities or stale copy', function () {
    $publicUrls = [
        '/',
        '/16-tipe-kepribadian',
        '/blog',
        '/tentang',
        '/redaksi',
        '/privasi',
        '/ketentuan',
        '/bantuan',
        '/masuk',
        '/daftar',
        '/lupa-password',
    ];

    foreach (PersonalityType::query()->pluck('type_code') as $code) {
        $publicUrls[] = "/tipe/{$code}";
    }
    foreach (Article::query()->published()->pluck('slug') as $slug) {
        $publicUrls[] = "/blog/{$slug}";
    }

    $stalePatterns = [
        '&amp;quot;',
        '&amp;amp;',
        '&amp;qu',
        '48 pernyataan',
        '48 Pernyataan',
        '22 bagian',
        '22 Bagian',
        '22 Bab',
        'Jurnal',
    ];

    foreach ($publicUrls as $url) {
        $response = $this->get($url)->assertOk();
        $html = $response->getContent();

        foreach ($stalePatterns as $needle) {
            expect($html)->not->toContain($needle, "Found '{$needle}' on {$url}");
        }
        expect(preg_match('/\{\{[A-Za-z0-9_]+\}\}/', $html))->toBe(0, "Unresolved placeholder on {$url}");
    }

    // Branded 404 error page
    $this->get('/halaman-yang-tidak-ada-404')
        ->assertNotFound()
        ->assertSee('Halaman yang Kamu Cari')
        ->assertSee('Kembali ke Beranda');

    // Authenticated user flow pages (in-progress + completed)
    $member = User::factory()->create(['name' => 'Audit User']);
    $this->actingAs($member);

    $inProgressSession = TestSession::query()->create([
        'user_id' => $member->id,
        'preferred_name' => 'Audit User',
        'status' => TestSession::STATUS_IN_PROGRESS,
        'started_at' => now()->subMinutes(5),
    ]);

    $completedSession = TestSession::query()->create([
        'user_id' => $member->id,
        'preferred_name' => 'Audit User',
        'gender' => 'Perempuan',
        'work_situation' => 'Bekerja penuh waktu',
        'family_context' => 'Tinggal sendiri',
        'current_question_index' => 60,
        'status' => TestSession::STATUS_COMPLETED,
        'started_at' => now()->subMinutes(12),
        'completed_at' => now(),
    ]);

    $type = PersonalityType::query()->where('type_code', 'INTJ')->firstOrFail();
    $scoringData = [
        'axis_percentages' => [
            'EI' => ['dominant_letter' => 'I', 'dominant_percentage' => 67, 'is_flexible' => false, 'dominant_label' => 'Introvert', 'left_letter' => 'E', 'right_letter' => 'I', 'left_label' => 'Ekstrovert', 'right_label' => 'Introvert', 'left_percentage' => 33, 'right_percentage' => 67],
            'SN' => ['dominant_letter' => 'N', 'dominant_percentage' => 60, 'is_flexible' => false, 'dominant_label' => 'Intuition', 'left_letter' => 'S', 'right_letter' => 'N', 'left_label' => 'Sensing', 'right_label' => 'Intuition', 'left_percentage' => 40, 'right_percentage' => 60],
            'TF' => ['dominant_letter' => 'T', 'dominant_percentage' => 67, 'is_flexible' => false, 'dominant_label' => 'Thinking', 'left_letter' => 'T', 'right_letter' => 'F', 'left_label' => 'Thinking', 'right_label' => 'Feeling', 'left_percentage' => 67, 'right_percentage' => 33],
            'JP' => ['dominant_letter' => 'J', 'dominant_percentage' => 73, 'is_flexible' => false, 'dominant_label' => 'Judging', 'left_letter' => 'J', 'right_letter' => 'P', 'left_label' => 'Judging', 'right_label' => 'Perceiving', 'left_percentage' => 73, 'right_percentage' => 27],
        ],
        'flexible_axes' => [],
    ];
    $snapshot = app(PersonalityReportService::class)->buildReportSnapshot($completedSession, $type, $scoringData);

    TestResult::query()->create([
        'test_session_id' => $completedSession->id,
        'user_id' => $member->id,
        'result_type_code' => 'INTJ',
        'raw_scores_json' => ['E' => 5, 'I' => 10, 'S' => 6, 'N' => 9, 'T' => 10, 'F' => 5, 'J' => 11, 'P' => 4],
        'axis_values_json' => ['EI' => -33, 'SN' => -20, 'TF' => 33, 'JP' => 47],
        'axis_percentages_json' => $scoringData['axis_percentages'],
        'flexible_axes_json' => [],
        'generated_report_snapshot_json' => $snapshot,
    ]);

    foreach ([
        route('dashboard'),
        route('tes.start'),
        route('tes.quiz', $inProgressSession),
        route('hasil.show', $completedSession),
        route('laporan.show', $completedSession),
        route('laporan.pembayaran.show', $completedSession),
    ] as $userUrl) {
        $html = $this->get($userUrl)->assertOk()->getContent();
        foreach ($stalePatterns as $needle) {
            expect($html)->not->toContain($needle, "Found '{$needle}' on {$userUrl}");
        }
        expect(preg_match('/\{\{[A-Za-z0-9_]+\}\}/', $html))->toBe(0, "Unresolved placeholder on {$userUrl}");
    }

    // Admin pages
    $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
    $article = Article::query()->firstOrFail();
    $this->actingAs($admin);

    $adminStalePatterns = array_merge($stalePatterns, [
        'Soal Tes (48)',
        'Soal 12',
        'Soal 24',
        'Soal 36',
        '/48',
    ]);

    foreach ([
        route('admin.dashboard') => 'Dashboard',
        route('admin.admins.index') => 'Akun Admin',
        route('admin.users.index') => 'Pengguna',
        route('admin.users.show', $member) => 'Audit User',
        route('admin.questions.index') => 'Soal Tes',
        route('admin.compatibility.index') => 'Kecocokan 16×16',
        route('admin.articles.index') => 'Artikel',
        route('admin.articles.create') => 'Artikel Baru',
        route('admin.articles.edit', $article->id) => 'Edit Artikel',
        route('admin.test-sessions.index') => 'Sesi Tes',
        route('admin.test-sessions.show', $completedSession) => 'Detail Sesi',
        route('admin.test-sessions.report', $completedSession) => 'Laporan Hasil',
        route('admin.payments.index') => 'Pembayaran PDF',
        route('admin.pages.index') => 'Halaman &amp; Pesan',
        route('admin.settings.index') => 'Pengaturan',
    ] as $adminUrl => $expectedMobileTitle) {
        $html = $this->get($adminUrl)->assertOk()->getContent();
        expect($html)->toContain('<span class="d-sm-none">'.$expectedMobileTitle.'</span>');
        foreach ($adminStalePatterns as $needle) {
            expect($html)->not->toContain($needle, "Found '{$needle}' on {$adminUrl}");
        }
        expect(preg_match('/\{\{[A-Za-z0-9_]+\}\}/', $html))->toBe(0, "Unresolved placeholder on {$adminUrl}");
    }
});
