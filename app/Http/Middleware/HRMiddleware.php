<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class HRMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        // Check if user is logged in AND is HR (2)
    if (Auth::check() && Auth::user()->role == 2) {
        return $next($request);
    }

    // If not HR, redirect away
    return redirect()->route('user.layout.dashboard')->with('error', 'Unauthorized access to HR area.');
    }
}
