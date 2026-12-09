<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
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
        return [
            'code' => Order::buatKode(),
            'customer_name' => fake()->name(),
            'phone' => fake()->numerify('08##########'),
            'email' => fake()->safeEmail(),
            'address' => fake()->streetAddress(),
            'city' => 'Kota Administrasi Jakarta Selatan',
            'district' => 'Tebet',
            'village' => 'Tebet Barat',
            'province' => 'DKI Jakarta',
            'postal_code' => '12810',
            'wilayah_kode' => '31.74.01.1001',
            'subtotal' => 100000,
            'shipping_cost' => 15000,
            'total' => 115000,
            'status' => OrderStatus::PendingPayment,
            'payment_token' => fake()->uuid(),
            'payment_link' => 'https://sandbox.doku.com/checkout-link-v2/'.fake()->lexify('????????????'),
        ];
    }
}
