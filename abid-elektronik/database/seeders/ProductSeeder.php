<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'thumbnail'    => 'images/iphone13pro.jpg',
                'category'     => 'Iphone 13 Pro',
                'product_name' => 'Iphone',
                'price'        => 12000000,
                'sku'          => 'IP13PRO',
                'created_at'   => now(), 'updated_at' => now(),
            ],
            [
                'thumbnail'    => 'images/sp02.jpg',
                'category'     => 'Samsung X flip',
                'product_name' => 'Samsung',
                'price'        => 20000000,
                'sku'          => 'SP02',
                'created_at'   => now(), 'updated_at' => now(),
            ],
            [
                'thumbnail'    => 'images/sp03.jpg',
                'category'     => 'Xiaomi Redmi Note 11 Pro',
                'product_name' => 'Xiaomi',
                'price'        => 3200000,
                'sku'          => 'SP03',
                'created_at'   => now(), 'updated_at' => now(),
            ],
        ]);
    }
}
