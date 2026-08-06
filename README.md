# **LokalHub** 🚀

> **Platform Agregator UMKM & Portal Informasi Berita Daerah**  
> High-Performance Full Stack Web Application Built with Laravel 11, Clean Architecture, & Service Pattern.

---

## 📌 **Overview**

**LokalHub** adalah platform web agregator bisnis UMKM lokal dan portal informasi berita daerah. Aplikasi ini dirancang untuk mengatasi masalah fragmentasi informasi berita dan direktori bisnis lokal dengan memberikan platform yang cepat, terindeks, dan berkinerja tinggi.

Proyek ini dibangun menggunakan **Laravel 11 (MVC & REST API)** dengan prinsip **Clean Architecture**, **Service Pattern**, **Form Request Validation**, **Eager Loading Optimization**, serta **Caching Strategy** untuk menjamin *query count* minimal dan respon halaman yang cepat.

---

## 🛠️ **Tech Stack & Architecture**

| Layer | Technology | Description |
| :--- | :--- | :--- |
| **Backend Framework** | PHP ^8.2 / Laravel 11.x | Core MVC, Routing, Eloquent ORM, Cache Engine |
| **Database** | MySQL 8.0+ | Relational Data Storage with Foreign Keys & Indexes |
| **Authentication & Authz** | Laravel Breeze & `spatie/laravel-permission` | Role-Based Access Control (Admin vs Public User) |
| **API Layer** | Laravel Sanctum | Token-based REST API & JsonResource Transformers |
| **Frontend UI** | Blade Template + Tailwind CSS 3.x | Modern, responsive, and mobile-first UI |
| **Interactive UI** | Alpine.js | Reactive client-side filtering & search interactions |
| **Query Profiling** | `barryvdh/laravel-debugbar` / Telescope | Query count & execution time profiling |

---

## 📐 **Mandatory Architecture Constraints**

Every contribution in this repository strictly adheres to these 5 core rules:

1. **Slim Controllers**: Controllers only handle HTTP Request/Response flow and delegate business logic to Services.
2. **Service Pattern**: All business logic and database queries reside inside `app/Services/` (e.g., `ArticleService`, `UmkmService`).
3. **Form Request Validation**: No inline `$request->validate()` in controllers. All validation lives in `app/Http/Requests/`.
4. **Zero N+1 Queries**: Every Eloquent query with relationships MUST use Eager Loading (`with()`).
5. **Caching Strategy**: High-frequency queries use `Cache::remember()`, cleared via `Cache::forget()` on data mutations.

---

## 🗄️ **Database Schema**

### **1. Categories (`categories`)**
- `id` (PK, bigIncrements)
- `name` (string)
- `slug` (string, UNIQUE)
- `type` (enum: `'news'`, `'umkm'`, INDEX)
- `timestamps`

### **2. Articles (`articles`)**
- `id` (PK, bigIncrements)
- `category_id` (FK -> `categories.id`, cascadeOnDelete)
- `title` (string)
- `slug` (string, UNIQUE)
- `content` (longText)
- `image_path` (string, nullable)
- `is_featured` (boolean, default: false, INDEX)
- `view_count` (unsignedBigInteger, default: 0)
- `timestamps`

### **3. UMKMs (`umkms`)**
- `id` (PK, bigIncrements)
- `category_id` (FK -> `categories.id`, cascadeOnDelete)
- `business_name` (string)
- `slug` (string, UNIQUE)
- `owner_name` (string)
- `whatsapp_number` (string)
- `address` (text)
- `description` (text)
- `banner_path` (string, nullable)
- `is_verified` (boolean, default: false, INDEX)
- `timestamps`

---

## ⚙️ **Installation & Commands**

1. **Install Packages & Generate Key**
   ```bash
   composer require laravel/breeze --dev
   php artisan breeze:install blade
   composer require spatie/laravel-permission
   composer require barryvdh/laravel-debugbar --dev
   php artisan key:generate
   ```

2. **Configure Database (.env)**
   ```ini
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=lokalhub
   DB_USERNAME=root
   DB_PASSWORD=
   ```

3. **Run Migrations & Seeders**
   ```bash
   php artisan migrate:fresh --seed
   ```

4. **Storage Symlink & Asset Build**
   ```bash
   php artisan storage:link
   npm install && npm run dev
   ```

5. **Serve Application**
   ```bash
   php artisan serve
   ```
