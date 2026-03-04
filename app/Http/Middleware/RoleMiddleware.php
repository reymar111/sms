<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user()) {
            return response('Unauthorized', 401);
        }

        $userRole = $request->user()->role;

        // Admin passes all role checks
        if ($userRole === 'admin') {
            return $next($request);
        }

        // Check if user has the required role
        $requiredRoles = explode('|', $role);
        if (!in_array($userRole, $requiredRoles)) {
            abort(403, 'Unauthorized access to this resource.');
        }

        return $next($request);
    }
}
