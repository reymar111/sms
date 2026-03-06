<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSchoolYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'start_year' => 'required|integer|min:2020|max:2100',
            'end_year'   => 'required|integer|gt:start_year',
        ];
    }

    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);

        // Auto-generate name from start_year and end_year
        if (is_array($validated)) {
            $validated['name'] = $validated['start_year'] . '-' . $validated['end_year'];
        }

        return $validated;
    }
}
