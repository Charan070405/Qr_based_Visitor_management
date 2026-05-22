<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check() || !in_array(auth()->user()->role, ['admin', 'security'])) {
            abort(403, 'Access Denied. You do not have permission to view this page.');
        }

        return $next($request);
    }
}
