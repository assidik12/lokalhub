<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\UmkmService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class UmkmController extends Controller
{
    public function __construct(
        protected UmkmService $umkmService
    ) {}

    /**
     * Display searchable & filterable UMKM business directory.
     */
    public function index(Request $request): View
    {
        $categorySlug = $request->query('category');
        $search = $request->query('search');

        $umkms = $this->umkmService->getAllWithFilter($categorySlug, $search, 12);
        $categories = Category::where('type', 'umkm')->get();

        return view('umkms.index', compact('umkms', 'categories', 'categorySlug', 'search'));
    }

    /**
     * Display a single UMKM profile detail.
     */
    public function show(string $slug): View
    {
        $umkm = $this->umkmService->findBySlug($slug);

        return view('umkms.show', compact('umkm'));
    }
}
