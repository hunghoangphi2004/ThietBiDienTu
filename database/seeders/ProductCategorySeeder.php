<?php

namespace Database\Seeders;
use App\Models\ProductCategory;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $food = ProductCategory::create([
            'title' => 'Thực phẩm',
            'slug' => 'thuc-pham',
            'status' => 'active',
        ]);

        ProductCategory::create([
            'title' => 'Sushi',
            'parent_id' => $food->id,
            'slug' => 'sushi',
            'status' => 'active',
        ]);
    }
}
