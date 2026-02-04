<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {

       
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        // Try to log in as a student first
        if (Auth::guard('student')->attempt($credentials, $remember)) { 
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard', absolute: false));
        }

        // If student login fails, try to log in as a parent
        if (Auth::guard('parent')->attempt($credentials, $remember)) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard', absolute: false));
        }
        
        // If both fail, throw an error
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {

        dd(1);
        // Unconditionally log out from every guard you use for web sessions.
        Auth::guard('student')->logout();
        Auth::guard('parent')->logout();
        Auth::guard('web')->logout(); // It's good practice to include the default guard too.

        // These two lines are essential for clearing the session completely.
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to the homepage. From there, guests will be sent to the login page
        // if they try to access a protected area.
        return redirect('/');
    }
}