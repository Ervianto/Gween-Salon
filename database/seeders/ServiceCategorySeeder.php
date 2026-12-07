<?php

namespace Database\Seeders;

use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Hair Treatment',
                'description' => 'Layanan perawatan rambut.',
                'sort_order' => 1,
            ],
            [
                'name' => 'Haircut, Coloring & Smoothing',
                'description' => 'Layanan potong, pewarnaan, dan pelurusan rambut.',
                'sort_order' => 2,
            ],
            [
                'name' => 'Eyelash Extension & Lash Lift',
                'description' => 'Layanan perawatan dan kecantikan bulu mata.',
                'sort_order' => 3,
            ],
            [
                'name' => 'Nail Art',
                'description' => 'Layanan perawatan dan dekorasi kuku.',
                'sort_order' => 4,
            ],
            [
                'name' => 'Sulam Alis & Tattoo',
                'description' => 'Layanan sulam alis dan kecantikan tattoo.',
                'sort_order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            ServiceCategory::updateOrCreate(
                ['name' => $category['name']],
                [
                    'description' => $category['description'],
                    'sort_order' => $category['sort_order'],
                    'is_active' => true,
                ]
            );
        }
    }
}