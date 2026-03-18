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

        // 2. Clean the current path (e.g., "articles")
        $currentPath = trim($request->path(), '/');

        // 3. Clean all allowed routes from DB (e.g., ["admin/dashboard", "articles"])
        $allowedRoutes = $user->role->modules->pluck('route')->map(function($path) {
            return trim($path, '/');
        })->toArray();

        // 4. Check for a match
        if (!in_array($currentPath, $allowedRoutes)) {
            // Log or dd here if you want to see the mismatch
            // dd($currentPath, $allowedRoutes);
            abort(403, "Access Denied for module: " . $currentPath);
        }

        return $next($request);
    }
}
