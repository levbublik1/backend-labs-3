<?php

namespace Database\Seeders;

use App\Models\Subscriber;
use App\Models\Subscription;
use Illuminate\Database\Seeder;

class SubscriberSeeder extends Seeder
{
    public function run(): void
    {
        Subscriber::factory()
            ->count(15)
            ->has(Subscription::factory()->count(2), 'subscriptions')
            ->create();
    }
}