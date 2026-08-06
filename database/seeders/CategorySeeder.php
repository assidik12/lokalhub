<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $newsCategories = [
            'Pemerintahan & Kebijakan',
            'Ekonomi & Bisnis',
            'Pendidikan & Budaya',
            'Infrastruktur Daerah',
            'Wisata & Kuliner',
        ];

        foreach ($newsCategories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'type' => 'news',
                ]
            );
        }

        $umkmCategories = [
            'Kuliner & Makanan khas',
            'Kerajinan Tangan & Souvenir',
            'Fashion & Konveksi',
            'Pertanian & Perkebunan',
            'Jasa & Perdagangan',
        ];

        foreach ($umkmCategories as $name) {
            Category::updateOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'type' => 'umkm',
                ]
            );
        }
    }
}
