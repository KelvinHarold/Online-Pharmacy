<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CustomerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Check if user has customer role
        if (!auth()->user()->hasRole('customer')) {
            abort(403, 'Unauthorized access. Customer role required.');
        }

        return $next($request);
    }
}