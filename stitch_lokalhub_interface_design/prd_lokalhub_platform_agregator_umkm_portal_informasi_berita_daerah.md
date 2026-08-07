# **Product Requirement Document (PRD)**

## **Project Name: LokalHub (Platform Agregator UMKM & Portal Informasi Berita Daerah)**

**Target Execution Window:** 24–48 Hours Sprint

**Core Purpose:** Portfolio proof-of-concept for Full Stack IT Developer role at LokalKotim.ID

## **1\. Executive Summary & Core Storytelling**

### **1.1 Context & Problem Statement**

LokalHub is designed to address a common challenge in regional digital ecosystems: local news, public announcements, and small business (UMKM) directories are fragmented across unoptimized platforms. Existing systems often suffer from poor performance, unindexed databases, and lack clean separation of business logic, resulting in slow load times and difficult maintenance.

### **1.2 Proposed Solution**

A high-performance, lightweight web platform built on **Laravel 11 (MVC & REST API)** featuring:

* A dynamic news and public announcement publishing system.  
* An interactive, searchable UMKM business directory.  
* Optimized database architecture using Eager Loading to eliminate ![][image1] query issues.  
* Caching strategies for high-frequency queries.  
* Clean Architecture adhering to the **Service Pattern** and **Form Request Validation**.

### **1.3 Expected Technical Metrics & Impact**

* **Performance:** Target Time To First Byte (![][image2]) ![][image3].  
* **Query Efficiency:** Reduction of database queries per page render from ![][image1] queries to ![][image4] queries using Eager Loading (with()).  
* **Maintainability:** 100% separation of business logic from controllers via Services and Requests.

## **2\. Tech Stack & Architecture**

|

| **Layer** | **Technology / Tool** | **Purpose** |

| **Backend Framework** | PHP 8.2+ / Laravel 11 | Core MVC, Routing, ORM (Eloquent), Caching |

| **Database** | MySQL 8.0+ | Relational Data Storage |

| **Frontend Styling** | Tailwind CSS (or Bootstrap 5\) | Responsive, modern UI/UX |

| **Interactive UI** | Alpine.js / Laravel Livewire / Blade | Asynchronous filtering & reactive UI |

| **Authentication & Auth** | Laravel Breeze \+ Spatie Permission | Multi-role access (Admin vs User) |

| **API Layer** | Laravel Sanctum | Token-based REST API for potential mobile integration |

| **Deployment Platform** | Railway / Render / Vercel | Production showcase |

## **3\. User Roles & Access Control (RBAC)**

1. **Public / Guest User:**  
   * Browse news articles by category.  
   * Search and filter UMKM directories by location/category.  
   * View detailed UMKM profiles and contact details (WhatsApp integration).  
2. **Admin / Managing Editor:**  
   * Full CRUD over News Articles, UMKM Profiles, and Categories.  
   * Toggle featured status for articles and UMKM listings.  
   * Access dashboard metrics (total views, active listings, total articles).

## **4\. Functional Requirements & Feature Scope (MVP)**

### **Feature 1: Dynamic News & Announcement CMS**

* **FR-1.1:** Publish news articles with title, slug, content, feature image, category, and publishing status.  
* **FR-1.2:** Implement Caching Layer for featured/trending news using Cache::remember().  
* **FR-1.3:** Category-based filtering and search bar functionality.

### **Feature 2: UMKM Directory & Product Showcase**

* **FR-2.1:** Store UMKM profiles with business name, owner contact, address/map link, WhatsApp direct link, and category.  
* **FR-2.2:** Multi-image gallery or primary banner upload for each business.  
* **FR-2.3:** Featured badge assignment for premium/verified UMKM listings.

### **Feature 3: Clean Architecture & API Layer**

* **FR-3.1:** Move all validation logic into dedicated FormRequest classes.  
* **FR-3.2:** Encapsulate database operations and business logic inside Service classes.  
* **FR-3.3:** Expose RESTful JSON endpoints (/api/v1/articles, /api/v1/umkm) with proper HTTP response codes and data transformers.

## **5\. Database Schema & Data Models**

### **5.1 Tables Definition**

users  
 ├── id (PK)  
 ├── name  
 ├── email (UNIQUE)  
 ├── password  
 └── role (admin / user)

categories  
 ├── id (PK)  
 ├── name  
 ├── slug (UNIQUE)  
 └── type (news / umkm)

articles  
 ├── id (PK)  
 ├── category\_id (FK \-\> categories.id)  
 ├── title  
 ├── slug (UNIQUE)  
 ├── content (TEXT)  
 ├── image\_path (NULLABLE)  
 ├── is\_featured (BOOLEAN, INDEX)  
 ├── view\_count (INTEGER)  
 └── timestamps

