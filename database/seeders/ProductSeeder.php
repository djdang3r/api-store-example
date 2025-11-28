<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductVariant;
use App\Models\Category;
use App\Models\Attribute;
use App\Models\Inventory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $smartphones = Category::where('slug', 'smartphones')->first();
        $laptops = Category::where('slug', 'laptops')->first();
        $headphones = Category::where('slug', 'headphones')->first();
        $mensClothing = Category::where('slug', 'mens-clothing')->first();
        $womensClothing = Category::where('slug', 'womens-clothing')->first();

        // Get attributes
        $colorAttr = Attribute::where('slug', 'color')->first();
        $storageAttr = Attribute::where('slug', 'storage')->first();
        $ramAttr = Attribute::where('slug', 'ram')->first();
        $sizeAttr = Attribute::where('slug', 'size')->first();
        $brandAttr = Attribute::where('slug', 'brand')->first();
        $materialAttr = Attribute::where('slug', 'material')->first();
        $conditionAttr = Attribute::where('slug', 'condition')->first();

        // ========== PRODUCT 1: iPhone 15 Pro ==========
        $iphone = Product::create([
            'category_id' => $smartphones->id,
            'name' => 'iPhone 15 Pro',
            'slug' => 'iphone-15-pro',
            'description' => 'The latest iPhone with advanced features, A17 Pro chip, and titanium design.',
            'price' => 999.00,
            'sale_price' => null,
            'sku' => 'IPH15PRO-BLK-256',
            'barcode' => '194253777694',
            'stock_quantity' => 50,
            'stock_status' => 'in_stock',
            'weight' => 187,
            'length' => 146.6,
            'width' => 70.6,
            'height' => 8.25,
            'is_featured' => true,
            'is_active' => true,
        ]);

        // Attach attributes
        $iphone->attributes()->attach([
            $colorAttr->id => ['value' => 'Black'],
            $storageAttr->id => ['value' => '256GB'],
            $brandAttr->id => ['value' => 'Apple'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        // Create images
        ProductImage::create([
            'product_id' => $iphone->id,
            'image_path' => '/images/products/iphone-15-pro-black.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // Create variants
        $iphoneVariant1 = ProductVariant::create([
            'product_id' => $iphone->id,
            'name' => 'iPhone 15 Pro - Black 128GB',
            'sku' => 'IPH15PRO-BLK-128',
            'price' => 899.00,
            'stock_quantity' => 30,
            'attributes' => json_encode(['color' => 'Black', 'storage' => '128GB']),
        ]);

        $iphoneVariant2 = ProductVariant::create([
            'product_id' => $iphone->id,
            'name' => 'iPhone 15 Pro - Silver 256GB',
            'sku' => 'IPH15PRO-SLV-256',
            'price' => 999.00,
            'stock_quantity' => 25,
            'attributes' => json_encode(['color' => 'Silver', 'storage' => '256GB']),
        ]);

        // ========== PRODUCT 2: MacBook Pro 16" ==========
        $macbook = Product::create([
            'category_id' => $laptops->id,
            'name' => 'MacBook Pro 16"',
            'slug' => 'macbook-pro-16',
            'description' => 'Powerful MacBook Pro with M3 chip, perfect for professionals.',
            'price' => 2499.00,
            'sale_price' => 2299.00,
            'sku' => 'MBP16-M3-512',
            'barcode' => '194253252252',
            'stock_quantity' => 20,
            'stock_status' => 'in_stock',
            'weight' => 2100,
            'length' => 355.7,
            'width' => 248.1,
            'height' => 16.8,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $macbook->attributes()->attach([
            $colorAttr->id => ['value' => 'Space Gray'],
            $storageAttr->id => ['value' => '512GB'],
            $ramAttr->id => ['value' => '16GB'],
            $brandAttr->id => ['value' => 'Apple'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        ProductImage::create([
            'product_id' => $macbook->id,
            'image_path' => '/images/products/macbook-pro-16.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // ========== PRODUCT 3: Samsung Galaxy S24 ==========
        $samsung = Product::create([
            'category_id' => $smartphones->id,
            'name' => 'Samsung Galaxy S24',
            'slug' => 'samsung-galaxy-s24',
            'description' => 'Latest Samsung flagship with AI features and stunning display.',
            'price' => 799.00,
            'sale_price' => 749.00,
            'sku' => 'SGS24-BLK-256',
            'barcode' => '887276776234',
            'stock_quantity' => 40,
            'stock_status' => 'in_stock',
            'weight' => 168,
            'length' => 147.0,
            'width' => 70.6,
            'height' => 7.6,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $samsung->attributes()->attach([
            $colorAttr->id => ['value' => 'Black'],
            $storageAttr->id => ['value' => '256GB'],
            $brandAttr->id => ['value' => 'Samsung'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        ProductImage::create([
            'product_id' => $samsung->id,
            'image_path' => '/images/products/samsung-s24.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // ========== PRODUCT 4: Sony WH-1000XM5 Headphones ==========
        $sonyHeadphones = Product::create([
            'category_id' => $headphones->id,
            'name' => 'Sony WH-1000XM5',
            'slug' => 'sony-wh-1000xm5',
            'description' => 'Industry-leading noise canceling headphones with exceptional sound quality.',
            'price' => 399.00,
            'sale_price' => 349.00,
            'sku' => 'SONY-WH1000XM5-BLK',
            'barcode' => '027242923416',
            'stock_quantity' => 60,
            'stock_status' => 'in_stock',
            'weight' => 250,
            'length' => 210,
            'width' => 185,
            'height' => 90,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $sonyHeadphones->attributes()->attach([
            $colorAttr->id => ['value' => 'Black'],
            $brandAttr->id => ['value' => 'Sony'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        ProductImage::create([
            'product_id' => $sonyHeadphones->id,
            'image_path' => '/images/products/sony-wh1000xm5.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // ========== PRODUCT 5: Men's Classic T-Shirt ==========
        $tshirt = Product::create([
            'category_id' => $mensClothing->id,
            'name' => 'Men\'s Classic Cotton T-Shirt',
            'slug' => 'mens-classic-tshirt',
            'description' => 'Comfortable 100% cotton t-shirt perfect for everyday wear.',
            'price' => 24.99,
            'sale_price' => null,
            'sku' => 'TSHIRT-BLK-M',
            'barcode' => '123456789012',
            'stock_quantity' => 150,
            'stock_status' => 'in_stock',
            'weight' => 200,
            'length' => 30,
            'width' => 25,
            'height' => 2,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $tshirt->attributes()->attach([
            $colorAttr->id => ['value' => 'Black'],
            $sizeAttr->id => ['value' => 'M'],
            $materialAttr->id => ['value' => 'Cotton'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        ProductImage::create([
            'product_id' => $tshirt->id,
            'image_path' => '/images/products/mens-tshirt-black.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // Create size variants
        ProductVariant::create([
            'product_id' => $tshirt->id,
            'name' => 'Men\'s Classic T-Shirt - Black S',
            'sku' => 'TSHIRT-BLK-S',
            'price' => 24.99,
            'stock_quantity' => 100,
            'attributes' => json_encode(['color' => 'Black', 'size' => 'S']),
        ]);

        ProductVariant::create([
            'product_id' => $tshirt->id,
            'name' => 'Men\'s Classic T-Shirt - Black L',
            'sku' => 'TSHIRT-BLK-L',
            'price' => 24.99,
            'stock_quantity' => 120,
            'attributes' => json_encode(['color' => 'Black', 'size' => 'L']),
        ]);

        ProductVariant::create([
            'product_id' => $tshirt->id,
            'name' => 'Men\'s Classic T-Shirt - Black XL',
            'sku' => 'TSHIRT-BLK-XL',
            'price' => 24.99,
            'stock_quantity' => 80,
            'attributes' => json_encode(['color' => 'Black', 'size' => 'XL']),
        ]);

        // ========== PRODUCT 6: Women's Denim Jeans ==========
        $jeans = Product::create([
            'category_id' => $womensClothing->id,
            'name' => 'Women\'s Slim Fit Denim Jeans',
            'slug' => 'womens-slim-jeans',
            'description' => 'Stylish and comfortable slim fit jeans made from premium denim.',
            'price' => 59.99,
            'sale_price' => 49.99,
            'sku' => 'JEANS-BLU-28',
            'barcode' => '234567890123',
            'stock_quantity' => 80,
            'stock_status' => 'in_stock',
            'weight' => 500,
            'length' => 40,
            'width' => 30,
            'height' => 3,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $jeans->attributes()->attach([
            $colorAttr->id => ['value' => 'Blue'],
            $materialAttr->id => ['value' => 'Denim'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        ProductImage::create([
            'product_id' => $jeans->id,
            'image_path' => '/images/products/womens-jeans-blue.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // ========== PRODUCT 7: Dell XPS 15 Laptop ==========
        $dellXps = Product::create([
            'category_id' => $laptops->id,
            'name' => 'Dell XPS 15',
            'slug' => 'dell-xps-15',
            'description' => 'Premium laptop with stunning InfinityEdge display and powerful performance.',
            'price' => 1799.00,
            'sale_price' => null,
            'sku' => 'DELL-XPS15-512',
            'barcode' => '884116332671',
            'stock_quantity' => 15,
            'stock_status' => 'in_stock',
            'weight' => 1800,
            'length' => 344.7,
            'width' => 230.1,
            'height' => 18,
            'is_featured' => false,
            'is_active' => true,
        ]);

        $dellXps->attributes()->attach([
            $colorAttr->id => ['value' => 'Silver'],
            $storageAttr->id => ['value' => '512GB'],
            $ramAttr->id => ['value' => '16GB'],
            $brandAttr->id => ['value' => 'Dell'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        ProductImage::create([
            'product_id' => $dellXps->id,
            'image_path' => '/images/products/dell-xps-15.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // ========== PRODUCT 8: AirPods Pro (2nd Gen) ==========
        $airpods = Product::create([
            'category_id' => $headphones->id,
            'name' => 'AirPods Pro (2nd Generation)',
            'slug' => 'airpods-pro-2',
            'description' => 'Premium wireless earbuds with active noise cancellation.',
            'price' => 249.00,
            'sale_price' => null,
            'sku' => 'AIRPODS-PRO2',
            'barcode' => '194253399858',
            'stock_quantity' => 100,
            'stock_status' => 'in_stock',
            'weight' => 50,
            'length' => 60.6,
            'width' => 45.2,
            'height' => 21.7,
            'is_featured' => true,
            'is_active' => true,
        ]);

        $airpods->attributes()->attach([
            $colorAttr->id => ['value' => 'White'],
            $brandAttr->id => ['value' => 'Apple'],
            $conditionAttr->id => ['value' => 'New'],
        ]);

        ProductImage::create([
            'product_id' => $airpods->id,
            'image_path' => '/images/products/airpods-pro-2.jpg',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        // ========== PRODUCT 9: Out of Stock Product for Testing ==========
        Product::create([
            'category_id' => $smartphones->id,
            'name' => 'Out of Stock Phone',
            'slug' => 'out-of-stock-phone',
            'description' => 'This product is out of stock for testing purposes.',
            'price' => 599.00,
            'sale_price' => null,
            'sku' => 'OOS-PHONE',
            'barcode' => '999999999999',
            'stock_quantity' => 0,
            'stock_status' => 'out_of_stock',
            'weight' => 150,
            'length' => 145,
            'width' => 70,
            'height' => 8,
            'is_featured' => false,
            'is_active' => true,
        ]);

        // ========== PRODUCT 10: Inactive Product for Testing ==========
        Product::create([
            'category_id' => $laptops->id,
            'name' => 'Inactive Laptop',
            'slug' => 'inactive-laptop',
            'description' => 'This product is inactive for testing purposes.',
            'price' => 999.00,
            'sale_price' => null,
            'sku' => 'INACTIVE-LAPTOP',
            'barcode' => '888888888888',
            'stock_quantity' => 10,
            'stock_status' => 'in_stock',
            'weight' => 1500,
            'length' => 340,
            'width' => 230,
            'height' => 17,
            'is_featured' => false,
            'is_active' => false,
        ]);
    }
}
