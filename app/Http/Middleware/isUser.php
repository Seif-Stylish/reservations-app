<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class isUser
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

            if(Auth::user()->isAdmin == 0)
            {
                // user
                return $next($request);
            }
            else
            {
                // admin
                return redirect()->route("admin");
            }

        }

        else
        {
            // not authenticated
            return redirect()->route("login");
        }
    }
}
