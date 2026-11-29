<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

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
        /*if (!$request->secure() && $request->header('host') != 'localhost:8000') {
            URL::forceScheme('https');
        }*/
        if (Auth::guard($guard)->check()) {
            if(redirect()->intended()) {
                return redirect()->intended();
            } else {
                return redirect('/home');
            }
        }

        return $next($request);
    }
}
