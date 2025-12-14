<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LevelMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next, $level): Response
    {
        if (!auth()->check() || auth()->user()->level != $level) {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return $next($request);
    }

}
