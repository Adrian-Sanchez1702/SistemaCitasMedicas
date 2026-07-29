<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PacienteMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->esPaciente()) {
            return $next($request);
        }

        return redirect()->route('dashboard')
            ->with('error', 'No tiene permisos para acceder a esta sección.');
    }
}