umkms  
 ├── id (PK)  
 ├── category\_id (FK \-\> categories.id)  
 ├── business\_name  
 ├── slug (UNIQUE)  
 ├── owner\_name  
 ├── whatsapp\_number  
 ├── address (TEXT)  
 ├── description (TEXT)  
 ├── banner\_path (NULLABLE)  
 ├── is\_verified (BOOLEAN, INDEX)  
 └── timestamps

### **5.2 Eloquent Relationships Definition**

* Category **hasMany** Article  
* Category **hasMany** Umkm  
* Article **belongsTo** Category  
* Umkm **belongsTo** Category

## **6\. Implementation Architecture (Clean Code Blueprint)**

To satisfy **Test Item \#4 (Clean Code Requirement)**, the codebase must adhere strictly to the following structure:

app/  
 ├── Http/  
 │    ├── Controllers/  
 │    │    ├── Api/  
 │    │    │    └── ArticleApiController.php  
 │    │    ├── ArticleController.php  
 │    │    └── UmkmController.php  
 │    └── Requests/  
 │         ├── ArticleFormRequest.php  
 │         └── UmkmFormRequest.php  
 └── Services/  
      ├── ArticleService.php  
      └── UmkmService.php

### **Example Code Standard: ArticleService.php**

namespace App\\Services;

use App\\Models\\Article;  
use Illuminate\\Support\\Facades\\Cache;  
use Illuminate\\Support\\Str;

class ArticleService  
{  
    /\*\*  
     \* Retrieve cached featured articles to prevent unnecessary DB queries.  
     \*/  
    public function getFeaturedArticles()  
    {  
        return Cache::remember('featured\_articles', now()-\>addMinutes(60), function () {  
            return Article::with('category')  
                \-\>where('is\_featured', true)  
                \-\>latest()  
                \-\>take(6)  
                \-\>get();  
        });  
    }

    /\*\*  
     \* Create article and flush relevant cache tags/keys.  
     \*/  
    public function storeArticle(array $data): Article  
    {  
        $data\['slug'\] \= Str::slug($data\['title'\]);

        if (isset($data\['image'\])) {  
            $data\['image\_path'\] \= $data\['image'\]-\>store('articles', 'public');  
        }

        $article \= Article::create($data);

        Cache::forget('featured\_articles');

        return $article;  
    }  
}

## **7\. 24–48 Hour Action Checklist (Rapid Sprint)**

### **Phase 1: Setup & Environment (Hours 0 – 4\)**

* ![][image5]Initialize Laravel 11 project: composer create-project laravel/laravel lokalhub  
* ![][image5]Install Laravel Breeze for quick authentication: composer require laravel/breeze  
* ![][image5]Set up MySQL local database and configure .env  
* ![][image5]Create Database Migrations for categories, articles, and umkms with index attributes.

### **Phase 2: Core Development & Logic (Hours 4 – 16\)**

* ![][image5]Create Models and Eloquent Relationships.  
* ![][image5]Build ArticleFormRequest & UmkmFormRequest.  
* ![][image5]Build ArticleService & UmkmService containing query optimization and caching.  
* ![][image5]Build Controllers (ArticleController, UmkmController) using Dependency Injection.  
* ![][image5]Seed Database with realistic dummy data (15+ articles, 15+ UMKM records) using Database Seeders.

### **Phase 3: UI & Interactive Frontend (Hours 16 – 28\)**

* ![][image5]Setup responsive layout using Tailwind CSS.  
* ![][image5]Build Landing Page (Featured News Carousel \+ UMKM Grid).  
* ![][image5]Build Search & Category Filtering bar.  
* ![][image5]Build Admin Management Dashboard (Tables for CRUD operations).

### **Phase 4: API, Testing & Debugging (Hours 28 – 36\)**

* ![][image5]Expose REST API Endpoints with JSON Response.  
* ![][image5]Verify query count reduction using Laravel Debugbar/Telescope (Eliminate ![][image1] queries).  
* ![][image5]Verify performance under load and ensure cache invalidation functions correctly.

### **Phase 5: Deployment & Evidence Artifacts (Hours 36 – 48\)**

* ![][image5]Push code to GitHub repository.  
* ![][image5]Deploy database & web app to Railway/Render/Vercel.  
* ![][image5]Take high-resolution screenshots for PDF document creation (Home Page, Admin CRUD, Database Query Log).  
* ![][image5]Record 3-minute intro video following the provided video script.

## **8\. Alignment Matrix with LokalKotim.ID Requirements**

| **Requirement Item** | **Provided Solution in Project** |

| **Laravel / PHP** | Core framework, routing, ORM, Blade engine |

| **MySQL Database** | Indexed relational schema, optimized foreign key constraints |

