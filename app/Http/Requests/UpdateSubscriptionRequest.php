<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubscriptionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'subscriber_id' => ['sometimes', 'required', 'uuid', 'exists:subscribers,id'],
            'service' => ['sometimes', 'required', 'string', 'max:255'],
            'topic' => ['sometimes', 'required', 'string', 'max:255'],
            'payload' => ['nullable', 'array'],
            'expired_at' => ['nullable', 'date'],
        ];
    }
}