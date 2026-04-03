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

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $team = $this->route('team');
            if (!$team) return;

            $sport = $team->sport;
            if (!$sport) return;

            $maxAthletes = $sport->max_athletes ?? 5;
            $currentCount = $team->athletes()->count();

            if ($currentCount >= $maxAthletes) {
                $validator->errors()->add(
                    'athlete_id',
                    "This team already has the maximum of {$maxAthletes} athletes allowed for {$sport->name}."
                );
            }
        });
    }
}
