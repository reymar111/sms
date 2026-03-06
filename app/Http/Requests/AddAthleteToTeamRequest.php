<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddAthleteToTeamRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'athlete_id' => 'required|exists:athletes,id',
        ];
    }
}
