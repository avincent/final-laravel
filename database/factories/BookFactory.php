<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Model>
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
            'supplier_id' => \App\Models\Supplier::factory(),
            'title' => $this->faker->sentence(3),
            'description' => $this->faker->paragraph(),
            'stocks' => $this->faker->numberBetween(0, 100),
            'amount' => $this->faker->randomFloat(2, 5, 500),
            //
        ];
    }
}
