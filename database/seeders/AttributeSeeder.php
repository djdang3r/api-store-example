<?php

namespace Database\Seeders;

use App\Models\Attribute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Color Attribute
        Attribute::create([
            'name' => 'Color',
            'slug' => 'color',
            'type' => 'color',
            'values' => json_encode([
                ['label' => 'Black', 'value' => '#000000'],
                ['label' => 'White', 'value' => '#FFFFFF'],
                ['label' => 'Red', 'value' => '#FF0000'],
                ['label' => 'Blue', 'value' => '#0000FF'],
                ['label' => 'Green', 'value' => '#00FF00'],
                ['label' => 'Yellow', 'value' => '#FFFF00'],
                ['label' => 'Gray', 'value' => '#808080'],
                ['label' => 'Silver', 'value' => '#C0C0C0'],
                ['label' => 'Gold', 'value' => '#FFD700'],
                ['label' => 'Rose Gold', 'value' => '#B76E79'],
                ['label' => 'Navy', 'value' => '#000080'],
                ['label' => 'Pink', 'value' => '#FFC0CB'],
            ]),
        ]);

        // Size Attribute (for clothing)
        Attribute::create([
            'name' => 'Size',
            'slug' => 'size',
            'type' => 'select',
            'values' => json_encode([
                ['label' => 'XS', 'value' => 'xs'],
                ['label' => 'S', 'value' => 's'],
                ['label' => 'M', 'value' => 'm'],
                ['label' => 'L', 'value' => 'l'],
                ['label' => 'XL', 'value' => 'xl'],
                ['label' => 'XXL', 'value' => 'xxl'],
                ['label' => 'XXXL', 'value' => 'xxxl'],
            ]),
        ]);

        // Storage Capacity (for electronics)
        Attribute::create([
            'name' => 'Storage',
            'slug' => 'storage',
            'type' => 'select',
            'values' => json_encode([
                ['label' => '64GB', 'value' => '64gb'],
                ['label' => '128GB', 'value' => '128gb'],
                ['label' => '256GB', 'value' => '256gb'],
                ['label' => '512GB', 'value' => '512gb'],
                ['label' => '1TB', 'value' => '1tb'],
                ['label' => '2TB', 'value' => '2tb'],
            ]),
        ]);

        // Memory/RAM (for electronics)
        Attribute::create([
            'name' => 'RAM',
            'slug' => 'ram',
            'type' => 'select',
            'values' => json_encode([
                ['label' => '4GB', 'value' => '4gb'],
                ['label' => '8GB', 'value' => '8gb'],
                ['label' => '16GB', 'value' => '16gb'],
                ['label' => '32GB', 'value' => '32gb'],
                ['label' => '64GB', 'value' => '64gb'],
            ]),
        ]);

        // Material (for clothing and furniture)
        Attribute::create([
            'name' => 'Material',
            'slug' => 'material',
            'type' => 'select',
            'values' => json_encode([
                ['label' => 'Cotton', 'value' => 'cotton'],
                ['label' => 'Polyester', 'value' => 'polyester'],
                ['label' => 'Wool', 'value' => 'wool'],
                ['label' => 'Leather', 'value' => 'leather'],
                ['label' => 'Denim', 'value' => 'denim'],
                ['label' => 'Silk', 'value' => 'silk'],
                ['label' => 'Linen', 'value' => 'linen'],
                ['label' => 'Wood', 'value' => 'wood'],
                ['label' => 'Metal', 'value' => 'metal'],
                ['label' => 'Plastic', 'value' => 'plastic'],
                ['label' => 'Glass', 'value' => 'glass'],
            ]),
        ]);

        // Brand
        Attribute::create([
            'name' => 'Brand',
            'slug' => 'brand',
            'type' => 'select',
            'values' => json_encode([
                ['label' => 'Apple', 'value' => 'apple'],
                ['label' => 'Samsung', 'value' => 'samsung'],
                ['label' => 'Sony', 'value' => 'sony'],
                ['label' => 'LG', 'value' => 'lg'],
                ['label' => 'Dell', 'value' => 'dell'],
                ['label' => 'HP', 'value' => 'hp'],
                ['label' => 'Lenovo', 'value' => 'lenovo'],
                ['label' => 'Nike', 'value' => 'nike'],
                ['label' => 'Adidas', 'value' => 'adidas'],
                ['label' => 'Puma', 'value' => 'puma'],
                ['label' => 'Generic', 'value' => 'generic'],
            ]),
        ]);

        // Screen Size (for electronics)
        Attribute::create([
            'name' => 'Screen Size',
            'slug' => 'screen-size',
            'type' => 'select',
            'values' => json_encode([
                ['label' => '6 inches', 'value' => '6'],
                ['label' => '6.5 inches', 'value' => '6.5'],
                ['label' => '6.7 inches', 'value' => '6.7'],
                ['label' => '13 inches', 'value' => '13'],
                ['label' => '14 inches', 'value' => '14'],
                ['label' => '15 inches', 'value' => '15'],
                ['label' => '16 inches', 'value' => '16'],
                ['label' => '17 inches', 'value' => '17'],
            ]),
        ]);

        // Connectivity (for headphones/electronics)
        Attribute::create([
            'name' => 'Connectivity',
            'slug' => 'connectivity',
            'type' => 'select',
            'values' => json_encode([
                ['label' => 'Wired', 'value' => 'wired'],
                ['label' => 'Wireless', 'value' => 'wireless'],
                ['label' => 'Bluetooth', 'value' => 'bluetooth'],
                ['label' => 'Wi-Fi', 'value' => 'wifi'],
                ['label' => 'USB-C', 'value' => 'usb-c'],
                ['label' => '3.5mm Jack', 'value' => '3.5mm'],
            ]),
        ]);

        // Operating System
        Attribute::create([
            'name' => 'Operating System',
            'slug' => 'os',
            'type' => 'select',
            'values' => json_encode([
                ['label' => 'iOS', 'value' => 'ios'],
                ['label' => 'Android', 'value' => 'android'],
                ['label' => 'Windows', 'value' => 'windows'],
                ['label' => 'macOS', 'value' => 'macos'],
                ['label' => 'Linux', 'value' => 'linux'],
                ['label' => 'Chrome OS', 'value' => 'chromeos'],
            ]),
        ]);

        // Condition
        Attribute::create([
            'name' => 'Condition',
            'slug' => 'condition',
            'type' => 'select',
            'values' => json_encode([
                ['label' => 'New', 'value' => 'new'],
                ['label' => 'Like New', 'value' => 'like-new'],
                ['label' => 'Good', 'value' => 'good'],
                ['label' => 'Fair', 'value' => 'fair'],
                ['label' => 'Refurbished', 'value' => 'refurbished'],
            ]),
        ]);

        // Weight (text field)
        Attribute::create([
            'name' => 'Weight',
            'slug' => 'weight',
            'type' => 'text',
            'values' => null,
        ]);

        // Warranty (text field)
        Attribute::create([
            'name' => 'Warranty',
            'slug' => 'warranty',
            'type' => 'text',
            'values' => null,
        ]);
    }
}
