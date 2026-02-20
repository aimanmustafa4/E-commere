<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this -> faker ->word,
            'seller_name' => $this -> faker->name(gender:'female'),
            'category' => $this -> faker -> word,
            'description' => $this -> faker ->paragraph,
            'price' => $this -> faker -> numberBetween(100, 1000),


        ];
    }
}
