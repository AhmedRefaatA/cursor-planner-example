<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all categories
        $categories = Category::all();

        if ($categories->isEmpty()) {
            $this->command->warn('No categories found. Please run CategorySeeder first.');
            return;
        }

        // Create products for each category
        foreach ($categories as $category) {
            Product::factory()
                ->count(5)
                ->active()
                ->create([
                    'category_id' => $category->id,
                ]);
        }

        // Create some additional random products
        Product::factory()
            ->count(20)
            ->create();
    }
}
