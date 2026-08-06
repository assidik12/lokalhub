<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class QueryEfficiencyTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Seed test data
        $newsCat = Category::create(['name' => 'Berita Test', 'slug' => 'berita-test', 'type' => 'news']);
        $umkmCat = Category::create(['name' => 'UMKM Test', 'slug' => 'umkm-test', 'type' => 'umkm']);

        for ($i = 1; $i <= 10; $i++) {
            Article::create([
                'category_id' => $newsCat->id,
                'title' => "Berita $i",
                'slug' => "berita-$i",
                'content' => "Konten berita $i",
                'is_featured' => true,
            ]);

            Umkm::create([
                'category_id' => $umkmCat->id,
                'business_name' => "Bisnis UMKM $i",
                'slug' => "bisnis-umkm-$i",
                'owner_name' => "Pemilik $i",
                'whatsapp_number' => "62812345678$i",
                'address' => "Alamat $i",
                'description' => "Deskripsi $i",
                'is_verified' => true,
            ]);
        }
    }

    public function test_homepage_database_query_count_is_minimal(): void
    {
        DB::enableQueryLog();

        $response = $this->get('/');

        $response->assertStatus(200);

        $queryCount = count(DB::getQueryLog());

        // Assert query count is <= 5 (Zero N+1 queries requirement)
        $this->assertLessThanOrEqual(5, $queryCount, "Homepage executed $queryCount queries, which exceeds limit of 5 queries.");
    }

    public function test_articles_index_database_query_count_is_minimal(): void
    {
        DB::enableQueryLog();

        $response = $this->get('/berita');

        $response->assertStatus(200);

        $queryCount = count(DB::getQueryLog());

        $this->assertLessThanOrEqual(5, $queryCount, "Articles index executed $queryCount queries, which exceeds limit of 5 queries.");
    }

    public function test_umkms_index_database_query_count_is_minimal(): void
    {
        DB::enableQueryLog();

        $response = $this->get('/umkm');

        $response->assertStatus(200);

        $queryCount = count(DB::getQueryLog());

        $this->assertLessThanOrEqual(5, $queryCount, "UMKMs index executed $queryCount queries, which exceeds limit of 5 queries.");
    }
}
