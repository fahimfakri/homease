<?php

namespace App\Http\Requests;

use App\Models\Property;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PropertyRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'type' => ['required', 'string', Rule::in(Property::TYPES)],
            'price_per_month' => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'state' => ['required', 'string', 'max:100'],
            'city' => ['required', 'string', 'max:100'],
            'area' => ['required', 'string', 'max:1000'],
            'bedrooms' => ['required', 'integer', 'min:0', 'max:20'],
            'bathrooms' => ['required', 'integer', 'min:0', 'max:20'],
            'furnishing' => ['required', 'string', Rule::in(Property::FURNISHINGS)],
            'gender_preference' => ['required', 'string', Rule::in(Property::GENDER_PREFERENCES)],
            'available_from' => ['required', 'date', $this->availableFromRule()],
            'status' => ['required', 'string', Rule::in(Property::STATUSES)],
        ];
    }

    /**
     * New listings must be available from today onwards; an existing listing
     * may keep its stored (possibly past) date so editing it unchanged works.
     */
    private function availableFromRule(): ValidationRule|array|string
    {
        $property = $this->route('property');

        if ($property instanceof Property
            && $property->exists
            && $this->available_from === $property->available_from?->format('Y-m-d')) {
            return [];
        }

        return 'after_or_equal:today';
    }

    /**
     * Prepare the price for storage.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'available_from' => $this->available_from ?: null,
        ]);
    }
}
