<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 0; $i < 50; $i++) {
            $price = fake()->randomFloat(2, 10, 500); // $10 - $500
            $discount = fake()->boolean(70) ? fake()->randomFloat(2, 5, $price - 1) : null;

            Product::create([
                'name' => fake()->words(3, true),
                'description' => fake()->paragraph,
                'image' => 'products/' . Str::uuid() . '.jpg', // You can update this if you use real images
                'price' => $price,
                'priceAfterDiscount' => $discount,
                'quantity' => fake()->numberBetween(1, 100),
            ]);
        }
    }
    
}
