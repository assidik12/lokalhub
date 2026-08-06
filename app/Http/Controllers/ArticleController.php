<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\ArticleService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleService $articleService
    ) {}

    /**
     * Display listing of news articles with category filter.
     */
    public function index(Request $request): View
    {
        $categorySlug = $request->query('category');
        
        if ($categorySlug) {
            $articles = $this->articleService->getByCategorySlug($categorySlug);
        } else {
            $articles = $this->articleService->getAllPaginated(9);
        }

        $categories = Category::where('type', 'news')->get();

        return view('articles.index', compact('articles', 'categories', 'categorySlug'));
    }

    /**
     * Display a single news article detail.
     */
    public function show(string $slug): View
    {
        $article = $this->articleService->findBySlug($slug);
        $relatedArticles = $this->articleService->getByCategorySlug($article->category->slug, 4);

        return view('articles.show', compact('article', 'relatedArticles'));
    }
}
