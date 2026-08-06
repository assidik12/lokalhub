<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UmkmFormRequest;
use App\Http\Resources\UmkmResource;
use App\Models\Umkm;
use App\Services\UmkmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class UmkmApiController extends Controller
{
    public function __construct(
        protected UmkmService $umkmService
    ) {}

    /**
     * Display a listing of UMKMs.
     */
    public function index(Request $request): JsonResponse
    {
        $categorySlug = $request->query('category');
        $search = $request->query('search');

        $umkms = $this->umkmService->getAllWithFilter($categorySlug, $search);

        return response()->json([
            'success' => true,
            'message' => 'Daftar UMKM berhasil diambil',
            'data' => UmkmResource::collection($umkms),
            'meta' => [
                'current_page' => $umkms->currentPage(),
                'last_page' => $umkms->lastPage(),
                'per_page' => $umkms->perPage(),
                'total' => $umkms->total(),
            ],
        ], Response::HTTP_OK);
    }

    /**
     * Display verified UMKMs.
     */
    public function verified(): JsonResponse
    {
        $umkms = $this->umkmService->getVerifiedUmkms();

        return response()->json([
            'success' => true,
            'message' => 'Daftar UMKM terverifikasi berhasil diambil',
            'data' => UmkmResource::collection($umkms),
        ], Response::HTTP_OK);
    }

    /**
     * Store a newly created UMKM.
     */
    public function store(UmkmFormRequest $request): JsonResponse
    {
        $umkm = $this->umkmService->storeUmkm($request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profil UMKM berhasil dibuat',
            'data' => new UmkmResource($umkm),
        ], Response::HTTP_CREATED);
    }

    /**
     * Display the specified UMKM.
     */
    public function show(string $slug): JsonResponse
    {
        $umkm = $this->umkmService->findBySlug($slug);

        return response()->json([
            'success' => true,
            'message' => 'Detail UMKM berhasil diambil',
            'data' => new UmkmResource($umkm),
        ], Response::HTTP_OK);
    }

    /**
     * Update the specified UMKM.
     */
    public function update(UmkmFormRequest $request, Umkm $umkm): JsonResponse
    {
        $updatedUmkm = $this->umkmService->updateUmkm($umkm, $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Profil UMKM berhasil diperbarui',
            'data' => new UmkmResource($updatedUmkm),
        ], Response::HTTP_OK);
    }

    /**
     * Remove the specified UMKM.
     */
    public function destroy(Umkm $umkm): JsonResponse
    {
        $this->umkmService->deleteUmkm($umkm);

        return response()->json([
            'success' => true,
            'message' => 'Profil UMKM berhasil dihapus',
            'data' => null,
        ], Response::HTTP_OK);
    }
}
