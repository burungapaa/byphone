<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'order_code' => Order::generateOrderCode(),
            'total_price' => fake()->numberBetween(2, 40) * 1000000,
            'status' => Order::STATUS_PENDING,
            'address' => fake()->address(),
            'payment_method' => array_key_first(Order::PAYMENT_METHODS),
            'notes' => null,
        ];
    }
}
