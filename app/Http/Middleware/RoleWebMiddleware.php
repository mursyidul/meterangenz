<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleWebMiddleware
{
    public function handle($request, $next, ...$roles)
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        if (!in_array(auth()->user()->id_role, $roles)) {
            abort(403);
        }

        return $next($request);
    }
}
