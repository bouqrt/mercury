<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DemoAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (config('mercury.demo')) {
            abort_unless(config('database.default') === 'demo', 503);
            abort_unless($request->isMethodSafe() || $request->routeIs('demo', 'logout'), 403);
            if ($request->routeIs('login', 'register', 'password.*', 'verification.*', 'contacts.create', 'contacts.edit', 'groups.create', 'groups.edit')) {
                return redirect('/');
            }
        }

        return $next($request);
    }
}
