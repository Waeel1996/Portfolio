<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Create test user
        User::updateOrCreate([
            'name' => 'John Doe',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'phone' => '+1234567890',
            'address' => 'New York, USA'
        ]);

        // Create test categories
        $categories = [
            ['name' => 'Electronics', 'description' => 'Electronic devices and gadgets'],
            ['name' => 'Clothing', 'description' => 'Men and women clothing'],
            ['name' => 'Books', 'description' => 'Books in various categories'],
            ['name' => 'Home & Garden', 'description' => 'Home and garden products'],
            ['name' => 'Sports',        'description' => 'Sporting goods and accessories'],
            ['name' => 'Toys',                    'description' => 'Kids toys and games'],
            ['name' => 'Beauty & Personal Care',  'description' => 'Beauty, grooming, and self-care'],
            ['name' => 'Pet Supplies',            'description' => 'Food and accessories for pets'],
        ];

        foreach ($categories as $c) {
            Category::updateOrCreate(
                ['name' => $c['name']],
                ['description' => $c['description'], 'slug' => Str::slug($c['name'])]
            );
        }

        // Create test products
        $products = [
            [
                'name' => 'Smartphone',
                'description' => 'High-end smartphone with advanced features',
                'price' => 699.99,
                'category_id' => 1,
                'stock_quantity' => 50
            ],
            [
                'name' => 'Laptop',
                'description' => 'Gaming laptop with high performance',
                'price' => 1299.99,
                'category_id' => 1,
                'stock_quantity' => 25
            ],
            [
                'name' => 'Cotton T-Shirt',
                'description' => 'Premium quality cotton t-shirt',
                'price' => 29.99,
                'category_id' => 2,
                'stock_quantity' => 100
            ],
            [
                'name' => 'Jeans',
                'description' => 'Classic blue jeans',
                'price' => 79.99,
                'category_id' => 2,
                'stock_quantity' => 75
            ],
            [
                'name' => 'Programming Book',
                'description' => 'Learn programming from scratch',
                'price' => 39.99,
                'category_id' => 3,
                'stock_quantity' => 30
            ],
            [
                'name' => 'Coffee Maker',
                'description' => 'Automatic coffee maker',
                'price' => 149.99,
                'category_id' => 4,
                'stock_quantity' => 20
            ]
        ];

        foreach ($products as $product) {
            Product::updateOrCreate($product);
        }
    }
}
