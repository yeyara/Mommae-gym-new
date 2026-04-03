<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OwnerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check() && Auth::user()->role == 'owner') {
            return $next($request);
        }
        
        return redirect()->route('kasir.dashboard')->with('error', 'Akses ditolak! Hanya untuk owner.');
    }
}