<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckHasBawahan
{
    /**
     * Handle an incoming request.
     * Only allow access if user has subordinates.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();
        
        if (!$user || !$user->hasBawahan()) {
            abort(403, 'Anda tidak memiliki bawahan untuk mengakses menu ini.');
        }

        return $next($request);
    }
}
