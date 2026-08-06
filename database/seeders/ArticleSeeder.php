<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::where('type', 'news')->get();

        if ($categories->isEmpty()) {
            return;
        }

        $articles = [
            [
                'title' => 'Pemerintah Kota Resmikan Pusat Inkubasi UMKM Lokal',
                'category_slug' => 'pemerintahan-kebijakan',
                'is_featured' => true,
                'content' => 'Pemerintah kota secara resmi meluncurkan fasilitas Pusat Inkubasi UMKM yang bertujuan memberikan pendampingan legalitas, sertifikasi halal, serta pelatihan pemasaran digital bagi para pelaku usaha lokal. Fasilitas ini dilengkapi dengan laboratorium fotografi produk dan studio live streaming.',
                'image_path' => 'https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 1250,
            ],
            [
                'title' => 'Festival Kuliner Nusantara Tarik Ribuan Pengunjung',
                'category_slug' => 'wisata-kuliner',
                'is_featured' => true,
                'content' => 'Acara tahunan Festival Kuliner Nusantara di alun-alun kota berhasil menyedot antusiasme masyarakat. Lebih dari 50 pedagang kuliner tradisional dan kreasi modern memamerkan racikan terbaik mereka selama tiga hari berturut-turut.',
                'image_path' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 980,
            ],
            [
                'title' => 'Pertumbuhan Ekonomi Kreatif Daerah Meningkat 15% di Kuartal Ini',
                'category_slug' => 'ekonomi-bisnis',
                'is_featured' => true,
                'content' => 'Dinas Perindustrian dan Perdagangan mencatat kenaikan signifikan pada sektor ekonomi kreatif. Transformasi digital serta adopsi pembayaran QRIS disinyalir menjadi dorongan utama transaksi belanja warga lokal.',
                'image_path' => 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 840,
            ],
            [
                'title' => 'Pembangunan Jalan Akses Sentra Kerajinan Resmi Dimulai',
                'category_slug' => 'infrastruktur-daerah',
                'is_featured' => false,
                'content' => 'Proyek pengaspalan dan perbaikan penerangan jalan menuju kawasan industri desa kerajinan resmi dimulai pekan ini. Pembangunan diproyeksikan selesai dalam 60 hari kerja untuk memperlancar logistik UMKM.',
                'image_path' => 'https://images.unsplash.com/photo-1584467735871-8e85353a8413?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 420,
            ],
            [
                'title' => 'Pelatihan Digital Marketing Gratis Bagi Wirausaha Muda',
                'category_slug' => 'pendidikan-budaya',
                'is_featured' => false,
                'content' => 'Komunitas Tekno Daerah menggelar workshop strategi branding dan optimasi media sosial tanpa dipungut biaya. Kegiatan ini diikuti oleh lebih dari 100 peserta muda dari berbagai kecamatan.',
                'image_path' => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 610,
            ],
            [
                'title' => 'Batik Motif Khas Daerah Tembus Pasar Ekspor Mancanegara',
                'category_slug' => 'ekonomi-bisnis',
                'is_featured' => true,
                'content' => 'Produk kerajinan kain batik tulis kontemporer buatan perajin lokal kini merambah pasar mancanegara, seperti Jepang dan Australia. Kualitas pewarnaan alam dan kerapian detail menjadi keunggulan daya saing utama.',
                'image_path' => 'https://images.unsplash.com/photo-1606744837616-56c9a5c6a6eb?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 1100,
            ],
            [
                'title' => 'Penataan Kawasan Wisata Sungai Selesai Dikerjakan',
                'category_slug' => 'wisata-kuliner',
                'is_featured' => false,
                'content' => 'Destinasi wisata bantaran sungai kini tampil menawan setelah dilengkapi pedestrian ramah disabilitas, gazebo keluarga, serta deretan lapak jajanan tradisional yang tertata rapi.',
                'image_path' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 750,
            ],
            [
                'title' => 'Pasar Tani Hadirkan Hasil Panen Segar Langsung Dari Petani',
                'category_slug' => 'ekonomi-bisnis',
                'is_featured' => false,
                'content' => 'Inisiatif Pasar Tani Minggu Pagi memotong rantai distribusi sayur dan buah segar. Warga menyambut antusias karena harga yang relatif lebih murah langsung dari tangan pertama.',
                'image_path' => 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 530,
            ],
            [
                'title' => 'Pameran Seni dan Produk Kriya Ramaikan Gedung Kesenian',
                'category_slug' => 'pendidikan-budaya',
                'is_featured' => false,
                'content' => 'Gedung kesenian kota menampilkan lebih dari 80 karya seni patung, ukiran kayu, dan lukisan lokal. Pameran ini sekaligus menjadi ruang kurasi bagi kolektor seni luar daerah.',
                'image_path' => 'https://images.unsplash.com/photo-1561214115-f2f134cc4912?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 390,
            ],
            [
                'title' => 'Program Sertifikasi Halal Gratis Kembali Dibuka',
                'category_slug' => 'pemerintahan-kebijakan',
                'is_featured' => false,
                'content' => 'Dinas Koperasi dan UMKM membuka kuota sertifikasi halal gratis tahap kedua bagi 200 pelaku usaha makanan dan minuman rumahan. Pendaftaran dapat dilakukan secara online.',
                'image_path' => 'https://images.unsplash.com/photo-1556910103-1c02745aae4d?auto=format&fit=crop&w=1200&q=80',
                'view_count' => 890,
            ],
        ];

        foreach ($articles as $item) {
            $category = Category::where('slug', $item['category_slug'])->first();

            if ($category) {
                Article::updateOrCreate(
                    ['slug' => Str::slug($item['title'])],
                    [
                        'category_id' => $category->id,
                        'title' => $item['title'],
                        'content' => $item['content'],
                        'image_path' => $item['image_path'],
                        'is_featured' => $item['is_featured'],
                        'view_count' => $item['view_count'],
                    ]
                );
            }
        }
    }
}
