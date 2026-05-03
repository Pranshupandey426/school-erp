<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckBlockedUser
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {

            if (Auth::user()->is_block == 1) {
                Auth::logout();
                return redirect('/admin-login')->with('error', 'Your account has been blocked');
            }
        }

        return $next($request);
    }
}