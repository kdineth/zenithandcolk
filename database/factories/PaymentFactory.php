<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Order;

class PaymentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'order_id'       => Order::factory(),
            'amount'         => $this->faker->randomFloat(2, 1000, 200000),
            'method'         => $this->faker->randomElement(['card','cod','bank','other']),
            'status'         => $this->faker->randomElement(['pending','succeeded','failed','refunded']),
            'transaction_id' => $this->faker->optional()->uuid(),
            'meta'           => ['gateway' => $this->faker->randomElement(['stripe','payhere','paypal','manual'])],
        ];
    }
}
