<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Allow access only to authenticated administrators.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Please sign in with an administrator account to access the admin panel.');
        }

        if (!Auth::user()->isAdmin()) {
            return redirect()->route('home')
                ->with('error', 'Access denied. Administrator privileges are required.');
        }

        return $next($request);
    }
}
