<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckModuleAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // 1. Super Admin Bypass
        if ($user->role && $user->role->slug === 'admin') {
            return $next($request);
        }

        // 2. Clean the current path
        $currentPath = trim($request->path(), '/');

        // 3. Get allowed route prefixes from DB
        $allowedRoutes = $user->role->modules->pluck('route')->map(function($path) {
            return trim($path, '/');
        })->toArray();

        // 4. Check if current path matches any allowed prefix
        $isAllowed = collect($allowedRoutes)->contains(function ($route) use ($currentPath) {
            return $currentPath === $route || str_starts_with($currentPath, $route . '/');
        });

        if (!$isAllowed) {
            abort(403, "Access Denied for module: " . $currentPath);
        }

        return $next($request);
    }
}
