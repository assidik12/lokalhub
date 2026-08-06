<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Umkm;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UmkmSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::where('type', 'umkm')->get();

        if ($categories->isEmpty()) {
            return;
        }

        $umkms = [
            [
                'business_name' => 'Dapur Sambal Raja & Ayam Bakar Khas',
                'category_slug' => 'kuliner-makanan-khas',
                'owner_name' => 'Bambang Hartono',
                'whatsapp_number' => '6281234567890',
                'address' => 'Jl. Merdeka No. 45, Kecamatan Kota',
                'description' => 'Warung kuliner spesialis ayam bakar dengan 12 varian rasa sambal khas nusantara. Melayani pesanan katering nasi kotak untuk acara resepsi dan rapat kantor.',
                'banner_path' => 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => true,
            ],
            [
                'business_name' => 'Kopi Sentosa & Roastery Lokal',
                'category_slug' => 'kuliner-makanan-khas',
                'owner_name' => 'Siti Nurhaliza',
                'whatsapp_number' => '6282198765432',
                'address' => 'Jl. Pemuda No. 12, Samping Alun-alun',
                'description' => 'Produsen dan kedai kopi olahan biji kopi pilihan petani daerah. Menyediakan roasted beans house blend dan single origin dengan profil sangrai mediuam dark.',
                'banner_path' => 'https://images.unsplash.com/photo-1501339847302-ac426a4a7cbb?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => true,
            ],
            [
                'business_name' => 'Batik Tulis Pesona Nusantara',
                'category_slug' => 'fashion-konveksi',
                'owner_name' => 'Hj. Aminah Kusuma',
                'whatsapp_number' => '6285711223344',
                'address' => 'Jl. Veteran No. 88, Sentra Batik Daerah',
                'description' => 'Rumah produksi batik tulis dan batik cap dengan pewarna alami mahoni dan indigo. Melayani kustomisasi seragam kantor, gaun pesta, dan kemeja batik eksklusif.',
                'banner_path' => 'https://images.unsplash.com/photo-1606744837616-56c9a5c6a6eb?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => true,
            ],
            [
                'business_name' => 'Kriya Kayu Ukir & Souvenir Etnik',
                'category_slug' => 'kerajinan-tangan-souvenir',
                'owner_name' => 'Agus Priyanto',
                'whatsapp_number' => '6281399887766',
                'address' => 'Desa Kerajinan Kayu RT 03/RW 02',
                'description' => 'Pengrajin kerajinan hiasan dinding, tempat tisu, plakat penghargaan, dan miniatur etnik berbahan dasar kayu jati pilihan bernilai seni tinggi.',
                'banner_path' => 'https://images.unsplash.com/photo-1513519245088-0e12902e5a38?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => true,
            ],
            [
                'business_name' => 'Rumah Madu Hutan Murni',
                'category_slug' => 'pertanian-perkebunan',
                'owner_name' => 'Dr. Hendra Wijaya',
                'whatsapp_number' => '6287855443322',
                'address' => 'Jl. Gatot Subroto No. 34',
                'description' => 'Pemasok madu murni hasil panen lebah hutan liar teruji laboratorium. Bebas campuran gula buatan dan bahan pengawet, terbukti aman untuk kesehatan.',
                'banner_path' => 'https://images.unsplash.com/photo-1587049352847-4a222e784d38?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => true,
            ],
            [
                'business_name' => 'Konveksi Kaos Sablon Cepat',
                'category_slug' => 'fashion-konveksi',
                'owner_name' => 'Rian Ardiansyah',
                'whatsapp_number' => '6289644332211',
                'address' => 'Jl. Diponegoro No. 101',
                'description' => 'Jasa jahit dan sablon kaos komunitas, kemeja lapangan, dan jaket organisasi. Pengerjaan rapi dengan bahan katun combed berkualitas tinggi.',
                'banner_path' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => false,
            ],
            [
                'business_name' => 'Keripik Singkong & Pisang Lumer',
                'category_slug' => 'kuliner-makanan-khas',
                'owner_name' => 'Nenek Salamah',
                'whatsapp_number' => '6281277665544',
                'address' => 'Gg. Melati No. 5, RT 01/RW 04',
                'description' => 'Camilan olahan keripik rasa gurih pedas dan cokelat lumer manis. Dikemas higienis dengan ketahanan hingga 6 bulan tanpa pengawet.',
                'banner_path' => 'https://images.unsplash.com/photo-1599490659213-e2b9527bd087?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => false,
            ],
            [
                'business_name' => 'Servis & Maintenance AC Bergaransi',
                'category_slug' => 'jasa-perdagangan',
                'is_verified' => true,
                'owner_name' => 'Eko Prasetyo',
                'whatsapp_number' => '6285211998877',
                'address' => 'Jl. Ahmad Yani No. 67',
                'description' => 'Layanan perawatan dan perbaikan pendingin ruangan (AC) rumah maupun perkantoran. Bergaransi 30 hari dengan teknisi berpengalaman dan jujur.',
                'banner_path' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80',
            ],
            [
                'business_name' => 'Anyaman Bambu & Tas Ramah Lingkungan',
                'category_slug' => 'kerajinan-tangan-souvenir',
                'owner_name' => 'Wati Ratnasari',
                'whatsapp_number' => '6283899001122',
                'address' => 'Desa Wisata Anyaman bambu No. 9',
                'description' => 'Produsen tas belanja, besek makanan, dan aneka perlengkapan dapur tradisional bernuansa natural terbuat dari serat bambu berkualitas.',
                'banner_path' => 'https://images.unsplash.com/photo-1590874103328-eac38a683ce7?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => true,
            ],
            [
                'business_name' => 'Bibit Tanaman Buah Unggul',
                'category_slug' => 'pertanian-perkebunan',
                'owner_name' => 'Tulus Waluyo',
                'whatsapp_number' => '6281122334455',
                'address' => 'Jl. Raya Ringroad Selatan Km 4',
                'description' => 'Penangkar bibit buah alpukat miki, durian musang king, dan mangga mahachanok siap tanam dengan sertifikat keaslian varietas.',
                'banner_path' => 'https://images.unsplash.com/photo-1585320806297-9794b3e4eeae?auto=format&fit=crop&w=1200&q=80',
                'is_verified' => false,
            ],
        ];

        foreach ($umkms as $item) {
            $category = Category::where('slug', $item['category_slug'])->first();

            if ($category) {
                Umkm::updateOrCreate(
                    ['slug' => Str::slug($item['business_name'])],
                    [
                        'category_id' => $category->id,
                        'business_name' => $item['business_name'],
                        'owner_name' => $item['owner_name'],
                        'whatsapp_number' => $item['whatsapp_number'],
                        'address' => $item['address'],
                        'description' => $item['description'],
                        'banner_path' => $item['banner_path'],
                        'is_verified' => $item['is_verified'],
                    ]
                );
            }
        }
    }
}
