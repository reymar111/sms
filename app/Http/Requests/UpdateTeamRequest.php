<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:100|unique:teams,name,' . $this->team->id,
            'sport_id' => 'required|exists:sports,id',
            'coach_id' => 'required|exists:users,id',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string|max:500',
            'school_year_id' => 'nullable|exists:school_years,id',
        ];
    }
}
