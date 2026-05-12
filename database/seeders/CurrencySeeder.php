<?php

namespace Database\Seeders;

use App\Models\Currency;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrencySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('currencies')->insert([
            [
                'currency' => 'USD',
            ],
            [
                'currency' => 'EUR',
            ],
            [
                'currency' => 'GBP',
            ],
        ]);
    }
}
