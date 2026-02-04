<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next, $role)
    {
        $user = Auth::guard('admin')->user();

        if ($user && $user->admin_type === $role) {
            return $next($request);
        }

        abort(403, 'Unauthorized');
    }
}
