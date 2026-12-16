<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (! $request->user() || (! $request->user()->hasRole($role) && $request->user()->role->value !== $role)) {
            abort(403, 'Unauthorized access. You do not have permission to view this page.');
        }
        return $next($request);
    }
}
