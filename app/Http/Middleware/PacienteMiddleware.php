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
        if (Auth::check()) {
            if (! Auth::user()->estado) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Su cuenta se encuentra desactivada.');
            }

            if (Auth::user()->esPaciente()) {
                return $next($request);
            }
        }

        return redirect()->route('dashboard')
            ->with('error', 'No tiene permisos para acceder a esta sección.');
    }
}
