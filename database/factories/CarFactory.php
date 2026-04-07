<?php

namespace Database\Factories;

use App\Models\Mf;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'make' => fake()->word(),
            'model' => fake()->asciify('car-****'),
            'produced_on' => fake()->date('Y-m-d'),
            'description' => fake()->sentence(),
            'image' => 'https://images.unsplash.com/photo-1502877338535-766e1452684a?q=80&w=2672&auto=format&fit=crop',
            'price' => fake()->numberBetween(10000, 100000),
            'mf_id' => Mf::inRandomOrder()->first()->id
        ];
    }
}
