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
        $types = PersonalityType::query()
            ->orderBy('id')
            ->get(['type_code', 'nickname', 'family_name', 'illustration_path', 'updated_at']);

        $articles = Article::query()
            ->published()
            ->orderByDesc('published_at')
            ->get(['title', 'slug', 'cover_image_path', 'published_at', 'updated_at']);

        $latestTypeDate = $types->max('updated_at');
        $latestArticleDate = $articles->max(fn (Article $article) => $article->updated_at ?? $article->published_at);
        $homeLastMod = collect([$latestTypeDate, $latestArticleDate])->filter()->max() ?? now();

        $urls = [
            [
                'loc' => route('home'),
                'lastmod' => $homeLastMod->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '1.0',
                'images' => [
                    [
                        'loc' => asset('images/types/enfp.webp'),
                        'title' => 'TipeKamu — Tes Kepribadian Online 16 Tipe',
                    ],
                ],
            ],
            [
                'loc' => route('atlas'),
                'lastmod' => ($latestTypeDate ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.9',
                'images' => [],
            ],
            [
                'loc' => route('blog.index'),
                'lastmod' => ($latestArticleDate ?? now())->toAtomString(),
                'changefreq' => 'daily',
                'priority' => '0.85',
                'images' => [],
            ],
        ];

        foreach ($types as $type) {
            $urls[] = [
                'loc' => route('type.show', $type->type_code),
                'lastmod' => ($type->updated_at ?? now())->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.85',
                'images' => [
                    [
                        'loc' => $type->illustration_url,
                        'title' => "Kepribadian {$type->type_code} ({$type->nickname}) — Keluarga {$type->family_name}",
                    ],
                ],
            ];
        }

        foreach ($articles as $article) {
            $images = [];
            if ($article->cover_url) {
                $images[] = [
                    'loc' => $article->cover_url,
                    'title' => $article->title,
                ];
            }

            $urls[] = [
                'loc' => route('blog.show', $article->slug),
                'lastmod' => ($article->updated_at ?? $article->published_at ?? now())->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
                'images' => $images,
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
                'images' => [],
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
            'Disallow: /up',
            '',
            'Sitemap: '.url('/sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
        ]);
    }
}
