<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            if (! Auth::user()->estado) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')->with('error', 'Su cuenta se encuentra desactivada.');
            }

            if (Auth::user()->rol && Auth::user()->rol->nombre === 'Administrador') {
                return $next($request);
            }
        }

        return redirect()
            ->route('dashboard')
            ->with('error', 'No tiene permisos para acceder a esta sección.');
    }
}