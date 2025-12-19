<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminOnly
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();
        if (! $user || ! method_exists($user, 'esAdmin') || ! $user->esAdmin()) {
            abort(403, 'No autorizado');
        }
        return $next($request);
    }
}