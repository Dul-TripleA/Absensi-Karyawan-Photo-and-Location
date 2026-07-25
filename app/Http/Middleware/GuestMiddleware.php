<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class GuestMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            $user = Auth::user();

            // Redirect berdasarkan role
            if (strtolower($user->role) === 'admin') {
                return redirect('/hrd/dashboard');
            }

            return redirect('/employee/dashboard');
        }

        return $next($request);
    }
}