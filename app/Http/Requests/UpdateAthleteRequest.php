<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAthleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:athletes,email,' . $this->route('athlete')->id,
            'program_id' => 'required|exists:programs,id',
            'year_level' => 'required|in:1st,2nd,3rd,4th',
            'status' => 'required|in:pending,approved,rejected,inactive,disqualified',
            'sport_ids' => 'nullable|array',
            'sport_ids.*' => 'exists:sports,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'school_year_id' => 'nullable|exists:school_years,id',
        ];
    }
}
