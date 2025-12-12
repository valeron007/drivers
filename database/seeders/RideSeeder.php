<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class RideSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('rides')->insert([
            [
                'employee_id' => 1,
                'scheduled_time' => Carbon::createFromFormat('Y-m-d H:i:s', '2025-12-11 23:50:00'),
                'car_id' => 1,
            ],
            [
                'employee_id' => 2,
                'scheduled_time' => Carbon::createFromFormat('Y-m-d H:i:s', '2025-12-12 06:00:00'),
                'car_id' => 2,
            ],
            [
                'employee_id' => 3,
                'scheduled_time' => Carbon::createFromFormat('Y-m-d H:i:s', '2025-12-12 07:00:00'),
                'car_id' => 3,
            ]
        ]);
    }
}
