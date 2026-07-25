<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserActive
{
    public function handle(Request $request, Closure $next): Response
    {
        // belum login
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // route yang tetap boleh diakses user inactive
        $allowedRoutes = [
            'waiting.verification',
            'logout',
        ];

        // user belum aktif
        if (
            Auth::user()->status !== 'active' &&
            !in_array($request->route()->getName(), $allowedRoutes)
        ) {
            return redirect()->route('waiting.verification');
        }

        return $next($request);
    }
}