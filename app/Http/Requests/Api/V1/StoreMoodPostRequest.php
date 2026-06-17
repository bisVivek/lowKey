<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMoodPostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $moodKeys = collect(config('aura.mood_categories'))
            ->flatMap(fn (array $category) => collect($category['moods'])->pluck('key'))
            ->all();

        return [
            'mood' => ['required', 'string', Rule::in($moodKeys)],
            'category' => ['nullable', 'string', Rule::in(array_keys(config('aura.mood_categories')))],
            'intensity' => ['nullable', 'integer', 'min:1', 'max:10'],
            'note' => ['nullable', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:5120'],
        ];
    }
}
