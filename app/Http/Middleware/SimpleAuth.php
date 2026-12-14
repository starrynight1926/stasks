<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SimpleAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session('authenticated')) {
            if ($request->expectsJson() || $request->ajax() || $request->is('api/*')) {
                return response()->json(['error' => 'unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        return $next($request);
    }
}
