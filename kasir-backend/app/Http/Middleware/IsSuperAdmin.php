<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsSuperAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->user()->level !== 'super_admin') {
            return response()->json(['msg' => 'Hanya super admin yang bisa mengakses ini'], 403);
        }

        return $next($request);
    }
}
