<?php

namespace Database\Factories;

use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Subscription>
 */
class SubscriptionFactory extends Factory
{
    protected $model = Subscription::class;

    public function definition(): array
    {
        return [
            'subscriber_id' => Subscriber::factory(),
            'service' => fake()->randomElement(['billing', 'notifications', 'analytics', 'webhooks']),
            'topic' => fake()->words(2, true),
            'payload' => [
                'channel' => fake()->randomElement(['email', 'webhook', 'sms']),
                'retry' => fake()->boolean(),
            ],
            'expired_at' => fake()->dateTimeBetween('+1 day', '+1 year'),
        ];
    }
}