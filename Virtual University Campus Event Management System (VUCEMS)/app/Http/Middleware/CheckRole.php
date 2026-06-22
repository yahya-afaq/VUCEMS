<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles  The roles to check against
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        // User must be authenticated first
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        // Check if user's role is in the allowed roles
        if (!in_array($user->role, $roles)) {
            // Log unauthorized access attempt
            \Log::warning('Unauthorized access attempt', [
                'user_id' => $user->id,
                'user_role' => $user->role,
                'required_roles' => $roles,
                'url' => $request->fullUrl(),
            ]);

            // Return 403 Forbidden
            abort(403, 'Unauthorized access. You do not have the required role.');
        }

        return $next($request);
    }
}
