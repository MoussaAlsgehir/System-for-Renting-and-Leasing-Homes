<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle($request, Closure $next, $roles)
{
    $rolesArray = is_array($roles) ? $roles : explode(',', $roles);

    if (!in_array($request->user()->role, $rolesArray)) {
        return response()->json([
            'message' => 'Unauthorized - Allowed roles: ' . implode(',', $rolesArray),
            'status'  => 0
        ], 403);
    }

    return $next($request);
}

}
