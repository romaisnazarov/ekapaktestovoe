<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $status = fake()->randomElement([
            'new',
            'confirmed',
            'processing',
            'shipped',
            'completed',
            'cancelled',
        ]);

        $confirmedAt = in_array($status, ['confirmed', 'processing', 'shipped', 'completed'], true)
            ? fake()->dateTimeBetween('-2 weeks', 'now')
            : null;

        $shippedAt = in_array($status, ['shipped', 'completed'], true)
            ? fake()->dateTimeBetween($confirmedAt ?? '-2 weeks', 'now')
            : null;

        return [
            'customer_id' => Customer::factory(),
            'status' => $status,
            'total_amount' => 0,
            'confirmed_at' => $confirmedAt,
            'shipped_at' => $shippedAt,
        ];
    }
}

