<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Казахстан', 'Россия', 'США', 'Великобритания', 'Франция', 'Япония', 'Южная Корея'] as $name) {
            Country::firstOrCreate(['name' => $name]);
        }
    }
}
