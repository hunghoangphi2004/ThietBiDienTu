<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'title' => 'Sushi colorful',
            'description' => '<p>Bữa đại tiệc sushi đầy màu sắc...</p>',
            'price' => 32000,
            'stock' => 100,
            'thumbnail' => 'https://res.cloudinary.com/dblcbne27/image/upload/v1761827515/zzzkeu1d.jpg',
            'status' => 'active',
            'slug' => 'sushi-colorful',
            'product_category_id' => 1, 
        ]);
    }
}
