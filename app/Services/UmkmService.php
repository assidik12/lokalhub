<?php

namespace App\Services;

use App\Models\Umkm;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class UmkmService
{
    /**
     * Cache key for verified UMKMs.
     */
    private const VERIFIED_CACHE_KEY = 'verified_umkms';

    /**
     * Retrieve cached verified UMKMs.
     */
    public function getVerifiedUmkms(int $limit = 8): Collection
    {
        return Cache::remember(self::VERIFIED_CACHE_KEY, now()->addMinutes(60), function () use ($limit) {
            return Umkm::with('category')
                ->where('is_verified', true)
                ->latest()
                ->take($limit)
                ->get();
        });
    }

    /**
     * Get all UMKMs filtered by category and/or search query with Eager Loading.
     */
    public function getAllWithFilter(?string $categorySlug = null, ?string $search = null, int $perPage = 12): LengthAwarePaginator
    {
        $query = Umkm::with('category');

        if ($categorySlug) {
            $query->whereHas('category', function ($q) use ($categorySlug) {
                $q->where('slug', $categorySlug);
            });
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('business_name', 'like', "%{$search}%")
                  ->orWhere('owner_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        return $query->latest()->paginate($perPage);
    }

    /**
     * Find single UMKM by slug.
     */
    public function findBySlug(string $slug): Umkm
    {
        return Umkm::with('category')->where('slug', $slug)->firstOrFail();
    }

    /**
     * Store new UMKM and clear cache.
     */
    public function storeUmkm(array $data): Umkm
    {
        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['business_name']);
        }

        if (isset($data['banner']) && is_object($data['banner'])) {
            $data['banner_path'] = $data['banner']->store('umkms', 'public');
        }

        $data['is_verified'] = isset($data['is_verified']) ? (bool) $data['is_verified'] : false;

        $umkm = Umkm::create($data);

        $this->clearCache();

        return $umkm;
    }

    /**
     * Update UMKM and clear cache.
     */
    public function updateUmkm(Umkm $umkm, array $data): Umkm
    {
        if (!empty($data['business_name']) && empty($data['slug'])) {
            $data['slug'] = Str::slug($data['business_name']);
        }

        if (isset($data['banner']) && is_object($data['banner'])) {
            $data['banner_path'] = $data['banner']->store('umkms', 'public');
        }

        if (isset($data['is_verified'])) {
            $data['is_verified'] = (bool) $data['is_verified'];
        }

        $umkm->update($data);

        $this->clearCache();

        return $umkm;
    }

    /**
     * Delete UMKM and clear cache.
     */
    public function deleteUmkm(Umkm $umkm): bool
    {
        $deleted = $umkm->delete();
        $this->clearCache();

        return $deleted;
    }

    /**
     * Flush cache keys.
     */
    public function clearCache(): void
    {
        Cache::forget(self::VERIFIED_CACHE_KEY);
    }
}
