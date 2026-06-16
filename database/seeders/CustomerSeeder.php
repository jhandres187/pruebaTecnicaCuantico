<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'id' => 1,
            'name' => 'John Doe',
            'is_premium' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Customer::create([
            'id' => 2,
            'name' => 'Jane Smith',
            'is_premium' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Customer::create([
            'id' => 3,
            'name' => 'Alice Johnson',
            'is_premium' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Customer::create([
            'id' => 4,
            'name' => 'Bob Brown',
            'is_premium' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
