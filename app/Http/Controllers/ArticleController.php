<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));
        $category = trim((string) $request->query('category', ''));

        $categories = Article::query()
            ->published()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $featuredArticle = null;
        if ($search === '' && $category === '' && (int) $request->query('page', 1) === 1) {
            $featuredArticle = Article::query()
                ->published()
                ->with('author:id,name')
                ->orderByDesc('published_at')
                ->orderByDesc('id')
                ->first();
        }

        $query = Article::query()
            ->published()
            ->with('author:id,name');

        if ($featuredArticle) {
            $query->where('id', '!=', $featuredArticle->id);
        }

        if ($category !== '') {
            $query->where('category', $category);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $articles = $query
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        return view('public.blog.index', [
            'featuredArticle' => $featuredArticle,
            'articles' => $articles,
            'categories' => $categories,
            'activeCategory' => $category,
            'search' => $search,
        ]);
    }

    public function show(Article $article): View
    {
        $isAdmin = auth()->check() && auth()->user()->isAdmin();
        if ($article->status !== Article::STATUS_PUBLISHED && ! $isAdmin) {
            abort(404);
        }

        $article->loadMissing('author:id,name');

        $relatedArticles = Article::query()
            ->published()
            ->where('id', '!=', $article->id)
            ->where('category', $article->category)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get();

        if ($relatedArticles->count() < 3) {
            $extra = Article::query()
                ->published()
                ->where('id', '!=', $article->id)
                ->whereNotIn('id', $relatedArticles->pluck('id'))
                ->orderByDesc('published_at')
                ->limit(3 - $relatedArticles->count())
                ->get();
            $relatedArticles = $relatedArticles->concat($extra);
        }

        return view('public.blog.show', [
            'article' => $article,
            'relatedArticles' => $relatedArticles,
        ]);
    }
}
