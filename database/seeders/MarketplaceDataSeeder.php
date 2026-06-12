<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MarketplaceDataSeeder extends Seeder
{
    /**
     * Seed core marketplace data: seller, store, categories, and products.
     */
    public function run(): void
    {
        $seller = User::firstOrNew(['email' => 'seller@emarket.test']);
        $seller->name = 'Demo Seller';
        $seller->first_name = 'Demo';
        $seller->last_name = 'Seller';
        $seller->phone = '0599000000';
        $seller->type = 'seller';
        $seller->password = $seller->exists ? $seller->password : Hash::make('password');
        $seller->save();

        $store = Store::firstOrNew(['name' => 'E-Market Demo Store']);
        $store->description = 'Demo store with ready-to-use products for testing.';
        $store->status = 'active';
        $store->logo_image = 'https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=400';
        $store->cover_image = 'https://images.unsplash.com/photo-1515169067868-5387ec356754?w=1200';
        $store->user_id = $seller->id;
        $store->save();

        $categories = [
            'Electronics' => 'Phones, laptops, and smart devices.',
            'Fashion' => 'Clothing, shoes, and lifestyle essentials.',
            'Home & Kitchen' => 'Appliances and kitchenware.',
            'Beauty' => 'Skincare and personal care products.',
            'Sports' => 'Fitness and outdoor activity products.',
        ];

        $categoryMap = [];
        foreach ($categories as $name => $description) {
            $category = Category::firstOrNew(['name' => $name]);
            $category->description = $description;
            $category->status = 'active';
            $category->parent_id = null;
            $category->image = 'https://images.unsplash.com/photo-1472851294608-062f824d29cc?w=800';
            $category->save();
            $categoryMap[$name] = $category->id;
        }

        $products = [
            ['name' => 'Wireless Earbuds Pro', 'category' => 'Electronics', 'price' => 79.99, 'quantity' => 120, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1590658268037-6bf12165a8df?w=800'],
            ['name' => '4K Smart TV 55 Inch', 'category' => 'Electronics', 'price' => 499.00, 'quantity' => 18, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1593784991095-a205069470b6?w=800'],
            ['name' => 'Mens Running Shoes', 'category' => 'Fashion', 'price' => 64.50, 'quantity' => 75, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800'],
            ['name' => 'Cotton Casual Hoodie', 'category' => 'Fashion', 'price' => 34.99, 'quantity' => 95, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800'],
            ['name' => 'Blender 1200W', 'category' => 'Home & Kitchen', 'price' => 89.00, 'quantity' => 34, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1622372738946-62e02505feb3?w=800'],
            ['name' => 'Non-Stick Pan Set', 'category' => 'Home & Kitchen', 'price' => 57.00, 'quantity' => 42, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1584990347449-a1f4f8b6d37f?w=800'],
            ['name' => 'Vitamin C Serum', 'category' => 'Beauty', 'price' => 21.99, 'quantity' => 80, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=800'],
            ['name' => 'Hydrating Face Cream', 'category' => 'Beauty', 'price' => 18.75, 'quantity' => 66, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800'],
            ['name' => 'Yoga Mat Premium', 'category' => 'Sports', 'price' => 27.30, 'quantity' => 58, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800'],
            ['name' => 'Adjustable Dumbbell 20kg', 'category' => 'Sports', 'price' => 139.00, 'quantity' => 22, 'status' => 'Published', 'image' => 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?w=800'],
        ];

        foreach ($products as $item) {
            $product = Product::firstOrNew([
                'name' => $item['name'],
                'store_id' => $store->id,
            ]);

            $product->category_id = $categoryMap[$item['category']] ?? null;
            $product->description = $item['name'] . ' - quality product ready for demo and testing.';
            $product->image = $item['image'];
            $product->price = $item['price'];
            $product->quantity = $item['quantity'];
            $product->status = $item['status'];
            $product->image_pos_x = 50;
            $product->image_pos_y = 50;
            $product->save();
        }
    }
}
