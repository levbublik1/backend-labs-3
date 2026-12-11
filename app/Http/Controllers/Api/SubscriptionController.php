<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriptionRequest;
use App\Http\Requests\UpdateSubscriptionRequest;
use App\Services\SubscriptionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SubscriptionController extends Controller
{
    public function __construct(
        private readonly SubscriptionService $subscriptionService
    ) {}

    public function index(Request $request): JsonResponse
{
    $paginator = $this->subscriptionService->paginate($request->query());
    $lastPage = max($paginator->lastPage(), 1);

    return response()->json([
        'data' => $paginator->items(),
        'meta' => [
            'current_page' => $paginator->currentPage(),
            'from' => $paginator->firstItem(),
            'last_page' => $paginator->lastPage(),
            'links' => $paginator->linkCollection()->toArray(),
            'path' => $paginator->path(),
            'per_page' => $paginator->perPage(),
            'to' => $paginator->lastItem(),
            'total' => $paginator->total(),
        ],
        'links' => [
            'first' => $paginator->url(1),
            'last' => $paginator->url($lastPage),
            'prev' => $paginator->previousPageUrl(),
            'next' => $paginator->nextPageUrl(),
        ],
    ], 200);
}

    public function store(StoreSubscriptionRequest $request): JsonResponse
    {
        $subscription = $this->subscriptionService->create($request->validated());

        return response()->json($subscription, 201);
    }

    public function show(string $subscriptionId): JsonResponse
    {
        $subscription = $this->subscriptionService->findOrFail($subscriptionId);

        return response()->json($subscription, 200);
    }

    public function update(UpdateSubscriptionRequest $request, string $subscriptionId): JsonResponse
    {
        $subscription = $this->subscriptionService->update($subscriptionId, $request->validated());

        return response()->json($subscription, 200);
    }

    public function destroy(string $subscriptionId): Response
    {
        $this->subscriptionService->delete($subscriptionId);

        return response()->noContent();
    }
}