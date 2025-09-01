<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $guard
     * @return mixed
     */
    public function handle($request, Closure $next, $guard = null)
    {
        if ($guard == "admin" && Auth::guard($guard)->check()) {
            return redirect('/admin');
        }
        // if ($guard == "lab" && Auth::guard($guard)->check()) {
        //     return redirect('/lab');
        // }
        if ($guard == "dent" && Auth::guard($guard)->check()) {
            return redirect('/dent');
        }
        if ($guard == "lab" && Auth::guard($guard)->check()) {
            return redirect('/lab');
        }
        // if ($guard == "tech" && Auth::guard($guard)->check()) {
        //     return redirect('/tech');
        // }
        if (Auth::guard($guard)->check()) {
            return redirect('/dent');
        }
        return $next($request);
    }
}
