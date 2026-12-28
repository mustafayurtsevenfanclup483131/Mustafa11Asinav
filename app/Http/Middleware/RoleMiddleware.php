<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $roles)
    {
        $allowed = explode('|', $roles);
        abort_unless($request->user() && in_array($request->user()->role, $allowed, true), 403);
        return $next($request);
    }
}
