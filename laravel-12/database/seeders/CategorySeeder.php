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
        $categories = [
            ['name' => 'Makanan', 'description' => 'Produk makanan siap saji dan bahan pokok'],
            ['name' => 'Minuman', 'description' => 'Minuman kemasan, kopi, teh, dan air mineral'],
            ['name' => 'Snack', 'description' => 'Camilan ringan, biskuit, dan keripik'],
            ['name' => 'Elektronik', 'description' => 'Aksesoris dan perangkat elektronik harian'],
            ['name' => 'Alat Tulis', 'description' => 'Kebutuhan kantor dan perlengkapan sekolah'],
            ['name' => 'Kebutuhan Rumah', 'description' => 'Sabun, deterjen, dan perlengkapan rumah tangga'],
            ['name' => 'Perawatan Diri', 'description' => 'Produk kesehatan dan perawatan tubuh'],
            ['name' => 'Lainnya', 'description' => 'Kategori umum untuk produk lainnya'],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'is_active' => true,
                ]
            );
        }
    }
}
