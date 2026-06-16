<?php

namespace Database\Seeders;

use App\Models\Professional;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProfessionalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Professional::create([
            'id' => 1,
            'name' => 'Dr. Smith',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Professional::create([
            'id' => 2,
            'name' => 'Dr. Johnson',
            'created_at' => now(),
            'updated_at' => now(),
        ]); 
        Professional::create([
            'id' => 3,
            'name' => 'Dr. Williams',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
