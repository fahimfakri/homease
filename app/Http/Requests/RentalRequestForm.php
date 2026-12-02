<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RentalRequestForm extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'move_in_date' => ['required', 'date', 'after_or_equal:today'],
            'duration_months' => ['required', 'integer', 'min:1', 'max:24'],
            'message' => ['nullable', 'string', 'max:1000'],
            'landlord_note' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Validated payload mapped to the model's fillable keys.
     *
     * @return array<string, mixed>
     */
    public function rentalAttributes(): array
    {
        $attributes = $this->validated();
        $attributes['message'] = $attributes['message'] ?? null;
        $attributes['landlord_note'] = $attributes['landlord_note'] ?? null;

        return $attributes;
    }
}
