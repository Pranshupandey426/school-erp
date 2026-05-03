<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckSingleSession
{
    public function handle($request, Closure $next)
    {
       if (Auth::check()) {

    $user = Auth::user();

    // ✅ SUPERADMIN KO SKIP KARO
    if ($user->role === 'superadmin') {
        return $next($request);
    }

    if (session('login_token') !== $user->login_token) {
        Auth::logout();
        return redirect('/admin-login')->with('error', 'You are logged in on another device');
    }
}

        return $next($request);
    }
}