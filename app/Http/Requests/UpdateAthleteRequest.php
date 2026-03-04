<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAthleteRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'program_id' => 'required|exists:programs,id',
            'year_level' => 'required|in:1st,2nd,3rd,4th',
            'sport_id'   => 'required|exists:sports,id',
            'photo'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
