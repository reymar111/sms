<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,coach,nurse',
            'status' => 'required|in:active,inactive',
            'sport_ids'     => 'nullable|array',
            'sport_ids.*'   => 'exists:sports,id',
            'program_ids'   => 'nullable|array',
            'program_ids.*' => 'exists:programs,id',
        ];
    }
}
