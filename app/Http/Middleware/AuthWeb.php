<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthWeb
{
    public function handle($request, $next)
    {
        if (!auth()->guard('web')->check()) {
            return redirect('/login');
        }
        return $next($request);
    }
}
