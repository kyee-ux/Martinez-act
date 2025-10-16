<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Pets;
use App\Models\Shelter;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pets>
 */
class PetsFactory extends Factory
{
     protected $model = Pets::class;
    public function definition(): array
{
    return [
        'shelter_id' => Shelter::inRandomOrder()->first()->id ?? Shelter::factory(),
        'name' => $this->faker->firstName(),
        'type' => $this->faker->randomElement(['Dog', 'Cat', 'Rabbit']),
        'age' => $this->faker->numberBetween(1, 10),
        'adopted' => $this->faker->boolean(),
    ];
}
}
