<?php

namespace App\Http\Middleware;

use Closure;

class PjbAuth
{
    public function handle($request, Closure $next)
    {
        if (!session('user_id')) {
            return redirect()->route('login');
        }
        return $next($request);
    }
}
