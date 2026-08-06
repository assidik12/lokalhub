<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;
use App\Services\UmkmService;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __construct(
        protected ArticleService $articleService,
        protected UmkmService $umkmService
    ) {}

    /**
     * Display the homepage with featured news carousel and verified UMKMs.
     */
    public function index(): View
    {
        $featuredArticles = $this->articleService->getFeaturedArticles(6);
        $verifiedUmkms = $this->umkmService->getVerifiedUmkms(8);

        return view('home', compact('featuredArticles', 'verifiedUmkms'));
    }
}
