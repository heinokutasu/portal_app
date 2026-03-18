<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Support\Facades\RateLimiter;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // Essential for session management

class LoginController extends Controller
{
    // Show the basic HTML form
    public function showLoginForm()
    {
        return view('auth.login');
    }

    // Handle the login attempt
    public function login(Request $request)
    {
        // 1. Validation (The most important part!)

        $key = 'login:' . $request->ip() . '|' . $request->input('email');

        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withErrors(['email' => 'Too many attempts. Try again later.']);
        }

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Attempt to log the user in
        // Laravel's Auth::attempt automatically hashes the password and checks the DB

        if (Auth::attempt($credentials)) {
            if (!Auth::user()->is_active) {
                Auth::logout();
                RateLimiter::hit($key);
                return back()->withErrors(['email' => 'The provided credentials do not match our records.']);
            }

            RateLimiter::clear($key); // clear on success
            $request->session()->regenerate();

            return Auth::user()->hasRole('admin')
                ? redirect('/admin/dashboard')
                : redirect('/portal');
        }

        RateLimiter::hit($key); // only hit on failure
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}