<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@apistore.com',
            'password' => Hash::make('admin123'),
            'phone' => '+1234567890',
            'role' => 'admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Admin Address
        Address::create([
            'user_id' => $admin->id,
            'type' => 'billing',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'phone' => '+1234567890',
            'address_line1' => '123 Admin Street',
            'address_line2' => 'Suite 100',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10001',
            'country' => 'USA',
            'is_default' => true,
        ]);

        // Create Customer Users with Addresses
        $customer1 = User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1987654321',
            'role' => 'customer',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        Address::create([
            'user_id' => $customer1->id,
            'type' => 'billing',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => '+1987654321',
            'address_line1' => '456 Oak Avenue',
            'city' => 'Los Angeles',
            'state' => 'CA',
            'postal_code' => '90001',
            'country' => 'USA',
            'is_default' => true,
        ]);

        Address::create([
            'user_id' => $customer1->id,
            'type' => 'shipping',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'phone' => '+1987654321',
            'address_line1' => '789 Pine Street',
            'address_line2' => 'Apt 4B',
            'city' => 'Los Angeles',
            'state' => 'CA',
            'postal_code' => '90002',
            'country' => 'USA',
            'is_default' => false,
        ]);

        $customer2 = User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1555123456',
            'role' => 'customer',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        Address::create([
            'user_id' => $customer2->id,
            'type' => 'billing',
            'first_name' => 'Jane',
            'last_name' => 'Smith',
            'phone' => '+1555123456',
            'address_line1' => '321 Maple Drive',
            'city' => 'Chicago',
            'state' => 'IL',
            'postal_code' => '60601',
            'country' => 'USA',
            'is_default' => true,
        ]);

        $customer3 = User::create([
            'name' => 'Bob Johnson',
            'email' => 'bob@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1444987654',
            'role' => 'customer',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        Address::create([
            'user_id' => $customer3->id,
            'type' => 'billing',
            'first_name' => 'Bob',
            'last_name' => 'Johnson',
            'phone' => '+1444987654',
            'address_line1' => '999 Elm Boulevard',
            'city' => 'Miami',
            'state' => 'FL',
            'postal_code' => '33101',
            'country' => 'USA',
            'is_default' => true,
        ]);

        // Create an inactive customer for testing
        User::create([
            'name' => 'Inactive User',
            'email' => 'inactive@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1333222111',
            'role' => 'customer',
            'is_active' => false,
            'email_verified_at' => now(),
        ]);
    }
}
