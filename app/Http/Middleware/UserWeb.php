<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class UserWeb
{
    public function handle(Request $request, Closure $next)
    {
        $token = $request->session()->get('api_token');
        $role  = $request->session()->get('user_role');

        if ($token && in_array($role, ['user','admin'], true)) {
            return $next($request);
        }

        return redirect()->route('user.login')->with('error', 'Please login first.');
    }
}
