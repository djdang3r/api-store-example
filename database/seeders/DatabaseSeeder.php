<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run seeders in order (important for foreign key relationships)
        $this->call([
            UserSeeder::class,           // 1. Users and addresses
            CategorySeeder::class,       // 2. Categories
            AttributeSeeder::class,      // 3. Attributes
            ProductSeeder::class,        // 4. Products with variants, images, and attributes
        ]);
    }
}
