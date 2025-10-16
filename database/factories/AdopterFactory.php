<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Adopter;
use App\Models\Pets;
/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Adopter>
 */
class AdopterFactory extends Factory
{
    protected $model = Adopter::class;

    public function definition(): array
{
    return [
        'pet_id' => Pets::inRandomOrder()->first()->id ?? Pets::factory(),
        'name' => $this->faker->name(),
        'contact' => $this->faker->phoneNumber(),
    ];
}
}
