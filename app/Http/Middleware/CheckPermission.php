<?php

namespace App\Http\Middleware;

use Closure;

class CheckPermission
{
    public function handle($request, Closure $next, $module = null, $action = null)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        if ($module && $action) {
            if (!$user->hasPermission($module, $action)) {
                abort(403, 'Unauthorized');
            }
        }
        return $next($request);
    }
}
