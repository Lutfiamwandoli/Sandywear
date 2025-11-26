<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Contoh ambil kategori kalau suatu saat mau dipakai
        $tasCategory = Category::where('name', 'Tas')->first();
        $dompetCategory = Category::where('name', 'Dompet')->first();
        $sendalCategory = Category::where('name', 'Sendal')->first();

        // Kalau belum mau isi data produk, biarkan kosong
        // Product::create([...]);
    }
}
