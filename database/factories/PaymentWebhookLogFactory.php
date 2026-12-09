<?php

namespace Database\Factories;

use App\Models\PaymentWebhookLog;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PaymentWebhookLog>
 */
class PaymentWebhookLogFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'event' => 'SUCCESS',
            'payment_id' => fake()->uuid(),
            'payload' => ['transaction' => ['status' => 'SUCCESS']],
            'result' => 'diterima',
        ];
    }
}
