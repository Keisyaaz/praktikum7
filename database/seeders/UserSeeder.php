<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Models\Seller;
use App\Models\Customer;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        Admin::create([
            'name' => 'Super Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'super_admin' => 'yes'
        ]);

        // Seller
        Seller::create([
            'name' => 'Seller User',
            'email' => 'seller@example.com',
            'password' => Hash::make('password123')
        ]);

        // Customer
        Customer::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123')
        ]);
    }
}
