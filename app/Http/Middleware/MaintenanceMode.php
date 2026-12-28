<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class MaintenanceMode
{
    public function handle(Request $request, Closure $next)
    {
        if (filter_var(env('MAINTENANCE_MODE', false), FILTER_VALIDATE_BOOLEAN) && !$request->is('admin/*') && !$request->is('login')) {
            return response()->view('maintenance', [], 503);
        }
        return $next($request);
    }
}
