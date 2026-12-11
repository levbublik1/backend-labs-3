<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSubscriberRequest;
use App\Http\Requests\UpdateSubscriberRequest;
use App\Services\SubscriberService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SubscriberController extends Controller
{
    public function __construct(
        private readonly SubscriberService $subscriberService
    ) {}

    public function index(Request $request): JsonResponse
{
    $paginator = $this->subscriberService->paginate($request->query());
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
    public function store(StoreSubscriberRequest $request): JsonResponse
    {
        $subscriber = $this->subscriberService->create($request->validated());

        return response()->json($subscriber, 201);
    }

    public function show(string $subscriberId): JsonResponse
    {
        $subscriber = $this->subscriberService->findOrFail($subscriberId);

        return response()->json($subscriber, 200);
    }

    public function update(UpdateSubscriberRequest $request, string $subscriberId): JsonResponse
    {
        $subscriber = $this->subscriberService->update($subscriberId, $request->validated());

        return response()->json($subscriber, 200);
    }

    public function destroy(string $subscriberId): Response
    {
        $this->subscriberService->delete($subscriberId);

        return response()->noContent();
    }
}