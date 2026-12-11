<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if (!empty($roles) && !in_array(auth()->user()->role, $roles)) {
            abort(403, 'No tienes autorización para acceder a este módulo.');
        }

        return $next($request);
    }
}