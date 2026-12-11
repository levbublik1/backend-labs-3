<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubscriberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $subscriberId = (string) $this->route('subscriberId');

        return [
            'email' => [
                'sometimes',
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('subscribers', 'email')->ignore($subscriberId, 'id'),
            ],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
        ];
    }
}