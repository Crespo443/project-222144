<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class cekRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, $role): Response
    {
        if (session('login') !== true) {
            return redirect('/')->with('error', 'Please login first');
        }

        $userRole = session('user_role');

        if ($role === 'admin' && $userRole !== 'admin') {
            return redirect('/index')->with('error', 'Access denied. Admin only');
        }

        if ($role === 'user' && $userRole === 'admin') {
            return redirect('/admin/dashboard')->with('error', 'Admin cannot access user pages');
        }
        return $next($request);
    }
}