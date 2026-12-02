<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Series;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@9teenclothes.com'],
            [
                'name' => 'Admin 9teenclothes',
                'password' => Hash::make('password'),
            ]
        );

        $series = [
            [
                'name' => 'Chic Blouse Series',
                'slug' => 'chic-blouse-series',
                'description' => 'Blouse dengan kerah ruffle dan kancing depan, tersedia dalam beberapa warna netral dan cerah.',
                'products' => [
                    ['name' => 'Blouse Ruffle Putih', 'slug' => 'blouse-ruffle-putih', 'description' => 'Blouse lengan panjang warna putih dengan kerah ruffle, kancing depan, dan detail lipit di bagian dada.', 'price' => 140000, 'stock' => 12, 'image' => 'products/chic-blouse-series/blouse-ruffle-putih.png'],
                    ['name' => 'Blouse Ruffle Terracotta', 'slug' => 'blouse-ruffle-terracotta', 'description' => 'Blouse lengan panjang warna terracotta dengan kerah ruffle dan kancing depan.', 'price' => 145000, 'stock' => 8, 'image' => 'products/chic-blouse-series/blouse-ruffle-terracotta.png'],
                    ['name' => 'Blouse Ruffle Biru', 'slug' => 'blouse-ruffle-biru', 'description' => 'Blouse lengan panjang warna biru dengan kerah ruffle dan kancing depan.', 'price' => 145000, 'stock' => 6, 'image' => 'products/chic-blouse-series/blouse-ruffle-biru.png'],
                ],
            ],
            [
                'name' => 'Greta Series',
                'slug' => 'greta-series',
                'description' => 'Atasan berpotongan longgar dengan detail ruffle untuk kegiatan sehari-hari.',
                'products' => [
                    ['name' => 'Tunik Ruffle Putih', 'slug' => 'tunik-ruffle-putih', 'description' => 'Tunik longgar warna putih dengan tekstur smock di bagian dada dan lengan.', 'price' => 165000, 'stock' => 10, 'image' => 'products/greta-series/tunik-ruffle-putih.png'],
                    ['name' => 'Blouse Ruffle Motif Kotak', 'slug' => 'blouse-ruffle-motif-kotak', 'description' => 'Blouse motif kotak warna merah muda dengan kerah ruffle dan potongan longgar.', 'price' => 150000, 'stock' => 15, 'image' => 'products/greta-series/blouse-ruffle-motif-kotak.png'],
                ],
            ],
            [
                'name' => 'Kimono Series',
                'slug' => 'kimono-series',
                'description' => 'Kemeja dan tunik panjang berpotongan sopan untuk gaya modest sehari-hari.',
                'products' => [
                    ['name' => 'Kemeja Panjang Hitam', 'slug' => 'kemeja-panjang-hitam', 'description' => 'Kemeja panjang warna hitam dengan kancing depan, mudah dipadukan dengan celana kulot atau rok.', 'price' => 185000, 'stock' => 9, 'image' => 'products/kimono-series/kemeja-panjang-hitam.png'],
                    ['name' => 'Kemeja Panjang Abu-abu', 'slug' => 'kemeja-panjang-abu-abu', 'description' => 'Kemeja panjang warna abu-abu dengan kancing depan dan ikat di bagian pinggang.', 'price' => 175000, 'stock' => 4, 'image' => 'products/kimono-series/kemeja-panjang-abu-abu.png'],
                ],
            ],
            [
                'name' => 'Velove Series',
                'slug' => 'velove-series',
                'description' => 'Atasan dengan detail ikat dan potongan longgar untuk gaya feminine yang praktis.',
                'products' => [
                    ['name' => 'Atasan Tie Detail Sage', 'slug' => 'atasan-tie-detail-sage', 'description' => 'Atasan warna sage dengan detail ikat di depan dan potongan longgar.', 'price' => 160000, 'stock' => 7, 'image' => 'products/velove-series/atasan-tie-detail-sage.png'],
                    ['name' => 'Atasan Tie Detail Krem', 'slug' => 'atasan-tie-detail-krem', 'description' => 'Atasan warna krem dengan kancing depan dan detail ikat di pinggang.', 'price' => 155000, 'stock' => 11, 'image' => 'products/velove-series/atasan-tie-detail-krem.png'],
                    ['name' => 'Atasan Wrap Hitam', 'slug' => 'atasan-wrap-hitam', 'description' => 'Atasan wrap warna hitam dengan detail ikat di bagian depan.', 'price' => 170000, 'stock' => 5, 'image' => 'products/velove-series/atasan-wrap-hitam.png'],
                ],
            ],
        ];

        foreach ($series as $data) {
            $products = $data['products'];
            unset($data['products']);

            $seriesRecord = Series::updateOrCreate(
                ['slug' => $data['slug']],
                $data
            );

            foreach ($products as $product) {
                Product::updateOrCreate(
                    ['slug' => $product['slug']],
                    array_merge($product, ['series_id' => $seriesRecord->id])
                );
            }
        }
    }
}
