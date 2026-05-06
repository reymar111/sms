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
    public function handle(Request $request, Closure $next, string $role, ?string $modifier = null): Response
    {
        if (!$request->user()) {
            return response('Unauthorized', 401);
        }

        $userRole = $request->user()->role;
        $strict = $modifier === 'strict';

        // Admin passes all role checks unless strict mode is enabled
        if ($userRole === 'admin' && !$strict) {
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
