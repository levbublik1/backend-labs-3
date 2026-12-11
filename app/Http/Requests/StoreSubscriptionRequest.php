<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subscriber_id' => ['required', 'uuid', 'exists:subscribers,id'],
            'service' => ['required', 'string', 'max:255'],
            'topic' => ['required', 'string', 'max:255'],
            'payload' => ['nullable', 'array'],
            'expired_at' => ['nullable', 'date'],
        ];
    }
}