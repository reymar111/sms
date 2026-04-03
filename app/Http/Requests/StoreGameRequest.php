<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:150',
            'sport_id' => 'required|exists:sports,id',
            'event_type' => 'required|in:sportsfest,intrams',
            'start_date' => 'required|date_format:Y-m-d\TH:i|after_or_equal:now',
            'end_date' => 'required|date_format:Y-m-d\TH:i|after_or_equal:start_date',
            'venue' => 'required|string|max:150',
            'school_year_id' => 'nullable|exists:school_years,id',
        ];
    }
}
