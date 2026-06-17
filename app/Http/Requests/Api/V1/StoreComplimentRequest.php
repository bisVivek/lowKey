<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreComplimentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'receiver_id' => ['required', 'integer', 'exists:users,id', 'not_in:'.$this->user()->id],
            'message' => ['required', 'string', 'min:3', 'max:500'],
            'is_anonymous' => ['sometimes', 'boolean'],
            'category' => ['nullable', 'string', 'max:50'],
        ];
    }
}
