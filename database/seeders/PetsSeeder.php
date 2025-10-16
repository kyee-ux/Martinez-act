<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pets;
use App\Models\Shelter;

class PetsSeeder extends Seeder
{
    public function run(): void
    {
        // Make sure shelters exist
        $shelters = Shelter::all();

        // If no shelters yet, create first
        if ($shelters->count() === 0) {
            $shelters = Shelter::factory()->count(3)->create();
        }

        // Create 5 pets for each shelter
        foreach ($shelters as $shelter) {
            Pets::factory()->count(5)->create([
                'shelter_id' => $shelter->id,
            ]);
        }
    }
}
