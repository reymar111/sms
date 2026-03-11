<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CoachUpdateTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && in_array(auth()->user()->role, ['coach', 'admin']);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:teams,name,' . $this->route('team')->id,
            'sport_id' => 'required|exists:sports,id',
            'description' => 'nullable|string|max:500',
            'school_year_id' => 'nullable|exists:school_years,id',
        ];
    }
}
