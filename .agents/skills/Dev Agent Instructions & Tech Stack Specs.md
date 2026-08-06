# **AI Coding Agent Instructions & Development Guidelines**

## **Project Overview: LokalHub**

**LokalHub** is a high-performance Full Stack Laravel 11 application that serves as a regional news portal and local UMKM (SMB) directory. The codebase is designed as a portfolio showcase adhering strictly to **Clean Architecture**, **Service Pattern**, **Eager Loading Optimization**, and **Strict Validation**.

## **1\. Required Tech Stack & Dependencies**

### **Core Framework & Backend**

* **PHP:** ^8.2  
* **Framework:** Laravel 11.x  
* **Database:** MySQL 8.0+  
* **Authentication:** Laravel Breeze (Blade stack)  
* **Authorization & RBAC:** spatie/laravel-permission  
* **API Layer:** Laravel Sanctum

### **Frontend & UI**

* **Styling:** Tailwind CSS 3.x / @tailwindcss/vite  
* **Interactive Components:** Alpine.js (for reactive client-side filtering and toggles)  
* **Icons:** Blade UI Kit / Heroicons or Lucide Web Icons via CDN / SVG components

### **Developer Tools & Optimization**

* **Query Profiling:** barryvdh/laravel-debugbar or laravel/telescope  
* **Code Formatting:** PSR-12 Standard

## **2\. Mandatory Architectural Constraints & Coding Rules**

Every piece of code generated or edited by the AI agent MUST follow these rules:

### **Rule 1: Separation of Concerns (Service Pattern)**

* **Controllers MUST BE SLIM.** Controllers only handle HTTP requests, invoke Service methods, and return Blade views or JSON responses.  
* **ALL Business Logic MUST reside in app/Services/**.  
  * ArticleService.php  
  * UmkmService.php  
* **NO direct database queries or Model::create() inside Controllers.**

### **Rule 2: Strict Validation via Form Requests**

* **NO inline validation inside Controllers** (e.g., $request-\>validate(...)).  
* All incoming requests must be validated using dedicated Form Request classes in app/Http/Requests/:  
  * ArticleFormRequest.php  
  * UmkmFormRequest.php

### **Rule 3: Zero N+1 Queries (Mandatory Eager Loading)**

* Every query involving relationships MUST use Eager Loading (with()).  
* Example:  
  // ❌ FORBIDDEN:  
  $articles \= Article::all(); 

  // ✅ REQUIRED:  
  $articles \= Article::with('category')-\>latest()-\>paginate(10);

### **Rule 4: Performance Caching**

* High-frequency queries (e.g., featured articles, verified UMKM lists, categories) MUST use Cache::remember().  
* When data is created, updated, or deleted, the corresponding cache MUST be cleared using Cache::forget().

### **Rule 5: Uniform API Response Structure**

* API Controllers (app/Http/Controllers/Api/) must return consistent JSON structures with proper HTTP status codes:  
  {  
    "success": true,  
    "message": "Data retrieved successfully",  
    "data": \[\]  
  }

* Use Illuminate\\Http\\Resources\\Json\\JsonResource for API response transformations.

## **3\. Database Schema Specifications**

### **categories**

| Column | Type | Constraints |
| :---- | :---- | :---- |
| id | bigIncrements | Primary Key |
| name | string | Required |
| slug | string | Unique |
| type | enum('news', 'umkm') | Required, Indexed |
| timestamps | timestamp | Created & Updated |

### **articles**

| Column | Type | Constraints |
| :---- | :---- | :---- |
| id | bigIncrements | Primary Key |
| category\_id | foreignId | FK \-\> categories.id (cascadeOnDelete) |
| title | string | Required |
| slug | string | Unique |
| content | longText | Required |
| image\_path | string | Nullable |
| is\_featured | boolean | Default false, Indexed |
| view\_count | unsignedBigInteger | Default 0 |
| timestamps | timestamp | Created & Updated |

### **umkms**

| Column | Type | Constraints |
| :---- | :---- | :---- |
| id | bigIncrements | Primary Key |
| category\_id | foreignId | FK \-\> categories.id (cascadeOnDelete) |
| business\_name | string | Required |
| slug | string | Unique |
| owner\_name | string | Required |
| whatsapp\_number | string | Required |
| address | text | Required |
| description | text | Required |
| banner\_path | string | Nullable |
| is\_verified | boolean | Default false, Indexed |
| timestamps | timestamp | Created & Updated |

## **4\. Implementation Step-by-Step Task Checklist for Agent**

When executing commands or generating code, complete tasks in this order:

1. **Database & Migrations Setup:**  
   * Create migrations with foreign keys, indexes, and cascades.  
   * Define Eloquent relationships in Category, Article, and Umkm models.  
2. **Database Seeders:**  
   * Create CategorySeeder, ArticleSeeder, and UmkmSeeder.  
   * Populate at least 10 news articles and 10 UMKM records with realistic Indonesian text data.  
3. **Form Request Classes:**  
   * Implement validation rules for creating and updating articles and UMKMs.  
4. **Service Layer Implementation:**  
   * Implement ArticleService (methods: getFeatured(), getAllPaginated(), getByCategory(), create(), update(), delete()).  
   * Implement UmkmService (methods: getVerified(), getAllWithFilter(), create(), update(), delete()).  
5. **Controllers & Routing:**  
   * Web Controllers: HomeController, ArticleController, UmkmController, AdminDashboardController.  
   * API Controllers: Api/ArticleController, Api/UmkmController.  
   * Register Web and API routes (routes/web.php and routes/api.php).  
6. **Frontend Views (Blade \+ Tailwind CSS \+ Alpine.js):**  
   * Responsive Navbar & Hero Section.  
   * News Carousel/Grid for Featured Articles.  
   * Interactive UMKM Listing Grid with Alpine.js real-time category filter & search.  
   * Admin Panel with CRUD tables for managing news and UMKMs.

## **5\. Verification & Testing Criteria**

Before declaring task completion, verify:

1. php artisan migrate:fresh \--seed runs cleanly without errors.  
2. Web routes load under 100ms.  
3. Total database queries per page do not exceed **5 queries**.  
4. API endpoints return valid JSON responses with appropriate HTTP codes (200 OK, 201 Created, 422 Unprocessable Content).