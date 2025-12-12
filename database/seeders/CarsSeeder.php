<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;
use App\Models\Car;


class CarsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        DB::table('cars')->insert([
            [
                'name' => 'bmw x5',
                'serial_number' => "101rar",
                'driver_id' => 1,
                'category_id' => 1,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'name' => 'volvo',
                'driver_id' => 2,
                'serial_number' => "102rar",
                'category_id' => 3,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'name' => 'mustang',
                'serial_number' => "103rar",
                'driver_id' => 3,
                'category_id' => 4,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],
            [
                'name' => 'iskra',
                'serial_number' => "103rar",
                'driver_id' => 3,
                'category_id' => 4,
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
            ],

        ]);
    }
}
