<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        Customer::insert([
            [
                'name' => 'Rahul Sharma',
                'email' => 'rahul@example.com',
                'phone' => '9876543210',
                'address' => 'Delhi',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Amit Kumar',
                'email' => 'amit@example.com',
                'phone' => '9876543211',
                'address' => 'Mumbai',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Priya Singh',
                'email' => 'priya@example.com',
                'phone' => '9876543212',
                'address' => 'Bangalore',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Neha Verma',
                'email' => 'neha@example.com',
                'phone' => '9876543213',
                'address' => 'Pune',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Rohan Gupta',
                'email' => 'rohan@example.com',
                'phone' => '9876543214',
                'address' => 'Hyderabad',
                'status' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}