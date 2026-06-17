<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ComplimentInteractionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $types = collect(config('aura.compliment_interactions'))->pluck('key')->all();

        return [
            'interaction_type' => ['required', 'string', Rule::in($types)],
        ];
    }
}
