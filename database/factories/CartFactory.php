<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class CartFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'    => User::factory(),
            'session_id' => null,
            'status'     => $this->faker->randomElement(['active','converted','abandoned']),
        ];
    }
}
