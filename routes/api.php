<?php

use App\Http\Controllers\Api\SubscriberController;
use App\Http\Controllers\Api\SubscriptionController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('subscribers', SubscriberController::class)
    ->parameters(['subscribers' => 'subscriberId']);

Route::apiResource('subscriptions', SubscriptionController::class)
    ->parameters(['subscriptions' => 'subscriptionId']);