<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EngineerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session('role') !== 'engineer') {
            return redirect()->route('login')->with('error', '请先登录工程师账号');
        }

        return $next($request);
    }
}
