<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RequireSitePassword
{
    public function handle(Request $request, Closure $next): Response
    {
        $password = (string) config('site-access.password');

        if ($password === '' || $request->routeIs('site-access.*')) {
            return $next($request);
        }

        if ($request->session()->get(config('site-access.session_key')) === true) {
            return $next($request);
        }

        return redirect()->guest(route('site-access.show'));
    }
}
