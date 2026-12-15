<?php

namespace App\Http\Requests;

use App\Enums\MealType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $notes = trim(strip_tags((string) $this->input('notes')));
        $items = collect($this->input('items', []))
            ->filter(fn (mixed $item): bool => is_array($item) && collect($item)->contains(fn (mixed $value): bool => filled($value)))
            ->map(function (array $item): array {
                $item['food_name'] = trim(strip_tags((string) ($item['food_name'] ?? '')));
                $item['serving_unit'] = trim(strip_tags((string) ($item['serving_unit'] ?? '')));

                return $item;
            })
            ->values()
            ->all();

        $this->merge([
            'notes' => $notes === '' ? null : $notes,
            'items' => $items,
        ]);
    }

    public function rules(): array
    {
        return [
            'meal_date' => ['required', 'date', 'before_or_equal:today'],
            'meal_type' => ['required', Rule::enum(MealType::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['sometimes', 'array', 'max:20'],
            'items.*.food_name' => ['required', 'string', 'max:160'],
            'items.*.serving_size' => ['required', 'numeric', 'gt:0', 'max:10000'],
            'items.*.serving_unit' => ['required', 'string', 'max:30'],
            'items.*.calories' => ['required', 'numeric', 'min:0', 'max:10000'],
            'items.*.protein_g' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'items.*.carbohydrates_g' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'items.*.fat_g' => ['nullable', 'numeric', 'min:0', 'max:1000'],
        ];
    }
}
