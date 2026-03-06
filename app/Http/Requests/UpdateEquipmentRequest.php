<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100',
            'sport_id' => 'nullable|exists:sports,id',
            'quantity' => 'required|integer|min:0',
            'condition' => 'required|in:good,fair,damaged',
            'description' => 'nullable|string|max:500',
            'school_year_id' => 'nullable|exists:school_years,id',
        ];
    }
}
