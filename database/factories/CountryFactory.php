<?php

namespace Database\Factories;

use App\Models\Country;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Country> */
class CountryFactory extends Factory
{
    public function definition(): array
    {
        return ['name' => Str::limit(fake()->unique()->country(), 50, '')];
    }
}
