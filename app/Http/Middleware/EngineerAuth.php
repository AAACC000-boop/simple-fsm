<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EngineerAuth
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('engineer_id')) {
            return redirect()->route('engineer.login');
        }
        return $next($request);
    }
}
