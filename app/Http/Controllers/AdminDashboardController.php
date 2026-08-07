<?php

namespace App\Http\Controllers;

use App\Http\Requests\ArticleFormRequest;
use App\Http\Requests\UmkmFormRequest;
use App\Models\Article;
use App\Models\Category;
use App\Models\Umkm;
use App\Services\ArticleService;
use App\Services\UmkmService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AdminDashboardController extends Controller
{
    public function __construct(
        protected ArticleService $articleService,
        protected UmkmService $umkmService
    ) {}

    /**
     * Display admin overview metrics.
     */
    public function index(): View
    {
        $totalArticles = Article::count();
        $totalUmkms = Umkm::count();
        $totalViews = Article::sum('view_count');
        $verifiedUmkmsCount = Umkm::where('is_verified', true)->count();
        $verifiedUmkms = $verifiedUmkmsCount;

        $recentArticles = $this->articleService->getAllPaginated(5);
        $recentUmkms = $this->umkmService->getAllWithFilter(null, null, 5);

        return view('admin.dashboard', compact(
            'totalArticles',
            'totalUmkms',
            'totalViews',
            'verifiedUmkms',
            'verifiedUmkmsCount',
            'recentArticles',
            'recentUmkms'
        ));
    }

    /**
     * List all articles for admin CRUD.
     */
    public function articles(): View
    {
        $articles = $this->articleService->getAllPaginated(15);
        $categories = Category::where('type', 'news')->get();

        return view('admin.articles.index', compact('articles', 'categories'));
    }

    /**
     * Store new article from admin.
     */
    public function storeArticle(ArticleFormRequest $request): RedirectResponse
    {
        $this->articleService->storeArticle($request->validated());

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil diterbitkan!');
    }

    /**
     * Update existing article from admin.
     */
    public function updateArticle(ArticleFormRequest $request, Article $article): RedirectResponse
    {
        $this->articleService->updateArticle($article, $request->validated());

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil diperbarui!');
    }

    /**
     * Delete article.
     */
    public function destroyArticle(Article $article): RedirectResponse
    {
        $this->articleService->deleteArticle($article);

        return redirect()->route('admin.articles.index')->with('success', 'Berita berhasil dihapus!');
    }

    /**
     * List all UMKMs for admin CRUD.
     */
    public function umkms(): View
    {
        $umkms = $this->umkmService->getAllWithFilter(null, null, 15);
        $categories = Category::where('type', 'umkm')->get();

        return view('admin.umkms.index', compact('umkms', 'categories'));
    }

    /**
     * Store new UMKM profile from admin.
     */
    public function storeUmkm(UmkmFormRequest $request): RedirectResponse
    {
        $this->umkmService->storeUmkm($request->validated());

        return redirect()->route('admin.umkms.index')->with('success', 'Profil UMKM berhasil ditambahkan!');
    }

    /**
     * Update existing UMKM from admin.
     */
    public function updateUmkm(UmkmFormRequest $request, Umkm $umkm): RedirectResponse
    {
        $this->umkmService->updateUmkm($umkm, $request->validated());

        return redirect()->route('admin.umkms.index')->with('success', 'Profil UMKM berhasil diperbarui!');
    }

    /**
     * Delete UMKM.
     */
    public function destroyUmkm(Umkm $umkm): RedirectResponse
    {
        $this->umkmService->deleteUmkm($umkm);

        return redirect()->route('admin.umkms.index')->with('success', 'Profil UMKM berhasil dihapus!');
    }
}
