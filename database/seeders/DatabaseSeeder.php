<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sneakerid.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Brands
        $brands = collect(['Nike', 'Adidas', 'New Balance', 'Puma', 'Jordan']);
        $brands->each(function ($name) {
            Brand::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        });

        // Categories
        $categories = collect(['Running', 'Basketball', 'Lifestyle', 'Training']);
        $categories->each(function ($name) {
            Category::create([
                'name' => $name,
                'slug' => Str::slug($name),
            ]);
        });

        // Products (20 sample products)
        $products = [
            ['name' => 'Air Max 90', 'brand' => 'Nike', 'category' => 'Running', 'price' => 189.99, 'gender' => 'men', 'featured' => true],
            ['name' => 'Air Jordan 1 Retro High', 'brand' => 'Jordan', 'category' => 'Basketball', 'price' => 249.99, 'gender' => 'men', 'featured' => true],
            ['name' => 'Ultraboost 22', 'brand' => 'Adidas', 'category' => 'Running', 'price' => 219.99, 'gender' => 'women', 'featured' => true],
            ['name' => '574 Core', 'brand' => 'New Balance', 'category' => 'Lifestyle', 'price' => 109.99, 'gender' => 'unisex', 'featured' => false],
            ['name' => 'RS-X Effect', 'brand' => 'Puma', 'category' => 'Lifestyle', 'price' => 129.99, 'gender' => 'men', 'featured' => false],
            ['name' => 'Air Force 1 Low', 'brand' => 'Nike', 'category' => 'Lifestyle', 'price' => 139.99, 'gender' => 'unisex', 'featured' => true],
            ['name' => 'Dame 7', 'brand' => 'Adidas', 'category' => 'Basketball', 'price' => 179.99, 'gender' => 'men', 'featured' => false],
            ['name' => 'Fresh Foam 1080v12', 'brand' => 'New Balance', 'category' => 'Running', 'price' => 164.99, 'gender' => 'women', 'featured' => false],
            ['name' => 'Suede Classic', 'brand' => 'Puma', 'category' => 'Lifestyle', 'price' => 89.99, 'gender' => 'unisex', 'featured' => false],
            ['name' => 'Air Max 270', 'brand' => 'Nike', 'category' => 'Running', 'price' => 159.99, 'gender' => 'men', 'featured' => true],
            ['name' => 'Air Jordan 4 Retro', 'brand' => 'Jordan', 'category' => 'Basketball', 'price' => 299.99, 'gender' => 'men', 'featured' => true],
            ['name' => 'NMD_R1', 'brand' => 'Adidas', 'category' => 'Lifestyle', 'price' => 149.99, 'gender' => 'unisex', 'featured' => false],
            ['name' => 'FuelCell Propel', 'brand' => 'New Balance', 'category' => 'Running', 'price' => 139.99, 'gender' => 'men', 'featured' => false],
            ['name' => 'Future Rider', 'brand' => 'Puma', 'category' => 'Lifestyle', 'price' => 99.99, 'gender' => 'women', 'featured' => false],
            ['name' => 'Air Jordan 11 Retro', 'brand' => 'Jordan', 'category' => 'Basketball', 'price' => 279.99, 'gender' => 'men', 'featured' => true],
            ['name' => 'Blazer Mid 77', 'brand' => 'Nike', 'category' => 'Lifestyle', 'price' => 119.99, 'gender' => 'unisex', 'featured' => false],
            ['name' => 'Stan Smith', 'brand' => 'Adidas', 'category' => 'Lifestyle', 'price' => 99.99, 'gender' => 'unisex', 'featured' => true],
            ['name' => 'Fresh Foam 990v5', 'brand' => 'New Balance', 'category' => 'Running', 'price' => 184.99, 'gender' => 'men', 'featured' => false],
            ['name' => 'Revolution 6', 'brand' => 'Nike', 'category' => 'Running', 'price' => 119.99, 'gender' => 'women', 'featured' => false],
            ['name' => 'Crosstrainers', 'brand' => 'Puma', 'category' => 'Training', 'price' => 109.99, 'gender' => 'unisex', 'featured' => false],
        ];

        foreach ($products as $product) {
            $brand = Brand::where('name', $product['brand'])->first();
            $category = Category::where('name', $product['category'])->first();

            Product::create([
                'brand_id' => $brand->id,
                'category_id' => $category->id,
                'name' => $product['name'],
                'slug' => Str::slug($product['name']),
                'sku' => 'SKU-' . strtoupper(Str::random(6)),
                'description' => 'Premium ' . strtolower($product['name']) . ' from ' . $product['brand'] . '. ' . ucfirst($product['gender']) . '\'s ' . strtolower($product['category']) . ' sneakers.',
                'price' => $product['price'],
                'stock' => rand(5, 100),
                'gender' => $product['gender'],
                'color' => ['Black', 'White', 'Red', 'Blue'][rand(0, 3)],
                'release_date' => now()->subDays(rand(1, 365)),
                'thumbnail' => 'https://picsum.photos/seed/' . Str::slug($product['name']) . '/400/400',
                'is_featured' => $product['featured'],
                'status' => 'active',
            ]);
        }
    }
}
