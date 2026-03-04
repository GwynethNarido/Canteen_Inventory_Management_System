<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    $products = [
        ['product_code' => 'SNK-001', 'product_name' => 'Glazed Donut', 'price' => 35.00],
        ['product_code' => 'SNK-002', 'product_name' => 'Chocolate Muffin', 'price' => 45.00],
        ['product_code' => 'BEV-001', 'product_name' => 'Bottled Water 500ml', 'price' => 15.00],
        ['product_code' => 'BEV-002', 'product_name' => 'Iced Coffee Latte', 'price' => 55.00],
        ['product_code' => 'ML-001', 'product_name' => 'Chicken Adobo with Rice', 'price' => 85.00],
        ['product_code' => 'ML-002', 'product_name' => 'Pork Sisig Bowl', 'price' => 90.00],
    ];

    foreach ($products as $product) {
        \App\Models\Product::create($product);
    }
}
}