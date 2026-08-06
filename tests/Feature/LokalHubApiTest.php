<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Article;
use App\Models\Umkm;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LokalHubApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_articles_api_returns_uniform_json_structure(): void
    {
        $category = Category::create([
            'name' => 'Pemerintahan',
            'slug' => 'pemerintahan',
            'type' => 'news',
        ]);

        Article::create([
            'category_id' => $category->id,
            'title' => 'Berita Uji Coba System',
            'slug' => 'berita-uji-coba-system',
            'content' => 'Konten berita uji coba otomatis.',
            'is_featured' => true,
        ]);

        $response = $this->getJson('/api/v1/articles');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'title',
                        'slug',
                        'content',
                        'is_featured',
                        'category' => ['id', 'name', 'slug'],
                    ]
                ],
                'meta'
            ]);
    }

    public function test_umkms_api_returns_uniform_json_structure(): void
    {
        $category = Category::create([
            'name' => 'Kuliner',
            'slug' => 'kuliner',
            'type' => 'umkm',
        ]);

        Umkm::create([
            'category_id' => $category->id,
            'business_name' => 'Warung Ayam Goreng Uji',
            'slug' => 'warung-ayam-goreng-uji',
            'owner_name' => 'Budi',
            'whatsapp_number' => '62812345678',
            'address' => 'Jl. Test No. 1',
            'description' => 'Warung makan uji coba.',
            'is_verified' => true,
        ]);

        $response = $this->getJson('/api/v1/umkms');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    '*' => [
                        'id',
                        'business_name',
                        'slug',
                        'owner_name',
                        'whatsapp_number',
                        'whatsapp_link',
                        'address',
                        'description',
                        'is_verified',
                        'category' => ['id', 'name', 'slug'],
                    ]
                ],
                'meta'
            ]);
    }

    public function test_featured_articles_api_endpoint(): void
    {
        $response = $this->getJson('/api/v1/articles/featured');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);
    }

    public function test_verified_umkms_api_endpoint(): void
    {
        $response = $this->getJson('/api/v1/umkms/verified');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);
    }
}
