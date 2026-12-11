<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\PageContent;
use App\Models\PersonalityType;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '1.0',
            ],
            [
                'loc' => route('atlas'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
            ],
            [
                'loc' => route('blog.index'),
                'lastmod' => now()->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.85',
            ],
        ];

        $types = PersonalityType::query()
            ->orderBy('id')
            ->get(['type_code', 'updated_at']);

        foreach ($types as $type) {
            $urls[] = [
                'loc' => route('type.show', $type->type_code),
                'lastmod' => ($type->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.85',
            ];
        }

        $articles = Article::query()
            ->published()
            ->orderByDesc('published_at')
            ->get(['slug', 'published_at', 'updated_at']);

        foreach ($articles as $article) {
            $urls[] = [
                'loc' => route('blog.show', $article->slug),
                'lastmod' => ($article->updated_at ?? $article->published_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        $pageRouteMap = [
            'tentang' => ['route' => 'page.tentang', 'priority' => '0.75'],
            'redaksi' => ['route' => 'page.redaksi', 'priority' => '0.65'],
            'bantuan' => ['route' => 'page.bantuan', 'priority' => '0.65'],
            'privasi' => ['route' => 'page.privasi', 'priority' => '0.5'],
            'ketentuan' => ['route' => 'page.ketentuan', 'priority' => '0.5'],
        ];

        $pages = PageContent::query()
            ->whereIn('page_key', array_keys($pageRouteMap))
            ->get(['page_key', 'updated_at'])
            ->keyBy('page_key');

        foreach ($pageRouteMap as $key => $meta) {
            $pageModel = $pages->get($key);
            if (! $pageModel) {
                continue;
            }

            $urls[] = [
                'loc' => route($meta['route']),
                'lastmod' => ($pageModel->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => $meta['priority'],
            ];
        }

        return response()
            ->view('public.sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /dashboard',
            'Disallow: /tes',
            'Disallow: /hasil',
            'Disallow: /laporan',
            'Disallow: /masuk',
            'Disallow: /daftar',
            'Disallow: /keluar',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
