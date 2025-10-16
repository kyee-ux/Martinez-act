<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Shelter;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Shelter>
 */
class ShelterFactory extends Factory
{
    protected $model = Shelter::class;

    public function definition(): array
{
    return [
        'name' => $this->faker->company() . ' Shelter',
        'location' => $this->faker->city(),
    ];
}
}
