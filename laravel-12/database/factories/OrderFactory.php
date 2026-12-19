<?php

namespace Database\Factories;

use App\Models\Order;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = $this->faker->numberBetween(20000, 300000);
        $discount = $this->faker->randomElement([0, 0, 5000, 10000]);
        $total = max(0, $subtotal - $discount);
        $paidAmount = $total + $this->faker->randomElement([0, 5000, 10000, 20000]);

        return [
            'invoice_number' => 'TRX-'.now()->format('Ymd').'-'.$this->faker->unique()->numerify('####'),
            'member_id' => null,
            'user_id' => null,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'paid_amount' => $paidAmount,
            'change_amount' => $paidAmount - $total,
            'payment_method' => $this->faker->randomElement(['Cash', 'QRIS', 'Transfer']),
            'status' => 'Completed',
            'notes' => null,
            'ordered_at' => $this->faker->dateTimeBetween('-14 days', 'now'),
        ];
    }
}
