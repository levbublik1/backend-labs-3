<?php

namespace App\Services;

use App\Models\Subscription;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SubscriptionService
{
    private const ALLOWED_SORTS = ['id', 'service', 'topic', 'expired_at', 'created_at'];

    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = min(max((int) ($filters['per_page'] ?? 15), 1), 100);
        $sortBy = in_array($filters['sort_by'] ?? null, self::ALLOWED_SORTS, true)
            ? $filters['sort_by']
            : 'created_at';
        $sortDir = strtolower($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        return Subscription::query()
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findOrFail(string $id): Subscription
    {
        return Subscription::findOrFail($id);
    }

    public function create(array $data): Subscription
    {
        return Subscription::create([
            'subscriber_id' => $data['subscriber_id'],
            'service' => $data['service'],
            'topic' => $data['topic'],
            'payload' => $data['payload'] ?? null,
            'expired_at' => $data['expired_at'] ?? null,
        ]);
    }

    public function update(string $id, array $data): Subscription
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->update(array_filter([
            'subscriber_id' => $data['subscriber_id'] ?? null,
            'service' => $data['service'] ?? null,
            'topic' => $data['topic'] ?? null,
            'payload' => array_key_exists('payload', $data) ? $data['payload'] : null,
            'expired_at' => array_key_exists('expired_at', $data) ? $data['expired_at'] : null,
        ], fn ($value) => !is_null($value)));

        return $subscription->fresh();
    }

    public function delete(string $id): void
    {
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();
    }
}