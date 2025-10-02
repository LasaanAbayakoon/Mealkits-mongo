<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // For API routes, return JSON error
        if ($request->expectsJson() || $request->is('api/*')) {
            if (!auth()->check() || !auth()->user()->is_admin) {
                return response()->json([
                    'success' => false,
                    'message' => 'Unauthorized. Admin access required.'
                ], 403);
            }
        } else {
            // For web routes, redirect to login
            if (!auth()->check() || !auth()->user()->is_admin) {
                return redirect()->route('login')->with('error', 'You do not have admin access.');
            }
        }
        
        return $next($request);
    }
}