| **HTML, CSS & JS** | Tailwind CSS responsive UI, interactive AJAX/Alpine filter |

| **Git / GitHub** | Clean commit history showing structured development progress |

| **Problem Solving Proof** | Solved ![][image1] query bottleneck using Eager Loading & Caching |

| **Clean Code Proof** | Service Pattern \+ Form Requests (Separation of Concerns) |

[image1]: <data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADYAAAAaCAYAAAD8K6+QAAACIElEQVR4Xu2VT0gbURDGE0SICGIpbcT8eRuTU0FBUi8q3hSLh/ZWKBR6tFB67rWH4lGkeOqhoBRBUUFQyVnITQTxItSzHkQovXizv+lu0sd00+StkgjdDz7IzpuZzLczbzaRiBHj/sEY8w4ewjN4ms/nF+3zTCbzEPs3+MXinO3TLhSLxcfa1hAImfA87yXFHsAbeG2fl8vlbnym4VdYga/x92yfNqCL/52kthV98E8Q9ICgPXgk4jAltU8ulxsTP21vBaVS6RGdz2p7MxQKhRHe4bG8bHjlLIyAUbgddO4aAUPaRzqlba2CvM/hB21vBpkW4gZgSnI4C5Oi4QLB/QRX+f1e+2D/rG2tIqowG87CGJM+ArYQ80SepVtB65/VfOSM590/UW7oiLCg6C0RGJiSxl8iazIKYiDpC1keVpgTOiJMioZLto0EP+BFNpsdludgTN/aPi7oiDApWi8GEuxL1+SupdPpXn5vyla0fcJQu+z4DtrE9oYcn0LsAzpHIzgLw3kDjto26U4wjlUKeIrAiqxs2ycMsp6N/8mQj73Nc3gZYj/RORohirDVxN/fLblny8YXd3ObMRR0ZBQbFU2ScePftZ90Ykqfu6CtwoL7MAs/wpQ+Z3H0GP+unXoOdyEMdyCsi/h5uAP79WEddGDG+N+q36MWdGZc+2F7RaL12tqPiqjCZMFQw3erzjolp/ZvO6IKixEjRowYMf4n/ALOaaXt+T2IqQAAAABJRU5ErkJggg==>

[image2]: <data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAADoAAAAZCAYAAABggz2wAAACmElEQVR4Xu1Wv2sUQRi9Q4RYiIo/kLu9m73bgxM7PUTxXxDUSmIhBMFCa9EQ7CSFdUBESQhRtFAULARRgoqFip2NgaQRC5sIngiCgfhe9pvLd+Pu3NpcCMyDx86878fM21l2t1QKCNiciON4pF6vXzHG3ClC5F5gHcYn3FgescYN1O0iOXbjOTzMdVDzGuMlxQUn7zp6Huh3lYF2u70dyfPgH1X8DFwBf1tNFqT2iHVoPo7xKvgZnAHvgsvUEPugenVR+6VWqyVRFG0z6Q3iZlehv0fuWVzPgOeg3Qa/So+LXEfyz4OL1MGbkm9r3oEr7N3vzAEa7kfiJ1xHrYZNHTHpppdVahnzCXCeE1ynsdBsp9PZyrm6YdzkuC3C+Bi0Jfa0GuZzsuk5q1kkSbJPbkCvh9P7lM6vVqu7TWp2EtOyjvUBG6gg6SUKIqVlGeVjdBDaYxnPYtHTNuYxOgLtAa5HreYzSshJ9WI+owT0a+ACD82N9SCbf8hmVsszKqf/QjZ/X59SnlEC2rTeIE0wT5vRgH4IvMd1OB9klOshtshDc2Ne5Bn1wWfURZZRjKeyTBAeo2XMR6H/wjVWejEM0egr+2LBuFvEKHKfm/UX3UfwGzjh1hTCEI12zfpnwz2tHpzeY3xEyUaj0YbxW+zTbDZ3uHUDMUSj+tF9UtCom1OG2asmfXfsdGJ+bIRR1mSYWMMAo/zERBJb+/YWxkYY9WGQ0VartVf6TbkxLzab0Th98/4Aj7uxXPBPB0ZPougn+B3SFjcnC6hJTPoWpIHJWL6BWUDsqeT1fb/zUKlU9iD3rdRcsno9/XceM+mhXC75/ow0pFEms+4kIX9W9j/0HxbN1XkaefmK/Ia+KRU1GRAQEBAQEPDf+AvCNG8EJUApqwAAAABJRU5ErkJggg==>

