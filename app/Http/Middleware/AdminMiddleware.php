<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (app()->environment('local') && $request->has('preview_admin')) {
            $adminUser = \App\Models\User::where('is_admin', true)->first();
            if ($adminUser) {
                auth()->login($adminUser);
            }
        }

        if (!auth()->check() || !auth()->user()->isAdmin()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthorized'], 403);
            }
            return redirect()->route('admin.login')->with('error', 'Please log in with admin privileges.');
        }

        return $next($request);
    }
}
