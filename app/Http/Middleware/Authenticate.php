<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo($request)
    {
         if (! $request->expectsJson()) {
            
            // If the request is for the admin panel, redirect to admin login
            if ($request->routeIs('admin.*')) {
                return route('admin.login'); // Assuming you have an admin.login route
            }

            // Default user login route
            return route('login');
        }
        
        return null; 
    }
}
