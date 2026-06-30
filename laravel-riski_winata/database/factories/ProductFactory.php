<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [

            'name' => $this->faker->word(),

            'description' => $this->faker->sentence(),

            'price' => $this->faker->numberBetween(10000, 1000000),

            'stock' => $this->faker->numberBetween(1, 100),

            'category' => $this->faker->randomElement([
                'Elektronik',
                'Fashion',
                'Makanan',
                'Olahraga',
            ]),

        ];
    }
}
