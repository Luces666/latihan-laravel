<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryIds = Category::pluck('id');

        if (Product::count() === 0) {
            Product::factory()->count(50)->create([
                'category_id' => fn () => $categoryIds->isNotEmpty() ? $categoryIds->random() : null,
            ]);

            return;
        }

        if ($categoryIds->isNotEmpty()) {
            Product::whereNull('category_id')->each(function (Product $product) use ($categoryIds): void {
                $product->update([
                    'category_id' => $categoryIds->random(),
                ]);
            });
        }
    }
}
