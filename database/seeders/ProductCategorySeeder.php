<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Shampoo & Conditioner',
                'description' => 'Produk sampo dan conditioner rambut.',
            ],
            [
                'name' => 'Hair Care & Vitamin',
                'description' => 'Vitamin, serum, masker, dan perawatan rambut.',
            ],
            [
                'name' => 'Hair Coloring',
                'description' => 'Pewarna rambut dan bahan pendukung coloring.',
            ],
            [
                'name' => 'Hair Treatment',
                'description' => 'Bahan smoothing, creambath, dan treatment rambut.',
            ],
            [
                'name' => 'Eyelash & Brow',
                'description' => 'Produk dan bahan eyelash serta sulam alis.',
            ],
            [
                'name' => 'Nail Art',
                'description' => 'Produk dan bahan perawatan kuku serta nail art.',
            ],
            [
                'name' => 'Salon Supplies',
                'description' => 'Perlengkapan dan kebutuhan operasional salon.',
            ],
            [
                'name' => 'Lainnya',
                'description' => 'Kategori produk lainnya.',
            ],
        ];

        foreach ($categories as $category) {
            ProductCategory::firstOrCreate(
                ['name' => $category['name']],
                $category
            );
        }
    }
}
