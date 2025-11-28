<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Electronics Category
        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'description' => 'Electronic devices and accessories',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'parent_id' => $electronics->id,
            'name' => 'Smartphones',
            'slug' => 'smartphones',
            'description' => 'Mobile phones and smartphones',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'parent_id' => $electronics->id,
            'name' => 'Laptops',
            'slug' => 'laptops',
            'description' => 'Laptop computers and notebooks',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'parent_id' => $electronics->id,
            'name' => 'Tablets',
            'slug' => 'tablets',
            'description' => 'Tablet computers and e-readers',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        Category::create([
            'parent_id' => $electronics->id,
            'name' => 'Headphones',
            'slug' => 'headphones',
            'description' => 'Headphones, earbuds, and audio accessories',
            'is_active' => true,
            'sort_order' => 4,
        ]);

        // Clothing Category
        $clothing = Category::create([
            'name' => 'Clothing',
            'slug' => 'clothing',
            'description' => 'Fashion and apparel',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'parent_id' => $clothing->id,
            'name' => 'Men\'s Clothing',
            'slug' => 'mens-clothing',
            'description' => 'Clothing for men',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'parent_id' => $clothing->id,
            'name' => 'Women\'s Clothing',
            'slug' => 'womens-clothing',
            'description' => 'Clothing for women',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'parent_id' => $clothing->id,
            'name' => 'Kids\' Clothing',
            'slug' => 'kids-clothing',
            'description' => 'Clothing for children',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Home & Garden Category
        $homeGarden = Category::create([
            'name' => 'Home & Garden',
            'slug' => 'home-garden',
            'description' => 'Home decor, furniture, and garden supplies',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        Category::create([
            'parent_id' => $homeGarden->id,
            'name' => 'Furniture',
            'slug' => 'furniture',
            'description' => 'Indoor and outdoor furniture',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'parent_id' => $homeGarden->id,
            'name' => 'Decor',
            'slug' => 'decor',
            'description' => 'Home decoration and accessories',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Category::create([
            'parent_id' => $homeGarden->id,
            'name' => 'Garden Tools',
            'slug' => 'garden-tools',
            'description' => 'Gardening tools and equipment',
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Sports & Outdoors Category
        $sports = Category::create([
            'name' => 'Sports & Outdoors',
            'slug' => 'sports-outdoors',
            'description' => 'Sports equipment and outdoor gear',
            'is_active' => true,
            'sort_order' => 4,
        ]);

        Category::create([
            'parent_id' => $sports->id,
            'name' => 'Fitness Equipment',
            'slug' => 'fitness-equipment',
            'description' => 'Exercise and fitness gear',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'parent_id' => $sports->id,
            'name' => 'Camping & Hiking',
            'slug' => 'camping-hiking',
            'description' => 'Camping and hiking equipment',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Books Category
        Category::create([
            'name' => 'Books',
            'slug' => 'books',
            'description' => 'Books and literature',
            'is_active' => true,
            'sort_order' => 5,
        ]);

        // Beauty & Personal Care Category
        $beauty = Category::create([
            'name' => 'Beauty & Personal Care',
            'slug' => 'beauty-personal-care',
            'description' => 'Beauty products and personal care items',
            'is_active' => true,
            'sort_order' => 6,
        ]);

        Category::create([
            'parent_id' => $beauty->id,
            'name' => 'Skincare',
            'slug' => 'skincare',
            'description' => 'Skincare products and treatments',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Category::create([
            'parent_id' => $beauty->id,
            'name' => 'Makeup',
            'slug' => 'makeup',
            'description' => 'Makeup and cosmetics',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        // Inactive category for testing
        Category::create([
            'name' => 'Inactive Category',
            'slug' => 'inactive-category',
            'description' => 'This category is inactive for testing purposes',
            'is_active' => false,
            'sort_order' => 99,
        ]);
    }
}
