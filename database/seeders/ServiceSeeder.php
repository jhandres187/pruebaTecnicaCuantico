<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Service::create([
            'id' => 1,
            'professional_id' => 1,
            'name' => 'Consulta General',
            'price' => 100000,
            'duration_minutes' => 60,
            'non_refundable' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Service::create([
            'id' => 2,
            'professional_id' => 1,
            'name' => 'Terapia Fisica',
            'price' => 150000,
            'duration_minutes' => 90,
            'non_refundable' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]); 
        Service::create([
            'id' => 3,
            'professional_id' => 2,
            'name' => 'Consulta Nutricional',
            'price' => 120000,
            'duration_minutes' => 45,
            'non_refundable' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Service::create([
            'id' => 4,
            'professional_id' => 2,
            'name' => 'Procedimiento Especial',
            'price' => 350000,
            'duration_minutes' => 120,
            'non_refundable' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Service::create([
            'id' => 5,
            'professional_id' => 3,
            'name' => 'Asesoria Express',
            'price' => 50000,
            'duration_minutes' => 30,
            'non_refundable' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
