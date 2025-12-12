<?php

namespace Database\Seeders;

use DB;
use Illuminate\Database\Seeder;
use Carbon\Carbon;


class Category extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                
        DB::table('categories')->insert([
            [
                'name' => 'economy',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'job_title_id' => 1,
            ],
            [
                'name' => 'comfort',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'job_title_id' => 2,
            ],
            [
                'name' => 'business',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'job_title_id' => 1,
            ],
            [
                'name' => 'representative',
                'created_at' => Carbon::now()->format('Y-m-d H:i:s'),
                'job_title_id' => 3,
            ],            
        ]);
    }
    
}
