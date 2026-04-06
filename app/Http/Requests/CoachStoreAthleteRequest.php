<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CoachStoreAthleteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'coach';
    }

    public function rules(): array
    {
        $coachProgramIds = auth()->user()->programs()->pluck('programs.id')->toArray();

        return [
            'name' => 'required|string|max:255',
            'program_id' => ['required', 'exists:programs,id', 'in:' . implode(',', $coachProgramIds ?: [0])],
            'year_level' => 'required|in:1st,2nd,3rd,4th',
            'sport_ids' => 'nullable|array',
            'sport_ids.*' => 'exists:sports,id',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'school_year_id' => 'nullable|exists:school_years,id',
        ];
    }
}
