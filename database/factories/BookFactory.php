<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //
            'title'=> fake()->sentence,
            'author'=>fake()->name,
            'short_description' => fake()->paragraph,
            'isbn'=>fake()->isbn13,
            'stock'=>fake()->numberBetween(0,50),
            'price'=>fake()->randomfloat(nbMaxDecimals: 2, min: 10, max: 100),
            'publication_year'=>fake()->numberBetween(1900,2025),
        ];
    }
}
