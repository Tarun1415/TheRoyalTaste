<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 200, 1500);
        $tax = round($subtotal * 0.05, 2);

        return [
            'order_number' => 'ORD-' . fake()->unique()->numberBetween(1001, 9999),
            'table_number' => fake()->numberBetween(1, 10),
            'customer_name' => fake()->name(),
            'phone' => fake()->numerify('98########'),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => round($subtotal + $tax, 2),
            'payment_method' => 'counter',
            'payment_status' => PaymentStatus::Pending,
            'status' => OrderStatus::Placed,
            'notes' => null,
        ];
    }
}
