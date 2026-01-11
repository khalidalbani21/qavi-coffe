<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin
        Admin::create([
            'admin_name' => 'Hilmi Adam Albani',
            'username' => 'hilmi',
            'password' => Hash::make('password123'), // Ganti dengan password yang sesuai
            'admin_telp' => '08834824782',
            'admin_email' => 'hilmialbani21@gmail.com'
        ]);
        
        Admin::create([
            'admin_name' => 'Khalid Adam Albani',
            'username' => 'khalid',
            'password' => Hash::make('password123'),
            'admin_telp' => '0895392053460',
            'admin_email' => 'khalidalbani21@gmail.com'
        ]);

        // Create categories
        $categories = [
            ['category_name' => 'Coffee'],
            ['category_name' => 'Non-Coffee'],
            ['category_name' => 'Appetizer'],
            ['category_name' => 'Rice Selection'],
            ['category_name' => 'Burger Selection'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create sample products
        $products = [
            [
                'category_id' => 1,
                'product_name' => 'Milk Coffee Series',
                'product_price' => 28000,
                'product_description' => 'Pilihan varian tersedia. Lihat detail untuk harga.',
                'product_image' => 'Picture1.png',
                'product_status' => 1,
                'average_rating' => 4.5
            ],
            [
                'category_id' => 1,
                'product_name' => 'Americano',
                'product_price' => 22000,
                'product_description' => 'Pilihan varian tersedia. Lihat detail untuk harga.',
                'product_image' => 'Americano-lyche-kinda.png',
                'product_status' => 1,
                'average_rating' => 4.2
            ],
            [
                'category_id' => 2,
                'product_name' => 'Regal Series',
                'product_price' => 28000,
                'product_description' => 'Signature non-coffee regal flavor series',
                'product_image' => 'Picture14.png',
                'product_status' => 1,
                'average_rating' => 4.6
            ]
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create variants for first product
        $variants = [
            ['product_id' => 1, 'variant_name' => 'Qavi', 'variant_price' => 28000],
            ['product_id' => 1, 'variant_name' => 'Taro', 'variant_price' => 31000],
            ['product_id' => 1, 'variant_name' => 'Regal', 'variant_price' => 31000],
            ['product_id' => 1, 'variant_name' => 'Qahava', 'variant_price' => 33000],
            ['product_id' => 2, 'variant_name' => 'Americano', 'variant_price' => 22000],
            ['product_id' => 2, 'variant_name' => 'Americano Lychee', 'variant_price' => 30000],
        ];

        foreach ($variants as $variant) {
            ProductVariant::create($variant);
        }
    }
}