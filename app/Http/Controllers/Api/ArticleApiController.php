<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ArticleFormRequest;
use App\Http\Resources\ArticleResource;
use App\Models\Article;
use App\Services\ArticleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ArticleApiController extends Controller
{
    public function __construct(
        protected ArticleService $articleService
    ) {}

    /**
     * Display a listing of articles.
     */
    public function index(Request $request): JsonResponse
    {
        $categorySlug = $request->query('category');

        if ($categorySlug) {
            $articles = $this->articleService->getByCategorySlug($categorySlug);
        } else {
            $articles = $this->articleService->getAllPaginated();
        }

        return response()->json([
            'success' => true,
            'message' => 'Daftar berita berhasil diambil',
            'data' => ArticleResource::collection($articles),
            'meta' => [
                'current_page' => $articles->currentPage(),
                'last_page' => $articles->lastPage(),
                'per_page' => $articles->perPage(),
                'total' => $articles->total(),
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Display featured articles.
     */
    public function featured(): JsonResponse
    {
        $articles = $this->articleService->getFeaturedArticles();

        return response()->json([
            'success' => true,
            'message' => 'Berita unggulan berhasil diambil',
            'data' => ArticleResource::collection($articles),
        ], Response::HTTP_OK);
    }

    /**
     * Store a newly created article.
     */
    public function store(ArticleFormRequest $request): JsonResponse
    {
        $article = $this->articleService->storeArticle($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dibuat',
            'data' => new ArticleResource($article),
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified article.
     */
    public function show(string $slug): JsonResponse
    {
        $article = $this->articleService->findBySlug($slug);

        return response()->json([
            'success' => true,
            'message' => 'Detail berita berhasil diambil',
            'data' => new ArticleResource($article),
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified article.
     */
    public function update(ArticleFormRequest $request, Article $article): JsonResponse
    {
        $updatedArticle = $this->articleService->updateArticle($article, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil diperbarui',
            'data' => new ArticleResource($updatedArticle),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified article.
     */
    public function destroy(Article $article): JsonResponse
    {
        $this->articleService->deleteArticle($article);

        return response()->json([
            'success' => true,
            'message' => 'Berita berhasil dihapus',
            'data' => null,
        ], Response::HTTP_OK);
    }
}
