<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order >
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    //in definition method we will generate fake data for our orders table
    //this fake data
    public function definition(): array
    {
        return [
            'customer_name' => $this->faker->name(),
            'total_price'   => $this->faker->randomFloat(2, 50, 2000),
            'status'        => $this->faker->randomElement(['pending', 'completed', 'canceled']),
        ];
    }
}

