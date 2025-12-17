<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->session()->has('id') && !$request->session()->has('adminid')) { 
            return response()->view('loading', ['redirect' => route('Login.indexs')]);
        }
        return $next($request);
    }

}