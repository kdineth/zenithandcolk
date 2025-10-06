<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\Order;

class AddressFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'     => User::factory(),
            'order_id'    => null, // can be filled when you attach to an order
            'type'        => $this->faker->randomElement(['shipping','billing']),
            'name'        => $this->faker->name(),
            'line1'       => $this->faker->streetAddress(),
            'line2'       => $this->faker->optional()->secondaryAddress(),
            'city'        => $this->faker->city(),
            'state'       => $this->faker->state(),
            'postal_code' => $this->faker->postcode(),
            'country'     => 'LK',
            'phone'       => $this->faker->phoneNumber(),
        ];
    }
}
