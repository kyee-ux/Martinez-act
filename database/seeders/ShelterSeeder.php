<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shelter;

class ShelterSeeder extends Seeder
{
    public function run(): void
    {
        // Create 3 shelters
        Shelter::factory()->count(3)->create();
    }
}
