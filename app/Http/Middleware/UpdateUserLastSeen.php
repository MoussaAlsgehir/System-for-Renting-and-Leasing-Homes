<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class UpdateUserLastSeen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */

    public function handle(Request $request, Closure $next)
    {
        // إذا كان المستخدم مسجلاً دخوله عبر Token (Sanctum)
        if (Auth::guard('sanctum')->check()) {
            // تحديث الحقل مباشرة من كائن المستخدم الموثق
            Auth::guard('sanctum')->user()->update([
                'last_seen' => now()
            ]);
        }

        return $next($request);
    }
}
