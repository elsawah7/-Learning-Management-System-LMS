<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;


class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (Auth::check() && strtolower(Auth::user()->role) === strtolower($role)) {
            return $next($request);
        }

        // Log for debugging
        \Log::warning('Role middleware blocked access', [
            'user_id' => Auth::id(),
            'user_role' => Auth::user()->role ?? 'none',
            'required_role' => $role,
            'is_authenticated' => Auth::check()
        ]);

        abort(403, 'Unauthorized action.');
    }
}
