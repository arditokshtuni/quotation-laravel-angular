<?php

namespace Database\Seeders;

use App\Models\AgeLoad;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AgeLoadSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // We are not treating ages < 18 and ages > 70 for the test purpose
        DB::table('age_loads')->insert([
            [
                'min_age' => 18,
                'max_age' => 30,
                'load_value' => 0.6,
            ],
            [
                'min_age' => 31,
                'max_age' => 40,
                'load_value' => 0.7,
            ],
            [
                'min_age' => 41,
                'max_age' => 50,
                'load_value' => 0.8,
            ],
            [
                'min_age' => 51,
                'max_age' => 60,
                'load_value' => 0.9,
            ],
            [
                'min_age' => 61,
                'max_age' => 70,
                'load_value' => 1,
            ],
        ]);
    }
}
