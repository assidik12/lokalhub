# **LokalHub Architecture & Design Blueprint**

This document describes the architectural principles, design patterns, and code standards enforced across the **LokalHub** project.

---

## 🏛️ **1. Architectural Layers & Data Flow**

LokalHub follows a **Layered Clean Architecture** using Laravel 11.

```
       +---------------------------------------------+
       |           HTTP / API Client Request         |
       +---------------------------------------------+
                              |
                              v
       +---------------------------------------------+
       |           Router (web.php / api.php)        |
       +---------------------------------------------+
                              |
                              v
       +---------------------------------------------+
       |   Form Request Validation Layer (Requests/) |
       +---------------------------------------------+
                              |
                              v
       +---------------------------------------------+
       |        Slim Controller (Controllers/)        |
       +---------------------------------------------+
                              |
                              v
       +---------------------------------------------+
       |          Service Layer (Services/)          |
       |     (Cache Handling + Eloquent Queries)     |
       +---------------------------------------------+
                              |
                              v
       +---------------------------------------------+
       |        Database / Models (Eloquent)          |
       +---------------------------------------------+
```

---

## ⚡ **2. Key Architectural Rules**

### **Rule A: Slim Controllers**
Controllers MUST NOT contain:
- Business logic or calculations.
- Direct database query calls like `Article::where(...)` or `Umkm::create(...)`.
- Manual validation (`$request->validate(...)`).

Controllers ONLY:
1. Inject the appropriate Service class via Constructor / Method Injection.
2. Accept validated data from `FormRequest`.
3. Pass data to Blade Views or return API JSON responses via `JsonResource`.

### **Rule B: Service Pattern (`app/Services/`)**
All database operations and domain logic reside inside Service classes:
- **`ArticleService.php`**:
  - `getFeaturedArticles()` (Uses `Cache::remember()`)
  - `getAllPaginated()`
  - `getByCategory(string $slug)`
  - `storeArticle(array $data)` (Flushes cache key `'featured_articles'`)
  - `updateArticle(Article $article, array $data)`
  - `deleteArticle(Article $article)`
- **`UmkmService.php`**:
  - `getVerifiedUmkms()` (Uses `Cache::remember()`)
  - `getAllWithFilter(?string $categorySlug, ?string $search)`
  - `storeUmkm(array $data)` (Flushes cache key `'verified_umkms'`)
  - `updateUmkm(Umkm $umkm, array $data)`
  - `deleteUmkm(Umkm $umkm)`

### **Rule C: Zero N+1 Queries (Eager Loading)**
Every Eloquent query involving relationships MUST load relations eagerly:
```php
// ❌ FORBIDDEN:
$articles = Article::all();

// ✅ REQUIRED:
$articles = Article::with('category')->latest()->paginate(10);
```

### **Rule D: Performance Caching Strategy**
High-frequency queries are wrapped with `Cache::remember()`:
```php
public function getFeaturedArticles()
{
    return Cache::remember('featured_articles', now()->addMinutes(60), function () {
        return Article::with('category')
            ->where('is_featured', true)
            ->latest()
            ->take(6)
            ->get();
    });
}
```

Whenever data is created, updated, or deleted, the corresponding cache key is explicitly cleared:
```php
Cache::forget('featured_articles');
```

---

## 🌐 **3. Uniform API Response Contract**

All REST API controllers in `app/Http/Controllers/Api/` return JSON with this exact structure:

```json
{
  "success": true,
  "message": "Data retrieved successfully",
  "data": []
}
```

HTTP Status Codes:
- `200 OK`: Successful fetch or update.
- `201 Created`: Successful creation.
- `422 Unprocessable Content`: Validation error (returned automatically by Form Requests).
- `404 Not Found`: Resource missing.

---

## 🔒 **4. Security & Validation**

- All forms use CSRF protection (`@csrf` in Blade).
- Authentication managed via **Laravel Breeze**.
- Authorization & Roles managed via **Spatie Laravel-Permission** (`admin` vs `user`).
- API authentication managed via **Laravel Sanctum**.
