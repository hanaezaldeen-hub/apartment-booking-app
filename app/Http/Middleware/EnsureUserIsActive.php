<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next)
{
    if (auth()->check() && auth()->user()->status !== 'approved') {
        auth()->logout();
        return redirect()->route('login')->with('error', 'حسابك بانتظار موافقة الإدارة.');
    }

    return $next($request);
}
}

