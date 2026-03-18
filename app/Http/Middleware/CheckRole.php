<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Auth::check() verifies if a session exists
        if (!Auth::check()) {
            return redirect('login');
        }

        // Auth::user() gets the current User model instance
        $user = Auth::user();

        // Since we have a 'role' relationship, we check the slug
        if ($user->role && in_array($user->role->slug, $roles)) {
            return $next($request);
        }

        abort(403, 'Unauthorized.');
    }
}
