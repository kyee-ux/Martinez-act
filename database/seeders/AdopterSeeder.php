<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Adopter;
use App\Models\Pets;

class AdopterSeeder extends Seeder
{
    public function run(): void
    {
        // Get some pets (only if there are any)
        $pets = Pets::all();

        // Only create adopters for some pets (e.g. 50% of them)
        foreach ($pets as $pet) {
            if (rand(0, 1)) {
                Adopter::factory()->create([
                    'pet_id' => $pet->id,
                ]);

                // Mark as adopted
                $pet->update(['adopted' => true]);
            }
        }
    }
}
