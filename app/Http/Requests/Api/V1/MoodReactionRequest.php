<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MoodReactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $reactions = collect(config('aura.reactions'))->pluck('key')->all();

        return [
            'reaction' => ['required', 'string', Rule::in($reactions)],
        ];
    }
}
