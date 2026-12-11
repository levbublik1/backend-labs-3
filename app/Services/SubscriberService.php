<?php

namespace App\Services;

use App\Models\Subscriber;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SubscriberService
{
    private const ALLOWED_SORTS = ['id', 'email', 'name', 'created_at'];

    public function paginate(array $filters = []): LengthAwarePaginator
    {
        $perPage = min(max((int) ($filters['per_page'] ?? 15), 1), 100);
        $sortBy = in_array($filters['sort_by'] ?? null, self::ALLOWED_SORTS, true)
            ? $filters['sort_by']
            : 'created_at';
        $sortDir = strtolower($filters['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';

        return Subscriber::query()
            ->with('subscriptions')
            ->orderBy($sortBy, $sortDir)
            ->paginate($perPage)
            ->withQueryString();
    }

    public function findOrFail(string $id): Subscriber
    {
        return Subscriber::query()
            ->with('subscriptions')
            ->findOrFail($id);
    }

    public function create(array $data): Subscriber
    {
        $subscriber = Subscriber::create([
            'email' => $data['email'],
            'name' => $data['name'],
        ]);

        return $subscriber->load('subscriptions');
    }

    public function update(string $id, array $data): Subscriber
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->update(array_filter([
            'email' => $data['email'] ?? null,
            'name' => $data['name'] ?? null,
        ], fn ($value) => !is_null($value)));

        return $subscriber->load('subscriptions');
    }

    public function delete(string $id): void
    {
        $subscriber = Subscriber::findOrFail($id);
        $subscriber->delete();
    }
}