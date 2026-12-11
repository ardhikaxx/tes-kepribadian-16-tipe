<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ArticleRequest;
use App\Models\Article;
use App\Models\AuditLog;
use App\Support\HtmlSanitizer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleManagementController extends Controller
{
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $query = Article::query()->with('author:id,name');

        if (in_array($status, [Article::STATUS_DRAFT, Article::STATUS_PUBLISHED], true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        $articles = $query->orderByDesc('updated_at')->orderByDesc('id')->paginate(15)->withQueryString();

        return view('admin.articles.index', [
            'articles' => $articles,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.form', [
            'article' => null,
            'categories' => ['Memahami Diri', 'Karier & Kerja', 'Hubungan', 'Metodologi', 'Keluarga'],
        ]);
    }

    public function store(ArticleRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $slug = $this->generateUniqueSlug($slugSource);

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('articles', 'public');
        }

        $status = $validated['status'];
        $article = Article::query()->create([
            'author_id' => $request->user()->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'cover_image_path' => $coverPath,
            'content' => HtmlSanitizer::clean($validated['content']),
            'reading_time_minutes' => (int) $validated['reading_time_minutes'],
            'status' => $status,
            'published_at' => $status === Article::STATUS_PUBLISHED ? now() : null,
        ]);

        AuditLog::record('article.created', 'Article', (string) $article->id, "Membuat artikel: {$article->title}");

        return redirect()->route('admin.articles.index')
            ->with('swal_success', "Artikel \"{$article->title}\" berhasil disimpan.");
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.form', [
            'article' => $article,
            'categories' => ['Memahami Diri', 'Karier & Kerja', 'Hubungan', 'Metodologi', 'Keluarga'],
        ]);
    }

    public function update(ArticleRequest $request, Article $article): RedirectResponse
    {
        $validated = $request->validated();
        $slugSource = ! empty($validated['slug']) ? $validated['slug'] : $validated['title'];
        $slug = $this->generateUniqueSlug($slugSource, $article->id);

        $coverPath = $article->cover_image_path;
        if ($request->hasFile('cover_image')) {
            if ($coverPath && ! str_starts_with($coverPath, 'images/')) {
                Storage::disk('public')->delete($coverPath);
            }
            $coverPath = $request->file('cover_image')->store('articles', 'public');
        }

        $status = $validated['status'];
        $publishedAt = $article->published_at;
        if ($status === Article::STATUS_PUBLISHED && ! $publishedAt) {
            $publishedAt = now();
        } elseif ($status === Article::STATUS_DRAFT) {
            $publishedAt = null;
        }

        $article->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'excerpt' => $validated['excerpt'],
            'cover_image_path' => $coverPath,
            'content' => HtmlSanitizer::clean($validated['content']),
            'reading_time_minutes' => (int) $validated['reading_time_minutes'],
            'status' => $status,
            'published_at' => $publishedAt,
        ]);

        AuditLog::record('article.updated', 'Article', (string) $article->id, "Memperbarui artikel: {$article->title}");

        return redirect()->route('admin.articles.index')
            ->with('swal_success', "Artikel \"{$article->title}\" berhasil diperbarui.");
    }

    public function togglePublish(Article $article): RedirectResponse
    {
        $isPublished = $article->status === Article::STATUS_PUBLISHED;
        $article->update([
            'status' => $isPublished ? Article::STATUS_DRAFT : Article::STATUS_PUBLISHED,
            'published_at' => $isPublished ? null : ($article->published_at ?? now()),
        ]);

        $label = $isPublished ? 'dikembalikan ke draft' : 'diterbitkan';
        AuditLog::record('article.toggled', 'Article', (string) $article->id, "Artikel {$article->title} {$label}");

        return back()->with('swal_success', "Artikel \"{$article->title}\" berhasil {$label}.");
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->cover_image_path && ! str_starts_with($article->cover_image_path, 'images/')) {
            Storage::disk('public')->delete($article->cover_image_path);
        }

        $title = $article->title;
        $article->delete();

        AuditLog::record('article.deleted', 'Article', null, "Menghapus artikel: {$title}");

        return back()->with('swal_success', "Artikel \"{$title}\" berhasil dihapus.");
    }

    private function generateUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'artikel';
        $slug = $base;
        $counter = 2;

        while (
            Article::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
