<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): Response
    {
        return Inertia::render('Auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => session('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        // Get user before session regenerate
        $user = Auth::user();

        if (!$user) {
            return redirect('/login')->with('error', 'Authentication failed');
        }

        $role = $user->role ?? 'athlete';

        $request->session()->regenerate();

        $redirectRoute = match ($role) {
            'admin' => route('admin.dashboard', absolute: false),
            'coach' => route('coach.dashboard', absolute: false),
            'nurse' => route('nurse.dashboard', absolute: false),
            'athlete' => route('athlete.dashboard', absolute: false),
            default => route('public.home', absolute: false),
        };

        return redirect()->intended($redirectRoute);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
