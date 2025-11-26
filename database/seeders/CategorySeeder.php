<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Tas',
                'description' => 'Koleksi tas berkualitas untuk berbagai kebutuhan sehari-hari',
                'image' => 'categories/tas.jpg'
            ],
            [
                'name' => 'Sepatu',
                'description' => 'Sepatu stylish dan nyaman untuk pria dan wanita',
                'image' => 'categories/sepatu.jpg'
            ],
            [
                'name' => 'Dompet',
                'description' => 'Dompet dan aksesori kecil berkualitas tinggi',
                'image' => 'categories/dompet.jpg'
            ],
            [
                'name' => 'Sendal',
                'description' => 'Sendal dan alas kaki santai untuk kenyamanan maksimal',
                'image' => 'categories/sendal.jpg'
            ]
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
