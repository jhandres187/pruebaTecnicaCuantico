<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Reservation::create([
            'id' => 1001,
            'customer_id' => 1,
            'service_id' => 1,
            'professional_id' => 1,
            'start_at' => '2026-07-01 10:00:00',
            'end_at' => '2026-07-01 11:00:00',
            'status' => 'Active',
            'refund_amount' => null,
            'cancelled_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Reservation::create([
            'id' => 1002,
            'customer_id' => 1,
            'service_id' => 2,
            'professional_id' => 1,
            'start_at' => '2026-07-02 14:00:00',
            'end_at' => '2026-07-02 14:30:00',
            'status' => 'Active',
            'refund_amount' => null,
            'cancelled_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Reservation::create([
            'id' => 1003,
            'customer_id' => 1,
            'service_id' => 3,
            'professional_id' => 2,
            'start_at' => '2026-07-03 09:00:00',
            'end_at' => '2026-07-03 9:45:00',
            'status' => 'Active',
            'refund_amount' => null,
            'cancelled_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Reservation::create([
            'id' => 1004,
            'customer_id' => 2,
            'service_id' => 1,
            'professional_id' => 1,
            'start_at' => '2026-07-04 16:00:00',
            'end_at' => '2026-07-04 17:00:00',
            'status' => 'Cancelled',
            'refund_amount' => 100000,
            'cancelled_at' => '2026-07-01 08:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Reservation::create([
            'id' => 1005,
            'customer_id' => 3,
            'service_id' => 4,
            'professional_id' => 2,
            'start_at' => '2026-07-05 11:00:00',
            'end_at' => '2026-07-05 12:00:00',
            'status' => 'Active',
            'refund_amount' => null,
            'cancelled_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Reservation::create([
            'id' => 1006,
            'customer_id' => 4,
            'service_id' => 5,
            'professional_id' => 3,
            'start_at' => '2026-07-06 13:00:00',
            'end_at' => '2026-07-06 13:30:00',
            'status' => 'Active',
            'refund_amount' => null,
            'cancelled_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Reservation::create([
            'id' => 1007,
            'customer_id' => 3,
            'service_id' => 3,
            'professional_id' => 2,
            'start_at' => '2026-07-07 15:00:00',
            'end_at' => '2026-07-07 15:45:00',
            'status' => 'Active',
            'refund_amount' => null,
            'cancelled_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Reservation::create([
            'id' => 1008,
            'customer_id' => 4,
            'service_id' => 1,
            'professional_id' => 1,
            'start_at' => '2026-07-08 10:00:00',
            'end_at' => '2026-07-08 11:00:00',
            'status' => 'Active',
            'refund_amount' => null,
            'cancelled_at' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
