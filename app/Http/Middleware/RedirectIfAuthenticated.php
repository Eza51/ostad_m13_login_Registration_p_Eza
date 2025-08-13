<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
     public function handle(Request $request, Closure $next)
    {
        // যদি user_id cookie থাকে, তাহলে redirect করবে dashboard-এ
        if ($request->cookie('user_id')) {
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
