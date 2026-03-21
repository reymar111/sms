<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMatchResultRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'score_home' => 'required|integer|min:0|max:999',
            'score_away' => 'required|integer|min:0|max:999',
            'notes' => 'nullable|string|max:500',
        ];
    }
}