[image3]: <data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAFMAAAAZCAYAAABNcRIKAAADxklEQVR4Xu2YTUiUQRjH32UJCvqy2oJ1dXbVkrqUWRQF0SGK6BDRoQ/qUOShDtKpbzxEYHgpgrrUQYQQQoIMiiArUSKrQ9GhxAoP0iGxgxV4EOz37Duj47Sz7KpBxfuHP/POM88zO/Of533e0SCIECFChOkjlUotymQyy1y7hZhSalNZWVmS57g7aFBeXl7CPKq2tnaWO/bfI5FIzEWAOoT6mk6nz7jjAsYysAvexLeT9j1ca/vIYRB/B3sfvA+/wF22z38NhLnChn/CH3Asl5iSrYy9gW3aFMfvMv1eEVkMCDkHWzvz9VRWVi4Nwiw+Cgexb5yY7R+EvGKFvGbyStLE2XSLT0x86hkbQdTtlm2Vzrzr0qfdKT7EHzc+VVVVCWxv4UMR29j/GVRUVCxgow1s4HMhYhr4xKyurp6H/YkIJwIau9RNbB9FLLoxxppdwX2xfzVYaAUL7ofHppoBPjERbT32IRFOf3iysIQas4QdEn873jevgYxpyvzraFvhJzgCm3Q9P6Xnl3LUVVpamrLixf8pPA+vwT53DYUgRhasJvgBfFdMFuaC8mxaMk1vzCum9coXLSaxtSqsvXJgHSKo2PWHTH63g+ezQViKsqVEhaUlpuM7KSfzzXyMZdw15IUUdIK6aV8y2bYgzzWlUPg2TX+32FUeMa3sLVpM51DqjV389e+O11vr0J5InNh4fpVMJpeYOBBz1+BDXMRToZDyhcyezkzAt2lsu+CoyiMmrIGDanpiToq1xLxgbFY5scUUnw/o0kjMBjjb+OeFvqI8I2BNMINCCnybtrLOK6a1yRkX047LJSYi9oifxeFiS162XjLRIxVePfa4DsXCt2l+o0QvWDKvxtitjfXJ4mnbVJjB45d0n1A2fD5FiDnplkB/M+O3g6kkG4Er4V1+9ECxJ2JDecTUYxfhdw5wi7FZ9atV+xyEo9gPGx/rnvmceRcau40ZEHO8zmrIHwstjq04MMEN+InJ6+Q64Y7ng/iz6HZZPPFX007d4QOwnLF+xpq1SRZ8TgRI679uuK4spv9ChWUoKxztfvrD0pq5XMjHA59u+A2/rcauwgMcg5dMkujbywB8ba5HPPdyt15h4vR8J0x/ytAbaoKf2XiDO54LJgNy0fbTH74B/A/Q3lLh5vcF1uuks/UdfMxzo/jQng7y3Dbc34Qf0xM3iHEyzyHXBlvS4RWql/ae9GH/dN7Q36Az7aT848Edmw70vEfgDl/2y0Ykw9jUXjlcd/wPQA4zLh9nKQPpQr/mESJEiBAhQoQIEQS/AN0Fi4+JLKQ5AAAAAElFTkSuQmCC>

[image4]: <data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAACAAAAAZCAYAAABQDyyRAAABtklEQVR4Xu2Vu0vDUBSHA8VBEBykCjZt2lQQXIu4uAg+EAd1UgcHR11009HRwUUEFQoiHf0HnMXdxyKo2EUsoujg5CDod9pciIc0baQdlH7wo8m559V7kxPLavFfSSaTvblcrs1vi8fjHa7rdvptkZBgx3FWtD0I/AroHeXRIbpEb2hE+9ZECqfT6U2Ci6lUalWvB+E18OXTI7Gj2q8mBG5LYRpYky3U69XwGihQdJ/YuSixZRKJRJcUj1rYIMWJndb2UAjaRQ+yzbZtt+v1KHgNzHg5d8k5jDmm/crIP8R5pxGFDd4RFDOZTD+/k+iO/Af6zSiTzWa7ncqTOmtV6zIi5MpTcN3cc72I7dMJe4twOsLhht2YtxrUiIG5MEjuV3Sl135AE66vkQW9/lvIOUDOEnrRa6HIuZlmAs8vAHw3nMq7f25svh0o+X3rQsYqgXvo2jueUPBZpvFbNGZsPIzjxH+gE79vJKQRkm9pu4YZYlP8FN8huZed4/qY4k/G1nRk7MouOJVvgXwHntGU9msq3nxZQhOh05Th00d3Z+i+Dl3o+EYQ4yHpkTOuJfHTwS1a/Gm+AX/td8cCcZ19AAAAAElFTkSuQmCC>

[image5]: <data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAmwAAAAZCAYAAACM5XJ+AAAAU0lEQVR4Xu3BMQEAAADCoPVPbQsvoAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAE4G8kkAARU8JQ8AAAAASUVORK5CYII=>