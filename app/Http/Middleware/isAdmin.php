<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if(Auth::check())
        {
            // authenticated

            if(Auth::user()->isAdmin == 1)
            {
                // admin
                return $next($request);
            }
            else
            {
                // user_error
                return redirect()->route("table");
            }

        }

        else
        {
            // not authenticated
            return redirect()->route("login");
        }
    }
}
