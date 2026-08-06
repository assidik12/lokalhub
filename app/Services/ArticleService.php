<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class ArticleService
{
    /**
     * Cache key for featured articles.
     */
    private const FEATURED_CACHE_KEY = 'featured_articles';

    /**
     * Retrieve cached featured articles (prevents DB N+1 and repeated queries).
     */
    public function getFeaturedArticles(int $limit = 6): Collection
    {
        return Cache::remember(self::FEATURED_CACHE_KEY, now()->addMinutes(60), function () use ($limit) {
            return Article::with('category')
                ->where('is_featured', true)
                ->latest()
                ->take($limit)
                ->get();
        });
    }

    /**
     * Get all articles paginated with Eager Loading.
     */
    public function getAllPaginated(int $perPage = 10): LengthAwarePaginator
    {
        return Article::with('category')
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Get articles filtered by category slug.
     */
    public function getByCategorySlug(string $categorySlug, int $perPage = 10): LengthAwarePaginator
    {
        return Article::with('category')
            ->whereHas('category', function ($query) use ($categorySlug) {
                $query->where('slug', $categorySlug);
            })
            ->latest()
            ->paginate($perPage);
    }

    /**
     * Find single article by slug with Category eager loaded.
     */
    public function findBySlug(string $slug): Article
    {
        $article = Article::with('category')->where('slug', $slug)->firstOrFail();
        $article->increment('view_count');
        
        return $article;
    }

    /**
     * Create article and invalidate featured cache.
     */
    public function storeArticle(array $data): Article
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (isset($data['image']) && is_object($data['image'])) {
            $data['image_path'] = $data['image']->store('articles', 'public');
        }

        $data['is_featured'] = isset($data['is_featured']) ? (bool) $data['is_featured'] : false;

        $article = Article::create($data);

        $this->clearCache();

        return $article;
    }

    /**
     * Update article and invalidate featured cache.
     */
    public function updateArticle(Article $article, array $data): Article
    {
        if (!empty($data['title']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['title']);
        }

        if (isset($data['image']) && is_object($data['image'])) {
            $data['image_path'] = $data['image']->store('articles', 'public');
        }

        if (isset($data['is_featured'])) {
            $data['is_featured'] = (bool) $data['is_featured'];
        }

        $article->update($data);

        $this->clearCache();

        return $article;
    }

    /**
     * Delete article and invalidate cache.
     */
    public function deleteArticle(Article $article): bool
    {
        $deleted = $article->delete();
        $this->clearCache();

        return $deleted;
    }

    /**
     * Flush cache tags/keys.
     */
    public function clearCache(): void
    {
        Cache::forget(self::FEATURED_CACHE_KEY);
    }
}
